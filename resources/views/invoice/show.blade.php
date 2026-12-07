@php
    $currencySymbol = match (strtolower($invoice->currency)) {
        'usd' => '$',
        'eur' => '€',
        'gbp' => '£',
        'pkr' => '₨',
        default => strtoupper($invoice->currency),
    };
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Invoice {{ $invoice->invoice_number }}
    </title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 40px 20px;
            background: #f4f6f8;
            color: #1f2937;
            font-family: Arial, Helvetica, sans-serif;
        }

        .invoice-wrapper {
            max-width: 900px;
            margin: 0 auto;
        }

        .invoice {
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.08);
        }

        .invoice-header {
            padding: 35px 40px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            gap: 30px;
            background: #011f52;
        }

        .company-name {
            font-size: 26px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 8px;
        }

        .company-info {
            color: #fff;
            font-size: 14px;
            line-height: 1.6;
        }

        .invoice-heading {
            text-align: right;
             min-width: 200px;
        }

        .invoice-heading h1 {
            margin: 0 0 8px;
            font-size: 34px;
            color: #fff;
            letter-spacing: 1px;
        }

        .invoice-number {
            color: #fff;
            font-size: 14px;
            white-space: nowrap;
        }

        .invoice-body {
            padding: 40px;
        }

        .top-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }

        .detail-title {
            font-size: 12px;
            font-weight: 700;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 10px;
        }

        .customer-name {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 5px;
            color: #111827;
        }

        .customer-details {
            color: #6b7280;
            font-size: 14px;
            line-height: 1.7;
        }

        .invoice-dates {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .date-value {
            font-size: 15px;
            font-weight: 600;
            color: #111827;
        }

        .status-wrapper {
            margin-top: 12px;
        }

        .status {
            display: inline-block;
            padding: 7px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-draft {
            background: #f3f4f6;
            color: #4b5563;
        }

        .status-pending {
            background: #fff7ed;
            color: #c2410c;
        }

        .status-paid {
            background: #ecfdf5;
            color: #047857;
        }

        .status-cancelled {
            background: #fef2f2;
            color: #dc2626;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .invoice-table th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .4px;
            font-weight: 700;
            padding: 14px 15px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        .invoice-table th.text-right,
        .invoice-table td.text-right {
            text-align: right;
        }

        .invoice-table td {
            padding: 18px 15px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
            color: #374151;
        }

        .item-description {
            font-weight: 600;
            color: #111827;
        }

        .totals {
            width: 350px;
            max-width: 100%;
            margin-left: auto;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            gap: 30px;
            padding: 9px 0;
            font-size: 14px;
            color: #6b7280;
        }

        .total-row strong {
            color: #111827;
        }

        .grand-total {
            border-top: 2px solid #111827;
            margin-top: 10px;
            padding-top: 15px;
            font-size: 20px;
            font-weight: 700;
            color: #111827;
        }

        .invoice-notes {
            margin-top: 40px;
            padding: 20px;
            background: #f9fafb;
            border-radius: 8px;
        }

        .invoice-notes-title {
            font-weight: 700;
            margin-bottom: 8px;
            color: #111827;
        }

        .invoice-notes-text {
            color: #6b7280;
            font-size: 14px;
            line-height: 1.7;
            white-space: pre-line;
        }

        .invoice-actions {
            padding: 25px 40px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 20px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: .2s ease;
        }

        .btn-primary {
            background: #111827;
            color: #ffffff;
        }

        .btn-primary:hover {
            background: #000000;
        }

        .btn-secondary {
            background: #ffffff;
            color: #374151;
            border: 1px solid #d1d5db;
        }

        .btn-secondary:hover {
            background: #f9fafb;
        }

        .btn-disabled {
            background: #e5e7eb;
            color: #9ca3af;
            cursor: not-allowed;
        }

        .payment-notice {
            margin: 0 40px 30px;
            padding: 15px 18px;
            border-radius: 8px;
            background: #fff0e1;
            color: #f79738;
            font-size: 14px;
            text-align: center;
            font-weight: 600;
        }

        @media (max-width: 700px) {

            body {
                padding: 15px;
            }

            .invoice-header {
                padding: 25px;
                flex-direction: column;
            }

            .invoice-heading {
                text-align: left;
            }

            .invoice-body {
                padding: 25px;
            }

            .top-details {
                grid-template-columns: 1fr;
            }

            .invoice-table {
                min-width: 600px;
            }

            .table-wrapper {
                overflow-x: auto;
            }

            .invoice-actions {
                padding: 20px 25px;
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .payment-notice {
                margin: 0 25px 25px;
            }
        }

        @media print {

            body {
                padding: 0;
                background: #ffffff;
            }

            .invoice {
                box-shadow: none;
                border-radius: 0;
            }

            .invoice-actions {
                display: none !important;
            }

            .payment-notice {
                display: none !important;
            }

            @page {
                margin: 15mm;
            }

        }

    </style>
</head>

<body>

<div class="invoice-wrapper">

    <div class="invoice">

        {{-- Header --}}
        <div class="invoice-header">

            <div>

                <div class="company-name">

                    @if($company && $company->logo)
                        <img
                            class="img-fluid main-logo"
                            src="{{ asset($company->logo) }}"
                            width="45%"
                            alt="{{ $company->company_name }}"
                        >
                    @else
                        <h2 style="color: #fff; margin: 0;">
                            {{ $company->company_name ?? 'Bookora Publishing' }}
                        </h2>
                    @endif

                </div>

                <div class="company-info">

                    @if($company && $company->address)
                        {{ $company->address }}<br>
                    @endif

                    @if($company && ($company->city || $company->state || $company->postal_code))
                        {{ $company->city }}

                        @if($company->city && $company->state)
                            ,
                        @endif

                        {{ $company->state }}

                        @if($company->postal_code)
                            {{ $company->postal_code }}
                        @endif

                        <br>
                    @endif

                    @if($company && $company->country)
                        {{ $company->country }}<br>
                    @endif

                    @if($company && $company->email)
                        {{ $company->email }}
                    @endif

                </div>

            </div>

            <div class="invoice-heading">

                <h1>INVOICE</h1>

                <div class="invoice-number">
                    #{{ $invoice->invoice_number }}
                </div>

            </div>

        </div>


        {{-- Body --}}
        <div class="invoice-body">

            <div class="top-details">

                {{-- Customer --}}
                <div>

                    <div class="detail-title">
                        Bill To
                    </div>

                    <div class="customer-name">
                        {{ $invoice->customer->name }}
                    </div>

                    <div class="customer-details">

                        @if($invoice->customer->company)
                            {{ $invoice->customer->company }}<br>
                        @endif

                        {{ $invoice->customer->email }}<br>

                        @if($invoice->customer->phone)
                            {{ $invoice->customer->phone }}<br>
                        @endif

                        @if($invoice->customer->address)
                            {{ $invoice->customer->address }}<br>
                        @endif

                        @if($invoice->customer->city)
                            {{ $invoice->customer->city }}
                        @endif

                        @if($invoice->customer->postal_code)
                            {{ $invoice->customer->postal_code }}
                        @endif

                        @if($invoice->customer->country)
                            <br>{{ $invoice->customer->country }}
                        @endif

                    </div>

                </div>


                {{-- Invoice Dates --}}
                <div>

                    <div class="invoice-dates">

                        <div>

                            <div class="detail-title">
                                Invoice Date
                            </div>

                            <div class="date-value">
                                {{ $invoice->invoice_date
                                    ? $invoice->invoice_date->format('M d, Y')
                                    : '-' }}
                            </div>

                        </div>

                        <div>

                            <div class="detail-title">
                                Due Date
                            </div>

                            <div class="date-value">
                                {{ $invoice->due_date
                                    ? $invoice->due_date->format('M d, Y')
                                    : '-' }}
                            </div>

                        </div>

                    </div>


                    <div class="status-wrapper">

                        @php
                            $statusClass = match ($invoice->status) {
                                'paid' => 'status-paid',
                                'pending' => 'status-pending',
                                'cancelled' => 'status-cancelled',
                                default => 'status-draft',
                            };
                        @endphp

                        <span class="status {{ $statusClass }}">
                            {{ ucfirst($invoice->status) }}
                        </span>

                    </div>

                </div>

            </div>


            {{-- Items --}}
            <div class="table-wrapper">

                <table class="invoice-table">

                    <thead>
                        <tr>
                            <th>Description</th>
                            <th class="text-right">Qty</th>
                            <th class="text-right">Unit Price</th>
                            <th class="text-right">Total</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($invoice->items as $item)

                            <tr>

                                <td>
                                    <div class="item-description">
                                        {{ $item->description }}
                                    </div>
                                </td>

                                <td class="text-right">
                                    {{ number_format($item->quantity, 2) }}
                                </td>

                                <td class="text-right">
                                     {{ $currencySymbol }}{{ number_format($item->unit_price, 2) }}
                                </td>

                                <td class="text-right">
                                     {{ $currencySymbol }}{{ number_format($item->total, 2) }}
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


            {{-- Totals --}}
            <div class="totals">

                <div class="total-row">

                    <span>
                        Subtotal
                    </span>

                    <strong>
                         {{ $currencySymbol }}{{ number_format($invoice->subtotal, 2) }}
                    </strong>

                </div>


                @if((float) $invoice->discount > 0)

                    <div class="total-row">

                        <span>
                            Discount
                        </span>

                        <strong>
                            -  {{ $currencySymbol }}{{ number_format($invoice->discount, 2) }}
                        </strong>

                    </div>

                @endif


                @if((float) $invoice->tax > 0)

                    <div class="total-row">

                        <span>
                            Tax
                        </span>

                        <strong>
                             {{ $currencySymbol }}{{ number_format($invoice->tax, 2) }}
                        </strong>

                    </div>

                @endif


                <div class="total-row grand-total">

                    <span>
                        Total
                    </span>

                    <strong>
                         {{ $currencySymbol }}{{ number_format($invoice->total, 2) }}
                    </strong>

                </div>

            </div>


            {{-- Notes --}}
            @if($invoice->notes)

                <div class="invoice-notes">

                    <div class="invoice-notes-title">
                        Notes
                    </div>

                    <div class="invoice-notes-text">
                        {{ $invoice->notes }}
                    </div>

                </div>

            @endif

        </div>


        {{-- Paid Notice --}}
        @if($invoice->status === 'paid')

            <div class="payment-notice">
                This invoice has been paid.
            </div>

        @endif


        {{-- Actions --}}
        <div class="invoice-actions">

            @if($invoice->status === 'paid')

                <button
                    type="button"
                    class="btn btn-disabled"
                    disabled
                >
                    Paid
                </button>

            @elseif($invoice->status === 'cancelled')

                <button
                    type="button"
                    class="btn btn-disabled"
                    disabled
                >
                    Cancelled
                </button>

            @else

                <a
                    href="{{ route('invoice.payment.checkout', $invoice->public_token) }}"
                    class="btn btn-primary"
                >
                    Pay Now
                </a>

            @endif


            <a
                href="#"
                class="btn btn-secondary"
                onclick="window.print(); return false;"
            >
                Print
            </a>

            <a
                href="{{ route('invoice.download', $invoice->public_token) }}"
                class="btn btn-secondary"
            >
                Download PDF
            </a>

        </div>

    </div>

</div>

</body>
</html>