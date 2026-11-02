<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceRemark;
use App\Models\InvoiceSetting;
use Illuminate\Http\Request;
use App\Mail\InvoiceExportMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\File;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\InvoiceExport;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{

    public function index(Request $request)
    {
        $customers = Customer::query()
            ->orderBy('customer', 'asc')
            ->get();


        /*
    |--------------------------------------------------------------------------
    | Default Filters
    |--------------------------------------------------------------------------
    */

        // Default select all customers
        if (!$request->has('customer_id')) {

            $request->merge([
                'customer_id' => $customers->pluck('id')->toArray()
            ]);
        }


        // Default select all payment statuses
        $statuses = [
            'Pending',
            'Payment Submitted',
            'Partial Paid',
            'Paid',
            'Overdue'
        ];


        if (!$request->has('payment_status')) {

            $request->merge([
                'payment_status' => $statuses
            ]);
        }


        // Default current month
        if (!$request->has('month')) {

            $request->merge([
                'month' => now()->format('Y-m')
            ]);
        }



        $query = Invoice::with('customer');



        /*
    |--------------------------------------------------------------------------
    | Invoice Number Filter
    |--------------------------------------------------------------------------
    */

        if ($request->filled('invoice_no')) {

            $query->where(
                'invoice_no',
                'like',
                '%' . $request->invoice_no . '%'
            );
        }



        /*
    |--------------------------------------------------------------------------
    | Date Filter
    |--------------------------------------------------------------------------
    */

        if ($request->filled('invoice_date')) {

            $query->whereDate(
                'invoice_date',
                $request->invoice_date
            );
        }



        /*
    |--------------------------------------------------------------------------
    | Month Filter
    |--------------------------------------------------------------------------
    */

        if ($request->filled('month')) {

            $month = explode('-', $request->month);


            $query->whereYear(
                'invoice_date',
                $month[0]
            )
                ->whereMonth(
                    'invoice_date',
                    $month[1]
                );
        }




        /*
    |--------------------------------------------------------------------------
    | Customer Filter
    |--------------------------------------------------------------------------
    */

        if ($request->filled('customer_id')) {

            $query->whereIn(
                'customer_id',
                $request->customer_id
            );
        }



        /*
    |--------------------------------------------------------------------------
    | Payment Status Filter
    |--------------------------------------------------------------------------
    */

        if ($request->filled('payment_status')) {

            $query->whereIn(
                'payment_status',
                $request->payment_status
            );
        }



        $invoices = $query
            ->latest()
            ->paginate(20)
            ->appends($request->all());



        return view('invoices.index', compact(
            'customers',
            'invoices'
        ));
    }

    public function create()
    {

        $customers = Customer::query()
            ->orderBy('customer', 'asc')
            ->get();


        $setting = InvoiceSetting::query()->first();


        $lastInvoice = Invoice::latest('id')->first();


        $nextNumber = $lastInvoice
            ? $lastInvoice->id + 1
            : 1;


        $invoiceNo = 'INV-' .
            str_pad(
                $nextNumber,
                3,
                '0',
                STR_PAD_LEFT
            );


        return view('invoices.create', compact(
            'customers',
            'invoiceNo',
            'setting'
        ));
    } 

    public function store(Request $request)
    {
        try {

            DB::beginTransaction();

            $validated = $request->validate([
                'customer_id'        => 'required|exists:customers,id',
                'candidate_name'     => 'required|max:255',
                'joining_date'       => 'nullable|date',
                'candidate_type'     => 'nullable|string|max:100',
                'invoice_date'       => 'nullable|date',
                'invoice_no'         => 'required|string|max:100',
                'gst_no'             => 'required|string|max:20',

                'base_amount'        => 'required|numeric',
                'gst_amount'         => 'required|numeric',
                'invoice_amount'     => 'required|numeric',
                'tds_amount'         => 'required|numeric',
                'payment_after_tds'  => 'required|numeric',
                'payment_received'   => 'nullable|numeric',
                'payment_pending'    => 'nullable|numeric',

                'payment_date'       => 'nullable|date',
                'payment_method'     => 'nullable|string|max:100',
                'payment_ref_no'     => 'nullable|max:255',

                'payment_status'     => 'required|string',
                'invoice_type' => 'required|in:Proforma Invoice,Tax Invoice,Cash Invoice',

                'follow_up_date'     => 'nullable|date',

                'invoice_file'       => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',

                'remark_type'        => 'nullable|string|max:100',
                'remarks'            => 'nullable|string',
            ]);

            // Check validated data
            // dd($validated);

            $invoiceFile = null;

            if ($request->hasFile('invoice_file')) {
                $invoiceFile = $request->file('invoice_file')
                    ->store('invoice_files', 'public');
            }

            $invoice = Invoice::create([
                'customer_id'        => $validated['customer_id'],
                'candidate_name'     => $validated['candidate_name'],
                'joining_date'       => $validated['joining_date'] ?? null,
                'candidate_type'     => $validated['candidate_type'] ?? null,
                'invoice_date'       => $validated['invoice_date'] ?? null,
                'invoice_no'         => $validated['invoice_no'],
                'gst_no'             => $validated['gst_no'],

                'base_amount'        => $validated['base_amount'],
                'gst_amount'         => $validated['gst_amount'],
                'invoice_amount'     => $validated['invoice_amount'],
                'tds_amount'         => $validated['tds_amount'],
                'payment_after_tds'  => $validated['payment_after_tds'],

                'payment_received'   => $validated['payment_received'] ?? 0,
                'payment_pending'    => $validated['payment_pending'] ?? 0,

                'payment_date'       => $validated['payment_date'] ?? null,
                'payment_method'     => $validated['payment_method'] ?? null,
                'payment_ref_no'     => $validated['payment_ref_no'] ?? null,

                'payment_status'     => $validated['payment_status'],
                'invoice_type'       => $validated['invoice_type'],

                'invoice_file'       => $invoiceFile,

                'follow_up_date'     => $validated['follow_up_date'] ?? null,

                'created_by'         => Auth::id(),
            ]);

            // Check if invoice was created
            // dd($invoice);
            // dd($test);
// 
            if (!empty($validated['remarks'])) {

                InvoiceRemark::create([
                    'invoice_id' => $invoice->id,
                    'remark_type' => $validated['remark_type'] ?? 'General',
                    'remarks' => $validated['remarks'],
                    'created_by' => Auth::id(),
                ]);
            }

            DB::commit();

            return redirect()
                ->route('invoices.index')
                ->with('success', 'Invoice Created Successfully.');
        } catch (\Throwable $e) {

            DB::rollBack();

            // dd([
            //     'message' => $e->getMessage(),
            //     'file' => $e->getFile(),
            //     'line' => $e->getLine(),
            //     'trace' => $e->getTraceAsString(),
            // ]);
        }
    }



    public function edit(Invoice $invoice)
    {

        $customers = Customer::query()
            ->orderBy('customer', 'asc')
            ->get();
        $setting = InvoiceSetting::query()->first();


        $remarks = InvoiceRemark::with([
            'createdBy',
            'updatedBy'
        ])
            ->where('invoice_id', $invoice->id)
            ->latest()
            ->get();


        return view('invoices.edit', compact(
            'invoice',
            'customers',
            'remarks',
            'setting'
        ));

        
    }
    
    public function update(Request $request, Invoice $invoice)
    {


        $request->validate([

            'customer_id' => 'required|exists:customers,id',

            'candidate_name' => 'required|max:255',
            'joining_date' => 'nullable|date',
            'candidate_type' => 'required|in:Full Time,Part Time,Contract,Internship,Freelance,Trainer',
            'gst_no' => 'required|string|max:20',

            'invoice_date' => 'required',

            'base_amount' => 'required|numeric',

            'gst_amount' => 'required|numeric',

            'invoice_amount' => 'required|numeric',

            'tds_amount' => 'required|numeric',

            'payment_after_tds' => 'required|numeric',

            'payment_received' => 'nullable|numeric',

            'payment_status' => 'required',

            'invoice_type' => 'required|in:Proforma Invoice,Tax Invoice, Cash Invoice',

        ]);



        $invoiceFile = $invoice->invoice_file;



        if ($request->hasFile('invoice_file')) {


            if (
                $invoice->invoice_file &&
                Storage::disk('public')->exists($invoice->invoice_file)
            ) {

                Storage::disk('public')
                    ->delete($invoice->invoice_file);
            }


            $invoiceFile = $request
                ->file('invoice_file')
                ->store('invoice_files', 'public');
        }

       

        $invoice->update([


            'customer_id' => $request->customer_id,

            'candidate_name' => $request->candidate_name,
            'joining_date' => $request->joining_date,
            'candidate_type' => $request->candidate_type,
            'gst_no' => $request->gst_no,

            'invoice_date' => $request->invoice_date,

            'base_amount' => $request->base_amount,

            'gst_amount' => $request->gst_amount,

            'invoice_amount' => $request->invoice_amount,

            'tds_amount' => $request->tds_amount,

            'payment_after_tds' => $request->payment_after_tds,

            'payment_received' => $request->payment_received ?? 0,

            'payment_pending' => $request->payment_after_tds - ($request->payment_received ?? 0),

            'payment_status' => $request->payment_status,

            'payment_date' => $request->payment_date,

            'payment_method' => $request->payment_method,

            'payment_ref_no' => $request->payment_ref_no,

            'invoice_type' => $request->invoice_type,

            'invoice_file' => $invoiceFile,

            'updated_by' => Auth::id(),

        ]);
     



        if ($request->filled('remarks')) {


            InvoiceRemark::create([

                'invoice_id' => $invoice->id,

                'remark_type' => $request->remark_type ?? 'General',

                'remarks' => $request->remarks,

                'created_by' => Auth::id(),

            ]);
        }



        return redirect()
            ->route('invoices.edit', $invoice->id)
            ->with('success', 'Invoice Updated Successfully.');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();

        return redirect()
            ->route('invoices.index')
            ->with('success', 'Invoice Deleted Successfully.');
    }


    // public function export(Request $request)
    // {

    //     $query = Invoice::with('customer');


    //     // Month Filter
    //     if ($request->filled('month')) {

    //         $month = date('m', strtotime($request->month));
    //         $year  = date('Y', strtotime($request->month));

    //         $query->whereMonth('invoice_date', $month)
    //             ->whereYear('invoice_date', $year);
    //     }


    //     // Status Filter
    //     if ($request->filled('payment_status')) {

    //         $query->whereIn(
    //             'payment_status',
    //             $request->payment_status
    //         );
    //     }


    //     $invoices = $query->get();


    //     return Excel::download(
    //         new InvoiceExport($invoices),
    //         'Invoice_Report.xlsx'
    //     );
    // }
    public function export(Request $request)
    {
        // Same filter query
        $query = Invoice::with('customer');


        // Invoice Number
        if ($request->filled('invoice_no')) {
            $query->where('invoice_no', 'like', '%' . $request->invoice_no . '%');
        }


        // Month Filter
        if ($request->filled('month')) {

            $query->whereMonth(
                'invoice_date',
                date('m', strtotime($request->month))
            )
                ->whereYear(
                    'invoice_date',
                    date('Y', strtotime($request->month))
                );
        }


        // Customer Filter
        if ($request->filled('customer_id')) {

            $query->whereIn(
                'customer_id',
                $request->customer_id
            );
        }


        // Payment Status Filter
        if ($request->filled('payment_status')) {

            $query->whereIn(
                'payment_status',
                $request->payment_status
            );
        }


        // Get Data
        $invoices = $query->latest()->get();


        $fileName =
            'invoice_report_' .
            now()->format('Ymd_His') .
            '.xlsx';


        // Save Excel in storage
        Excel::store(
            new InvoiceExport($invoices),
            $fileName,
            'public'
        );
        // Send Mail to logged user
        Mail::to(auth()->user()->email)
            ->send(
                new InvoiceExportMail($fileName)
            );


        // Download Excel on PC
        return Excel::download(
            new InvoiceExport($invoices),
            $fileName
        );
    }
}