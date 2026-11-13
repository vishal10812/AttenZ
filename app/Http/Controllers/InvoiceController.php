<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceRemark;
use App\Models\InvoiceSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

use App\Mail\InvoiceExportMail;
use App\Exports\InvoiceExport;

use Maatwebsite\Excel\Facades\Excel;

class InvoiceController extends Controller
{
    /**
     * Display Invoice Listing
     */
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

        // Default payment statuses
        $statuses = [
            'Payment pending',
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
        | Invoice Date Filter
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

            if (count($month) === 2) {

                $query->whereYear(
                    'invoice_date',
                    $month[0]
                )
                    ->whereMonth(
                        'invoice_date',
                        $month[1]
                    );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Customer Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('customer_id')) {
            $query->whereIn(
                'customer_id',
                (array) $request->customer_id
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
                (array) $request->payment_status
            );
        }

        $invoices = $query
            ->latest()
            ->paginate(20)
            ->appends($request->all());

        return view(
            'invoices.index',
            compact(
                'customers',
                'invoices'
            )
        );
    }

    /**
     * Show Create Invoice Form
     */
    public function create()
    {
        $customers = Customer::query()
            ->orderBy('customer', 'asc')
            ->get();

        $setting = InvoiceSetting::query()->first();

        /*
        |--------------------------------------------------------------------------
        | Generate Default Invoice Number
        |--------------------------------------------------------------------------
        |
        | User can manually change this number.
        |
        */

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

        return view(
            'invoices.create',
            compact(
                'customers',
                'invoiceNo',
                'setting'
            )
        );
    }

    /**
     * Store Invoice
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'customer_id' => 'required|exists:customers,id',

            'candidate_name' => 'required|string|max:255',

            'joining_date' => 'nullable|date',

            'candidate_type' =>
            'nullable|in:Full Time,Part Time,Contract,Internship,Freelance,Trainer',

            'invoice_date' => 'nullable|date',

            /*
            |--------------------------------------------------------------------------
            | Editable Unique Invoice Number
            |--------------------------------------------------------------------------
            */

            'invoice_no' =>
            'required|string|max:16|unique:invoices,invoice_no',

            'gst_no' => 'required|string|max:20',

            /*
            |--------------------------------------------------------------------------
            | Amount Details
            |--------------------------------------------------------------------------
            */

            'base_amount' => 'required|numeric|min:0',

            'gst_percentage' =>
            'nullable|numeric|min:0|max:100',

            'gst_amount' =>
            'required|numeric|min:0',

            'invoice_amount' =>
            'required|numeric|min:0',

            'tds_percentage' =>
            'nullable|numeric|min:0|max:100',

            'tds_amount' =>
            'required|numeric|min:0',

            'payment_after_tds' =>
            'required|numeric|min:0',

            'tds_paid_by_customer' => 'required|in:No,Partial,Yes',
            'tds_paid_amount' => 'nullable|numeric|min:0',
            'tds_balance_amount' => 'nullable|numeric|min:0',

            'payment_received' =>
            'nullable|numeric|min:0',

            'payment_pending' =>
            'nullable|numeric|min:0',

            /*
            |--------------------------------------------------------------------------
            | Payment Details
            |--------------------------------------------------------------------------
            */

            'payment_date' => 'nullable|date',

            'payment_method' =>
            'nullable|string|max:100',

            'payment_ref_no' =>
            'nullable|string|max:255',

            'payment_status' =>
            'required|string|max:100',

            /*
            |--------------------------------------------------------------------------
            | Invoice Details
            |--------------------------------------------------------------------------
            */

            'invoice_type' =>
            'required|in:Proforma Invoice,Tax Invoice,Cash Invoice',

            'follow_up_date' =>
            'nullable|date',

            'invoice_file' =>
            'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',

            /*
            |--------------------------------------------------------------------------
            | Remarks
            |--------------------------------------------------------------------------
            */

            'remark_type' =>
            'nullable|string|max:100',

            'remarks' =>
            'nullable|string',
        ]);

        try {

            DB::beginTransaction();

            /*
            |--------------------------------------------------------------------------
            | Upload Invoice File
            |--------------------------------------------------------------------------
            */

            $invoiceFile = null;

            if ($request->hasFile('invoice_file')) {

                $invoiceFile = $request
                    ->file('invoice_file')
                    ->store(
                        'invoice_files',
                        'public'
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | Create Invoice
            |--------------------------------------------------------------------------
            */

            $invoice = Invoice::create([

                'customer_id' =>
                $validated['customer_id'],

                'candidate_name' =>
                $validated['candidate_name'],

                'joining_date' =>
                $validated['joining_date'] ?? null,

                'candidate_type' =>
                $validated['candidate_type'] ?? null,

                'invoice_date' =>
                $validated['invoice_date'] ?? null,

                'invoice_no' =>
                $validated['invoice_no'],

                'gst_no' =>
                $validated['gst_no'],

                /*
                | GST
                */

                'base_amount' =>
                $validated['base_amount'],

                'gst_percentage' =>
                $validated['gst_percentage'] ?? 0,

                'gst_amount' =>
                $validated['gst_amount'],

                'invoice_amount' =>
                $validated['invoice_amount'],

                /*
                | TDS
                */

                'tds_percentage' =>
                $validated['tds_percentage'] ?? 0,

                'tds_amount' =>
                $validated['tds_amount'],

                'payment_after_tds' =>
                $validated['payment_after_tds'],


                'tds_paid_by_customer' =>
                $validated['tds_paid_by_customer'],

                'tds_paid_amount' =>
                $validated['tds_paid_amount'] ?? 0,

                'tds_balance_amount' =>
                $validated['tds_balance_amount'] ?? 0,

                /*
                | Payment
                */

                'payment_received' =>
                $validated['payment_received'] ?? 0,

                'payment_pending' =>
                $validated['payment_pending'] ?? 0,

                'payment_date' =>
                $validated['payment_date'] ?? null,

                'payment_method' =>
                $validated['payment_method'] ?? null,

                'payment_ref_no' =>
                $validated['payment_ref_no'] ?? null,

                'payment_status' =>
                $validated['payment_status'],

                /*
                | Invoice
                */

                'invoice_type' =>
                $validated['invoice_type'],

                'invoice_file' =>
                $invoiceFile,

                'follow_up_date' =>
                $validated['follow_up_date'] ?? null,

                'created_by' =>
                Auth::id(),
            ]);

            /*
            |--------------------------------------------------------------------------
            | Save Initial Remark
            |--------------------------------------------------------------------------
            */

            if (!empty($validated['remarks'])) {

                InvoiceRemark::create([

                    'invoice_id' =>
                    $invoice->id,

                    'remark_type' =>
                    $validated['remark_type'] ?? 'General',

                    'remarks' =>
                    $validated['remarks'],

                    'created_by' =>
                    Auth::id(),
                ]);
            }

            DB::commit();

            return redirect()
                ->route('invoices.index')
                ->with(
                    'success',
                    'Invoice Created Successfully.'
                );
        } catch (\Throwable $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Something went wrong while creating the invoice: ' .
                        $e->getMessage()
                );
        }
    }

    /**
     * Show Edit Invoice Form
     */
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
            ->where(
                'invoice_id',
                $invoice->id
            )
            ->latest()
            ->get();

        return view(
            'invoices.edit',
            compact(
                'invoice',
                'customers',
                'remarks',
                'setting'
            )
        );
    }


    /**
     * Display invoice details
     */
    public function show(Invoice $invoice)
    {
        $invoice->load(['customer', 'remarks']);

        return view('invoices.show', compact('invoice'));
    }

    /**
     * Update Invoice
     */
    public function update(
        Request $request,
        Invoice $invoice
    ) {
        $validated = $request->validate([

            'customer_id' =>
            'required|exists:customers,id',

            /*
            |--------------------------------------------------------------------------
            | Unique Invoice Number
            |--------------------------------------------------------------------------
            |
            | Ignore current invoice ID.
            |
            */

            'invoice_no' => [
                'required',
                'string',
                'max:16',

                Rule::unique(
                    'invoices',
                    'invoice_no'
                )->ignore(
                    $invoice->id
                ),
            ],

            'candidate_name' =>
            'required|string|max:255',

            'joining_date' =>
            'nullable|date',

            'candidate_type' =>
            'required|in:Full Time,Part Time,Contract,Internship,Freelance,Trainer',

            'gst_no' =>
            'required|string|max:20',

            'invoice_date' =>
            'required|date',

            /*
            |--------------------------------------------------------------------------
            | Amount Details
            |--------------------------------------------------------------------------
            */

            'base_amount' =>
            'required|numeric|min:0',

            'gst_percentage' =>
            'nullable|numeric|min:0|max:100',

            'gst_amount' =>
            'required|numeric|min:0',

            'invoice_amount' =>
            'required|numeric|min:0',

            'tds_percentage' =>
            'nullable|numeric|min:0|max:100',

            'tds_amount' =>
            'required|numeric|min:0',

            'payment_after_tds' =>
            'required|numeric|min:0',
            
            'tds_paid_by_customer' => 'required|in:No,Partial,Yes',
            'tds_paid_amount' => 'nullable|numeric|min:0',
            'tds_balance_amount' => 'nullable|numeric|min:0',

            'payment_received' =>
            'nullable|numeric|min:0',

            'payment_pending' =>
            'nullable|numeric|min:0',

            /*
            |--------------------------------------------------------------------------
            | Payment
            |--------------------------------------------------------------------------
            */

            'payment_date' =>
            'nullable|date',

            'payment_method' =>
            'nullable|string|max:100',

            'payment_ref_no' =>
            'nullable|string|max:255',

            'payment_status' =>
            'required|string|max:100',

            'invoice_type' =>
            'required|in:Proforma Invoice,Tax Invoice,Cash Invoice',

            'follow_up_date' =>
            'nullable|date',

            'invoice_file' =>
            'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',

            /*
            |--------------------------------------------------------------------------
            | Remarks
            |--------------------------------------------------------------------------
            */

            'remark_type' =>
            'nullable|string|max:100',

            'remarks' =>
            'nullable|string',
        ]);

        try {

            DB::beginTransaction();

            /*
            |--------------------------------------------------------------------------
            | Existing Invoice File
            |--------------------------------------------------------------------------
            */

            $invoiceFile = $invoice->invoice_file;

            /*
            |--------------------------------------------------------------------------
            | Upload New Invoice File
            |--------------------------------------------------------------------------
            */

            if ($request->hasFile('invoice_file')) {

                if (
                    $invoice->invoice_file &&
                    Storage::disk('public')
                    ->exists($invoice->invoice_file)
                ) {

                    Storage::disk('public')
                        ->delete(
                            $invoice->invoice_file
                        );
                }

                $invoiceFile = $request
                    ->file('invoice_file')
                    ->store(
                        'invoice_files',
                        'public'
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | Update Invoice
            |--------------------------------------------------------------------------
            */

            $paymentAfterTds =
                $validated['payment_after_tds'];

            $paymentReceived =
                $validated['payment_received'] ?? 0;

            $paymentPending =
                $paymentAfterTds - $paymentReceived;

            // Prevent negative pending amount
            if ($paymentPending < 0) {
                $paymentPending = 0;
            }

            $invoice->update([

                'customer_id' =>
                $validated['customer_id'],

                /*
                | Editable Invoice Number
                */

                'invoice_no' =>
                $validated['invoice_no'],

                'candidate_name' =>
                $validated['candidate_name'],

                'joining_date' =>
                $validated['joining_date'] ?? null,

                'candidate_type' =>
                $validated['candidate_type'],

                'gst_no' =>
                $validated['gst_no'],

                'invoice_date' =>
                $validated['invoice_date'],

                /*
                | GST
                */

                'base_amount' =>
                $validated['base_amount'],

                'gst_percentage' =>
                $validated['gst_percentage'] ?? 0,

                'gst_amount' =>
                $validated['gst_amount'],

                'invoice_amount' =>
                $validated['invoice_amount'],

                /*
                | TDS
                */

                'tds_paid_by_customer' =>
                $validated['tds_paid_by_customer'],

                'tds_paid_amount' =>
                $validated['tds_paid_amount'] ?? 0,

                'tds_balance_amount' =>
                $validated['tds_balance_amount'] ?? 0,

                'tds_percentage' =>
                $validated['tds_percentage'] ?? 0,

                'tds_amount' =>
                $validated['tds_amount'],

                'payment_after_tds' =>
                $paymentAfterTds,

                /*
                | Payment
                */

                'payment_received' =>
                $paymentReceived,

                'payment_pending' =>
                $paymentPending,

                'payment_date' =>
                $validated['payment_date'] ?? null,

                'payment_method' =>
                $validated['payment_method'] ?? null,

                'payment_ref_no' =>
                $validated['payment_ref_no'] ?? null,

                'payment_status' =>
                $validated['payment_status'],

                /*
                | Invoice Details
                */

                'invoice_type' =>
                $validated['invoice_type'],

                'invoice_file' =>
                $invoiceFile,

                'follow_up_date' =>
                $validated['follow_up_date'] ?? null,

                'updated_by' =>
                Auth::id(),
            ]);

            /*
            |--------------------------------------------------------------------------
            | Add New Remark
            |--------------------------------------------------------------------------
            */

            if (!empty($validated['remarks'])) {

                InvoiceRemark::create([

                    'invoice_id' =>
                    $invoice->id,

                    'remark_type' =>
                    $validated['remark_type']
                        ?? 'General',

                    'remarks' =>
                    $validated['remarks'],

                    'created_by' =>
                    Auth::id(),
                ]);
            }

            DB::commit();

            return redirect()
                ->route(
                    'invoices.edit',
                    $invoice->id
                )
                ->with(
                    'success',
                    'Invoice Updated Successfully.'
                );
        } catch (\Throwable $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Something went wrong while updating the invoice: ' .
                        $e->getMessage()
                );
        }
    }

    /**
     * Delete Invoice
     */
    public function destroy(Invoice $invoice)
    {
        if (
            $invoice->invoice_file &&
            Storage::disk('public')
            ->exists($invoice->invoice_file)
        ) {

            Storage::disk('public')
                ->delete($invoice->invoice_file);
        }

        $invoice->delete();

        return redirect()
            ->route('invoices.index')
            ->with(
                'success',
                'Invoice Deleted Successfully.'
            );
    }

    /**
     * Export Invoice Report
     */
    public function export(Request $request)
    {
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
        | Invoice Date Filter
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

            $month = explode(
                '-',
                $request->month
            );

            if (count($month) === 2) {

                $query->whereYear(
                    'invoice_date',
                    $month[0]
                )
                    ->whereMonth(
                        'invoice_date',
                        $month[1]
                    );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Customer Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('customer_id')) {

            $query->whereIn(
                'customer_id',
                (array) $request->customer_id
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
                (array) $request->payment_status
            );
        }

        $invoices = $query
            ->latest()
            ->get();

        $fileName =
            'invoice_report_' .
            now()->format('Ymd_His') .
            '.xlsx';

        /*
        |--------------------------------------------------------------------------
        | Save Excel File
        |--------------------------------------------------------------------------
        */

        Excel::store(
            new InvoiceExport($invoices),
            $fileName,
            'public'
        );

        /*
        |--------------------------------------------------------------------------
        | Send Email
        |--------------------------------------------------------------------------
        */

        Mail::to(
            auth()->user()->email
        )->send(
            new InvoiceExportMail($fileName)
        );

        /*
        |--------------------------------------------------------------------------
        | Download File
        |--------------------------------------------------------------------------
        */

        return Excel::download(
            new InvoiceExport($invoices),
            $fileName
        );
    }
}
