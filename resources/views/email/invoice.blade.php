
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice->invoice_number }}</title>
</head>
<body style="margin:0; padding:0; background-color:#f3f4f6; font-family:Arial,Helvetica,sans-serif; color:#1f2937;">

@php
    $companyName = $company->company_name ?? 'Bookora Publishing';

    $currencySymbol = match (strtolower($invoice->currency ?? 'usd')) {
        'usd' => '$',
        'eur' => '€',
        'gbp' => '£',
        'pkr' => '₨',
        default => strtoupper($invoice->currency ?? 'USD') . ' ',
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

<table role="presentation" width="100%" cellpadding="0" cellspacing="0"
       border="0" style="background-color:#f3f4f6; width:100%;">
    <tr>
        <td align="center" style="padding:30px 12px;">

            <table role="presentation" width="620" cellpadding="0" cellspacing="0"
                   border="0"
                   style="width:100%; max-width:620px; background:#ffffff; border:1px solid #e5e7eb;">

                {{-- Company header --}}
                
                <tr>
                    <td align="center"
                        style="background:#011f52; padding:30px 24px; text-align:center;">

                        {{-- Company logo --}}
                        @if($company && $company->logo)
                            <img
                                src="{{ asset($company->logo) }}"
                                alt="{{ $companyName }}"
                                width="240"
                                style="display:block; width:240px; max-width:100%; height:auto; border:0; margin:0 auto;"
                            >
                        @else
                            <div style="font-family:Arial,Helvetica,sans-serif; font-size:26px; font-weight:bold; color:#ffffff; text-align:center; margin-bottom:18px;">
                                {{ $companyName }}
                            </div>
                        @endif

                    </td>
                </tr>


                {{-- Greeting --}}
                <tr>
                    <td style="padding:30px 32px 15px;">

                        <h2 style="margin:0 0 18px; font-size:22px; line-height:1.4; color:#111827;">
                            Your invoice is ready
                        </h2>

                        <p style="margin:0 0 12px; font-size:14px; line-height:1.8;">
                            Hello {{ $invoice->customer->name ?? 'Customer' }},
                        </p>

                        <p style="margin:0; font-size:14px; line-height:1.8; color:#4b5563;">
                            Please find your invoice details below. You can review
                            the charges and securely complete your payment using
                            the link provided.
                        </p>

                    </td>
                </tr>

                {{-- Invoice summary --}}
                <tr>
                    <td style="padding:10px 32px 20px;">

                        <table role="presentation" width="100%" cellpadding="0"
                               cellspacing="0" border="0"
                               style="border:1px solid #e5e7eb;">

                            <tr>
                                <td style="padding:12px 14px; background:#f9fafb; font-size:13px; color:#6b7280;">
                                    Invoice Number
                                </td>
                                <td align="right"
                                    style="padding:12px 14px; background:#f9fafb; font-size:14px; font-weight:bold;">
                                    {{ $invoice->invoice_number }}
                                </td>
                            </tr>

                            <tr>
                                <td style="padding:12px 14px; border-top:1px solid #e5e7eb; font-size:13px; color:#6b7280;">
                                    Invoice Date
                                </td>
                                <td align="right"
                                    style="padding:12px 14px; border-top:1px solid #e5e7eb; font-size:13px;">
                                    {{ $formatDate($invoice->invoice_date) }}
                                </td>
                            </tr>

                            <tr>
                                <td style="padding:12px 14px; border-top:1px solid #e5e7eb; font-size:13px; color:#6b7280;">
                                    Due Date
                                </td>
                                <td align="right"
                                    style="padding:12px 14px; border-top:1px solid #e5e7eb; font-size:13px;">
                                    {{ $formatDate($invoice->due_date) }}
                                </td>
                            </tr>

                            <tr>
                                <td style="padding:16px 14px; border-top:1px solid #e5e7eb; font-size:15px; font-weight:bold;">
                                    Amount Due
                                </td>
                                <td align="right"
                                    style="padding:16px 14px; border-top:1px solid #e5e7eb; font-size:20px; font-weight:bold; color:#011f52; white-space:nowrap;">
                                    {{ $currencySymbol }}{{ number_format((float) $invoice->total, 2) }}
                                </td>
                            </tr>

                        </table>

                    </td>
                </tr>

                {{-- View invoice button --}}
                <tr>
                    <td align="center" style="padding:5px 32px 30px;">

                        <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td align="center" bgcolor="#011f52" style="border-radius:5px;">
                                    <a href="{{ route('invoice.show', $invoice->public_token) }}"
                                       style="display:inline-block; padding:14px 28px; color:#ffffff; font-size:14px; font-weight:bold; text-decoration:none; border-radius:5px;">
                                        View Invoice &amp; Pay
                                    </a>
                                </td>
                            </tr>
                        </table>

                        <p style="margin:18px 0 0; font-size:12px; line-height:1.8; color:#6b7280;">
                            Please use the button above to view your invoice and
                            complete payment securely.
                        </p>

                    </td>
                </tr>

                {{-- Invoice items --}}
                <!-- <tr>
                    <td style="padding:0 32px 25px;">

                        <h3 style="margin:0 0 14px; font-size:16px; color:#111827;">
                            Invoice Items
                        </h3>

                        <table role="presentation" width="100%" cellpadding="0"
                               cellspacing="0" border="0"
                               style="width:100%; border-collapse:collapse;">

                            <tr>
                                <th align="left"
                                    style="padding:10px 7px; background:#f3f4f6; border-bottom:1px solid #e5e7eb; font-size:11px; color:#4b5563;">
                                    Description
                                </th>
                                <th align="right"
                                    style="padding:10px 7px; background:#f3f4f6; border-bottom:1px solid #e5e7eb; font-size:11px; color:#4b5563;">
                                    Qty
                                </th>
                                <th align="right"
                                    style="padding:10px 7px; background:#f3f4f6; border-bottom:1px solid #e5e7eb; font-size:11px; color:#4b5563;">
                                    Unit Price
                                </th>
                                <th align="right"
                                    style="padding:10px 7px; background:#f3f4f6; border-bottom:1px solid #e5e7eb; font-size:11px; color:#4b5563;">
                                    Total
                                </th>
                            </tr>

                            @foreach($invoice->items as $item)
                                <tr>
                                    <td style="padding:12px 7px; border-bottom:1px solid #e5e7eb; font-size:12px; overflow-wrap:anywhere;">
                                        {{ $item->description }}
                                    </td>

                                    <td align="right"
                                        style="padding:12px 7px; border-bottom:1px solid #e5e7eb; font-size:12px;">
                                        {{ rtrim(rtrim(number_format((float) $item->quantity, 2, '.', ''), '0'), '.') }}
                                    </td>

                                    <td align="right"
                                        style="padding:12px 7px; border-bottom:1px solid #e5e7eb; font-size:12px; white-space:nowrap;">
                                        {{ $currencySymbol }}{{ number_format((float) $item->unit_price, 2) }}
                                    </td>

                                    <td align="right"
                                        style="padding:12px 7px; border-bottom:1px solid #e5e7eb; font-size:12px; white-space:nowrap;">
                                        {{ $currencySymbol }}{{ number_format((float) $item->total, 2) }}
                                    </td>
                                </tr>
                            @endforeach

                        </table>

                        {{-- Totals --}}
                        <table role="presentation" width="100%" cellpadding="0"
                               cellspacing="0" border="0"
                               style="margin-top:15px;">

                            <tr>
                                <td align="right"
                                    style="padding:6px 8px; font-size:13px; color:#6b7280;">
                                    Subtotal
                                </td>
                                <td align="right"
                                    style="width:140px; padding:6px 0; font-size:13px; white-space:nowrap;">
                                    {{ $currencySymbol }}{{ number_format((float) $invoice->subtotal, 2) }}
                                </td>
                            </tr>

                            @if((float) $invoice->discount > 0)
                                <tr>
                                    <td align="right"
                                        style="padding:6px 8px; font-size:13px; color:#6b7280;">
                                        Discount
                                    </td>
                                    <td align="right"
                                        style="padding:6px 0; font-size:13px; white-space:nowrap;">
                                        -{{ $currencySymbol }}{{ number_format((float) $invoice->discount, 2) }}
                                    </td>
                                </tr>
                            @endif

                            @if((float) $invoice->tax > 0)
                                <tr>
                                    <td align="right"
                                        style="padding:6px 8px; font-size:13px; color:#6b7280;">
                                        Tax
                                    </td>
                                    <td align="right"
                                        style="padding:6px 0; font-size:13px; white-space:nowrap;">
                                        {{ $currencySymbol }}{{ number_format((float) $invoice->tax, 2) }}
                                    </td>
                                </tr>
                            @endif

                            <tr>
                                <td align="right"
                                    style="padding:13px 8px; border-top:2px solid #011f52; font-size:15px; font-weight:bold;">
                                    Total
                                </td>
                                <td align="right"
                                    style="padding:13px 0; border-top:2px solid #011f52; font-size:16px; font-weight:bold; color:#011f52; white-space:nowrap;">
                                    {{ $currencySymbol }}{{ number_format((float) $invoice->total, 2) }}
                                </td>
                            </tr>

                        </table>

                    </td>
                </tr> -->

                {{-- Notes --}}
                @if($invoice->notes)
                    <!-- <tr>
                        <td style="padding:0 32px 25px;">
                            <div style="padding:15px; background:#f9fafb; border:1px solid #e5e7eb;">
                                <strong style="font-size:13px;">Invoice Notes</strong>
                                <p style="margin:8px 0 0; font-size:12px; line-height:1.8; color:#4b5563; white-space:pre-line;">
                                    {{ $invoice->notes }}
                                </p>
                            </div>
                        </td>
                    </tr> -->
                @endif

                {{-- Footer --}}
                <tr>
                    <td align="center"
                        style="padding:0 25px 25px; background:#ffffff;">

                        <table role="presentation"
                            width="100%"
                            cellpadding="0"
                            cellspacing="0"
                            border="0"
                            style="width:100%; border-top:1px solid #e5e7eb;">

                            <tr>
                                <td align="center"
                                    style="padding:28px 20px 24px; background:#f8fafc;">

                                    {{-- Company logo --}}
                                    @if($company && $company->logo)
                                        <img
                                            src="https://bookorapublishing.com/assets/images/bookora-dark.png"
                                            alt="{{ $companyName }}"
                                            width="200"
                                            style="display:block; width:200px; max-width:100%; height:auto; margin:0 auto 16px; border:0;"
                                        >
                                    @else
                                        <div style="font-family:Arial,Helvetica,sans-serif; font-size:20px; font-weight:bold; color:#011f52; margin-bottom:14px;">
                                            {{ $companyName }}
                                        </div>
                                    @endif

                                    {{-- Thank you message --}}
                                    <p style="margin:0 0 8px; font-family:Arial,Helvetica,sans-serif; font-size:15px; line-height:1.6; font-weight:bold; color:#011f52; text-align:center;">
                                        Thank you for choosing {{ $companyName }}!
                                    </p>

                                    <p style="margin:0 0 18px; font-family:Arial,Helvetica,sans-serif; font-size:12px; line-height:1.7; color:#64748b; text-align:center;">
                                        We appreciate your business and look forward to working with you again.
                                    </p>

                                    {{-- Company details --}}
                                    @if($company && ($company->address || $company->city || $company->country))
                                        <p style="margin:0 0 12px; font-family:Arial,Helvetica,sans-serif; font-size:11px; line-height:1.8; color:#64748b; text-align:center;">
                                            @if($company->address)
                                                {{ $company->address }}
                                            @endif

                                            @if($company->city)
                                                @if($company->address), @endif
                                                {{ $company->city }}
                                            @endif

                                            @if($company->state)
                                                @if($company->city || $company->address), @endif
                                                {{ $company->state }}
                                            @endif

                                            @if($company->postal_code)
                                                {{ $company->postal_code }}
                                            @endif

                                            @if($company->country)
                                                @if($company->address || $company->city || $company->state), @endif
                                                {{ $company->country }}
                                            @endif
                                        </p>
                                    @endif

                                    {{-- Contact links --}}
                                    @if($company && ($company->email || $company->website || $company->phone))
                                        <p style="margin:0 0 18px; font-family:Arial,Helvetica,sans-serif; font-size:12px; line-height:1.8; text-align:center;">

                                            @if($company->email)
                                                <a href="mailto:{{ $company->email }}"
                                                style="color:#011f52; text-decoration:none;">
                                                    {{ $company->email }}
                                                </a>
                                            @endif

                                            @if($company->email && $company->website)
                                                <span style="color:#cbd5e1;">&nbsp; | &nbsp;</span>
                                            @endif

                                            @if($company->website)
                                                <a href="{{ \Illuminate\Support\Str::startsWith($company->website, ['http://', 'https://']) ? $company->website : 'https://' . $company->website }}"
                                                style="color:#011f52; text-decoration:none;">
                                                    {{ $company->website }}
                                                </a>
                                            @endif

                                            @if(($company->email || $company->website) && $company->phone)
                                                <span style="color:#cbd5e1;">&nbsp; | &nbsp;</span>
                                            @endif

                                            @if($company->phone)
                                                <span style="color:#64748b;">
                                                    {{ $company->phone }}
                                                </span>
                                            @endif

                                        </p>
                                    @endif

                                    {{-- Bottom copyright --}}
                                    <table role="presentation"
                                        width="100%"
                                        cellpadding="0"
                                        cellspacing="0"
                                        border="0">
                                        <tr>
                                            <td align="center"
                                                style="border-top:1px solid #e2e8f0; padding-top:16px;">

                                                <p style="margin:0; font-family:Arial,Helvetica,sans-serif; font-size:10px; line-height:1.7; color:#94a3b8; text-align:center;">
                                                    &copy; {{ date('Y') }} {{ $companyName }}.
                                                    All rights reserved.
                                                </p>

                                                <p style="margin:4px 0 0; font-family:Arial,Helvetica,sans-serif; font-size:10px; color:#94a3b8; text-align:center;">
                                                    Invoice {{ $invoice->invoice_number }}
                                                </p>

                                            </td>
                                        </tr>
                                    </table>

                                </td>
                            </tr>
                        </table>

                    </td>
                </tr>


            </table>

        </td>
    </tr>
</table>

</body>
</html>