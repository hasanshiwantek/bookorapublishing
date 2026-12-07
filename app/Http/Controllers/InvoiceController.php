<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\CompanySetting;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    /**
     * Display a public invoice.
     */
    public function show($token)
    {
        $invoice = Invoice::with([
            'customer',
            'items',
        ])
            ->where('public_token', $token)
            ->firstOrFail();

        $company = CompanySetting::first();

        return view('invoice.show', compact(
            'invoice',
            'company'
        ));
    }

    public function downloadPdf($token)
    {
        $invoice = Invoice::with(['customer', 'items'])
            ->where('public_token', $token)
            ->firstOrFail();

        $company = CompanySetting::first();

        $pdf = Pdf::loadView('invoice.pdf', compact(
            'invoice',
            'company'
        ));

        return $pdf->download(
            'Invoice-' . $invoice->invoice_number . '.pdf'
        );
    }
}