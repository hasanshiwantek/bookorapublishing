<?php

namespace App\Mail;

use App\Models\CompanySetting;
use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InvoiceMail extends Mailable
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
        return $this
            ->subject(
                'Invoice ' . $this->invoice->invoice_number .
                ' - ' . ($this->company->company_name ?? 'Bookora Publishing')
            )
            ->view('email.invoice');
    }
}