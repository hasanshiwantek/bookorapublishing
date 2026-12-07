<?php

namespace App\Filament\Resources\InvoiceResource\Pages;

use App\Filament\Resources\InvoiceResource;
use Filament\Resources\Pages\EditRecord;

class EditInvoice extends EditRecord
{
    protected static string $resource = InvoiceResource::class;

    protected function afterSave(): void
    {
        $this->calculateInvoiceTotals();
    }

    protected function calculateInvoiceTotals(): void
    {
        $invoice = $this->record;

        // Get the actual saved invoice items
        $items = $invoice->items()->get();

        $subtotal = 0;

        foreach ($items as $item) {

            $quantity = (float) $item->quantity;
            $unitPrice = (float) $item->unit_price;

            $itemTotal = $quantity * $unitPrice;

            // Make sure item total is correct
            $item->update([
                'total' => number_format($itemTotal, 2, '.', ''),
            ]);

            $subtotal += $itemTotal;
        }

        $discount = (float) ($invoice->discount ?? 0);
        $tax = (float) ($invoice->tax ?? 0);

        $total = $subtotal - $discount + $tax;

        if ($total < 0) {
            $total = 0;
        }

        $invoice->update([
            'subtotal' => number_format($subtotal, 2, '.', ''),
            'total' => number_format($total, 2, '.', ''),
        ]);
    }
}