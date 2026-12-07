<?php

namespace App\Mail;

use App\Models\CompanySetting;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public Invoice $invoice;

    public $company;

    public function __construct(Invoice $invoice)
    {
        $this->invoice = $invoice->load([
            'customer',
            'items',
        ]);

        $this->company = CompanySetting::first();
    }

    public function build()
    {
        // Generate the PDF using your existing downloadable invoice template.
        $pdf = Pdf::loadView('invoice.pdf', [
            'invoice' => $this->invoice,
            'company' => $this->company,
        ])->setPaper('a4', 'portrait');

        return $this
            ->subject(
                'Payment Confirmation - Invoice ' .
                $this->invoice->invoice_number
            )
            ->view('email.payment-confirmation')
            ->with([
                'invoice' => $this->invoice,
                'company' => $this->company,
            ])
            ->attachData(
                $pdf->output(),
                'Paid-Invoice-' . $this->invoice->invoice_number . '.pdf',
                [
                    'mime' => 'application/pdf',
                ]
            );
    }
}
