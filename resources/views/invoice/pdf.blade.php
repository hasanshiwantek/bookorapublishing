<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>

    <style>
        @page {
            margin: 25px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1f2937;
            line-height: 1.5;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .invoice-header {
            background-color: #011f52;
            color: #ffffff;
        }

        .invoice-header td {
            padding: 24px;
            vertical-align: top;
        }

        .company-logo {
            max-width: 180px;
            max-height: 75px;
        }

        .company-name {
            font-size: 23px;
            font-weight: bold;
            color: #ffffff;
            margin-bottom: 8px;
        }

        .company-info {
            color: #ffffff;
            font-size: 10px;
            line-height: 1.7;
        }

        .invoice-heading {
            text-align: right;
            white-space: nowrap;
        }

        .invoice-heading h1 {
            font-size: 29px;
            margin: 0 0 8px;
            color: #ffffff;
        }

        .invoice-number {
            font-size: 12px;
            color: #ffffff;
        }

        .invoice-body {
            padding: 25px 5px;
        }

        .details-table {
            margin-bottom: 30px;
        }

        .details-table td {
            width: 50%;
            vertical-align: top;
            padding: 5px 10px 5px 0;
        }

        .section-title {
            color: #6b7280;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .customer-name {
            font-size: 15px;
            font-weight: bold;
            color: #111827;
            margin-bottom: 4px;
        }

        .customer-details {
            color: #6b7280;
            font-size: 11px;
            line-height: 1.8;
        }

        .date-label {
            color: #6b7280;
            font-size: 10px;
            text-transform: uppercase;
        }

        .date-value {
            color: #111827;
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .status {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-paid {
            background: #ecfdf5;
            color: #047857;
        }

        .status-pending {
            background: #fff7ed;
            color: #c2410c;
        }

        .status-cancelled {
            background: #fef2f2;
            color: #dc2626;
        }

        .status-draft {
            background: #f3f4f6;
            color: #4b5563;
        }

        .items-table {
            margin-bottom: 25px;
        }

        .items-table thead {
            display: table-header-group;
        }

        .items-table th {
            background: #f3f4f6;
            color: #4b5563;
            font-size: 10px;
            text-transform: uppercase;
            text-align: left;
            padding: 11px 9px;
            border-bottom: 1px solid #d1d5db;
        }

        .items-table td {
            padding: 12px 9px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: top;
            overflow-wrap: break-word;
        }

        .items-table tr {
            page-break-inside: avoid;
        }

        .text-right {
            text-align: right !important;
        }

        .description {
            font-weight: bold;
            color: #111827;
        }

        .totals {
            width: 55%;
            margin-left: auto;
            margin-bottom: 25px;
        }

        .totals td {
            padding: 7px 4px;
        }

        .totals .label {
            color: #6b7280;
        }

        .totals .amount {
            text-align: right;
            font-weight: bold;
            white-space: nowrap;
        }

        .grand-total td {
            border-top: 2px solid #111827;
            padding-top: 12px;
            font-size: 16px;
            color: #111827;
        }

        .notes {
            margin-top: 25px;
            padding: 15px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
        }

        .notes-title {
            font-weight: bold;
            margin-bottom: 6px;
            color: #111827;
        }

        .notes-text {
            color: #4b5563;
            white-space: pre-wrap;
            overflow-wrap: break-word;
        }

        .payment-notice {
            margin-top: 20px;
            padding: 12px;
            text-align: center;
            background: #ecfdf5;
            color: #047857;
            font-weight: bold;
            border: 1px solid #a7f3d0;
        }

        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #9ca3af;
            font-size: 9px;
        }
    </style>
</head>
<body>

@php
    $currencySymbol = match (strtolower($invoice->currency ?? 'usd')) {
        'usd' => '$',
        'eur' => '€',
        'gbp' => '£',
        'pkr' => '₨',
        default => strtoupper($invoice->currency ?? 'USD') . ' ',
    };

    $statusClass = match ($invoice->status) {
        'paid' => 'status-paid',
        'pending' => 'status-pending',
        'cancelled' => 'status-cancelled',
        default => 'status-draft',
    };

    $formatDate = function ($date) {
        if (!$date) {
            return '-';
        }

        return $date instanceof \Carbon\CarbonInterface
            ? $date->format('M d, Y')
            : \Carbon\Carbon::parse($date)->format('M d, Y');
    };
@endphp

{{-- Company and invoice header --}}
<table class="invoice-header">
    <tr>
        <td style="width: 65%;">
            @if($company && $company->logo)
                <img
                    class="company-logo"
                    src="{{ public_path($company->logo) }}"
                    alt="{{ $company->company_name }}"
                >
            @else
                <div class="company-name">
                    {{ $company->company_name ?? 'Bookora Publishing' }}
                </div>
            @endif

            <div class="company-info">
                @if($company && $company->address)
                    {{ $company->address }}<br>
                @endif

                @if($company && ($company->city || $company->state || $company->postal_code))
                    {{ $company->city }}
                    @if($company->city && $company->state), @endif
                    {{ $company->state }}
                    {{ $company->postal_code }}<br>
                @endif

                @if($company && $company->country)
                    {{ $company->country }}<br>
                @endif

                @if($company && $company->email)
                    {{ $company->email }}<br>
                @endif

                @if($company && $company->phone)
                    {{ $company->phone }}<br>
                @endif

                @if($company && $company->website)
                    {{ $company->website }}
                @endif
            </div>
        </td>

        <td class="invoice-heading" style="width: 35%;">
            <h1>INVOICE</h1>
            <div class="invoice-number">
                #{{ $invoice->invoice_number }}
            </div>
            <div style="margin-top: 12px;">
                <span class="status {{ $statusClass }}">
                    {{ ucfirst($invoice->status) }}
                </span>
            </div>
        </td>
    </tr>
</table>

<div class="invoice-body">

    {{-- Customer and dates --}}
    <table class="details-table">
        <tr>
            <td>
                <div class="section-title">Bill To</div>

                <div class="customer-name">
                    {{ $invoice->customer->name ?? 'Customer' }}
                </div>

                <div class="customer-details">
                    @if($invoice->customer)
                        @if($invoice->customer->company)
                            {{ $invoice->customer->company }}<br>
                        @endif

                        @if($invoice->customer->email)
                            {{ $invoice->customer->email }}<br>
                        @endif

                        @if($invoice->customer->phone)
                            {{ $invoice->customer->phone }}<br>
                        @endif

                        @if($invoice->customer->address)
                            {{ $invoice->customer->address }}<br>
                        @endif

                        @if($invoice->customer->city || $invoice->customer->state || $invoice->customer->postal_code)
                            {{ $invoice->customer->city }}
                            @if($invoice->customer->city && $invoice->customer->state), @endif
                            {{ $invoice->customer->state }}
                            {{ $invoice->customer->postal_code }}<br>
                        @endif

                        @if($invoice->customer->country)
                            {{ $invoice->customer->country }}
                        @endif
                    @endif
                </div>
            </td>

            <td>
                <table>
                    <tr>
                        <td style="padding: 0 0 10px;">
                            <div class="date-label">Invoice Date</div>
                            <div class="date-value">
                                {{ $formatDate($invoice->invoice_date) }}
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 0;">
                            <div class="date-label">Due Date</div>
                            <div class="date-value">
                                {{ $formatDate($invoice->due_date) }}
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- Invoice line items --}}
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 46%;">Description</th>
                <th class="text-right" style="width: 12%;">Qty</th>
                <th class="text-right" style="width: 21%;">Unit Price</th>
                <th class="text-right" style="width: 21%;">Total</th>
            </tr>
        </thead>

        <tbody>
            @forelse($invoice->items as $item)
                <tr>
                    <td>
                        <div class="description">
                            {{ $item->description }}
                        </div>
                    </td>

                    <td class="text-right">
                        {{ number_format((float) $item->quantity, 2) }}
                    </td>

                    <td class="text-right">
                        {{ $currencySymbol }}{{ number_format((float) $item->unit_price, 2) }}
                    </td>

                    <td class="text-right">
                        {{ $currencySymbol }}{{ number_format((float) $item->total, 2) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No invoice items.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Totals --}}
    <table class="totals">
        <tr>
            <td class="label">Subtotal</td>
            <td class="amount">
                {{ $currencySymbol }}{{ number_format((float) $invoice->subtotal, 2) }}
            </td>
        </tr>

        @if((float) $invoice->discount > 0)
            <tr>
                <td class="label">Discount</td>
                <td class="amount">
                    -{{ $currencySymbol }}{{ number_format((float) $invoice->discount, 2) }}
                </td>
            </tr>
        @endif

        @if((float) $invoice->tax > 0)
            <tr>
                <td class="label">Tax</td>
                <td class="amount">
                    {{ $currencySymbol }}{{ number_format((float) $invoice->tax, 2) }}
                </td>
            </tr>
        @endif

        <tr class="grand-total">
            <td>Total</td>
            <td class="amount">
                {{ $currencySymbol }}{{ number_format((float) $invoice->total, 2) }}
            </td>
        </tr>
    </table>

    {{-- Invoice notes --}}
    @if($invoice->notes)
        <div class="notes">
            <div class="notes-title">Notes</div>
            <div class="notes-text">{{ $invoice->notes }}</div>
        </div>
    @endif

    {{-- Payment confirmation --}}
    @if($invoice->status === 'paid')
        <div class="payment-notice">
            This invoice has been paid.
            @if($invoice->paid_at)
                <br>Payment date: {{ $formatDate($invoice->paid_at) }}
            @endif
        </div>
    @endif

    <div class="footer">
        {{ $company->company_name ?? 'Bookora Publishing' }}
        &mdash; Invoice {{ $invoice->invoice_number }}
    </div>

</div>

</body>
</html>