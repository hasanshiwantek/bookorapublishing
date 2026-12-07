<?php

namespace App\Filament\Resources\InvoiceResource\Pages;

use App\Filament\Resources\InvoiceResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;
use App\Models\CompanySetting;

class CreateInvoice extends CreateRecord
{
    protected static string $resource = InvoiceResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $company = CompanySetting::first();

        if (!$company) {
            $company = CompanySetting::create([
                'company_name' => 'Bookora Publishing',
                'invoice_prefix' => 'INV-',
                'invoice_next_number' => 1001,
            ]);
        }

        $nextNumber = $company->invoice_next_number;

        $prefix = $company->invoice_prefix ?: 'INV-';

        $data['invoice_number'] =
            $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        $data['public_token'] = Str::random(64);

        $data['status'] = $data['status'] ?? 'draft';

        // Increase the next invoice number
        $company->update([
            'invoice_next_number' => $nextNumber + 1,
        ]);

        return $data;
    }

    protected function afterCreate(): void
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

            // Make sure item total is also correct in database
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