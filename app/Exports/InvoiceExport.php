<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Carbon\Carbon;

class InvoiceExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected $invoices;


    public function __construct($invoices)
    {
        $this->invoices = $invoices;
    }



    public function collection()
    {
        return $this->invoices->map(function ($invoice) {

            return [

                'Invoice No' => $invoice->invoice_no,


                'Invoice Date' => $invoice->invoice_date
                    ? Carbon::parse($invoice->invoice_date)->format('d-m-Y')
                    : '',


                'Month' => $invoice->invoice_date
                    ? Carbon::parse($invoice->invoice_date)->format('M-Y')
                    : '',


                'Customer' => $invoice->customer->customer ?? '',


                'Candidate Name' => $invoice->candidate_name,


                'Invoice Type' => $invoice->invoice_type,



                'Base Amount' => $invoice->base_amount,


                'GST Amount' => $invoice->gst_amount,


                'Invoice Amount' => $invoice->invoice_amount,


                'TDS Amount' => $invoice->tds_amount,


                'Payment After TDS' => $invoice->payment_after_tds,


                'Payment Received' => $invoice->payment_received,



                'Payment Date' => $invoice->payment_date
                    ? Carbon::parse($invoice->payment_date)->format('d-m-Y')
                    : '',



                'Payment Method' => $invoice->payment_method,


                'Payment Ref No' => $invoice->payment_ref_no,


                'Payment Status' => $invoice->payment_status,



                'Follow Up Date' => $invoice->follow_up_date
                    ? Carbon::parse($invoice->follow_up_date)->format('d-m-Y')
                    : '',



                'Invoice File' => $invoice->invoice_file
                    ? asset('storage/' . $invoice->invoice_file)
                    : '',



                'Created By' => $invoice->createdBy->name ?? '',


                'Updated By' => $invoice->updatedBy->name ?? '',



                'Created At' => $invoice->created_at
                    ? Carbon::parse($invoice->created_at)->format('d-m-Y H:i:s')
                    : '',



                'Updated At' => $invoice->updated_at
                    ? Carbon::parse($invoice->updated_at)->format('d-m-Y H:i:s')
                    : '',

            ];
        });
    }



    public function headings(): array
    {
        return [

            'Invoice No',

            'Invoice Date',

            'Month',

            'Customer',

            'Candidate Name',

            'Invoice Type',

            'Base Amount',

            'GST Amount',

            'Invoice Amount',

            'TDS Amount',

            'Payment After TDS',

            'Payment Received',

            'Payment Date',

            'Payment Method',

            'Payment Ref No',

            'Payment Status',

            'Follow Up Date',

            'Invoice File',

            'Created By',

            'Updated By',

            'Created At',

            'Updated At',

        ];
    }
}