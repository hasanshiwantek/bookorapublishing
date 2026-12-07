
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Confirmation</title>
</head>
<body style="margin:0; padding:0; background:#f3f4f6; font-family:Arial,Helvetica,sans-serif; color:#1f2937;">

@php
    $companyName = $company->company_name ?? 'Bookora Publishing';

    $currencySymbol = match (strtolower($invoice->currency ?? 'usd')) {
        'usd' => '$',
        'eur' => '€',
        'gbp' => '£',
        'pkr' => '₨',
        default => strtoupper($invoice->currency ?? 'USD') . ' ',
    };

    $paidDate = $invoice->paid_at
        ? \Carbon\Carbon::parse($invoice->paid_at)->format('M d, Y')
        : now()->format('M d, Y');
@endphp

<table role="presentation" width="100%" cellpadding="0" cellspacing="0"
       border="0" style="background:#f3f4f6;">
    <tr>
        <td align="center" style="padding:30px 12px;">

            <table role="presentation" width="620" cellpadding="0" cellspacing="0"
                   border="0"
                   style="width:100%; max-width:620px; background:#ffffff; border:1px solid #e5e7eb;">

                {{-- Centered company header --}}
                <tr>
                    <td align="center"
                        style="background:#011f52; padding:30px 24px;">

                        @if($company && $company->logo)
                            <img
                                src="{{ asset($company->logo) }}"
                                alt="{{ $companyName }}"
                                width="240"
                                style="display:block; width:240px; max-width:100%; height:auto; margin:0 auto; border:0;"
                            >
                        @else
                            <div style="font-size:25px; font-weight:bold; color:#ffffff;">
                                {{ $companyName }}
                            </div>
                        @endif

                    </td>
                </tr>

                {{-- Payment success --}}
                <tr>
                    <td align="center" style="padding:35px 30px 15px;">

                        <div style="display:inline-block; padding:9px 16px; background:#ecfdf5; border:1px solid #a7f3d0; border-radius:25px; color:#047857; font-size:12px; font-weight:bold;">
                            PAYMENT SUCCESSFUL
                        </div>

                        <h1 style="margin:20px 0 12px; font-size:25px; color:#011f52;">
                            Payment Received!
                        </h1>

                        <p style="margin:0; font-size:14px; line-height:1.8; color:#4b5563;">
                            Hello {{ $invoice->customer->name ?? 'Customer' }},
                            thank you for your payment. Your payment has been
                            confirmed successfully.
                        </p>

                    </td>
                </tr>

                {{-- Payment details --}}
                <tr>
                    <td style="padding:20px 30px;">

                        <table role="presentation" width="100%" cellpadding="0"
                               cellspacing="0" border="0"
                               style="border:1px solid #e5e7eb;">

                            <tr>
                                <td style="padding:14px; background:#f9fafb; font-size:13px; color:#64748b;">
                                    Invoice Number
                                </td>
                                <td align="right"
                                    style="padding:14px; background:#f9fafb; font-size:14px; font-weight:bold;">
                                    {{ $invoice->invoice_number }}
                                </td>
                            </tr>

                            <tr>
                                <td style="padding:14px; border-top:1px solid #e5e7eb; font-size:13px; color:#64748b;">
                                    Payment Date
                                </td>
                                <td align="right"
                                    style="padding:14px; border-top:1px solid #e5e7eb; font-size:13px;">
                                    {{ $paidDate }}
                                </td>
                            </tr>

                            <tr>
                                <td style="padding:17px 14px; border-top:1px solid #e5e7eb; font-size:15px; font-weight:bold;">
                                    Amount Paid
                                </td>
                                <td align="right"
                                    style="padding:17px 14px; border-top:1px solid #e5e7eb; font-size:21px; font-weight:bold; color:#047857; white-space:nowrap;">
                                    {{ $currencySymbol }}{{ number_format((float) $invoice->total, 2) }}
                                </td>
                            </tr>

                            <tr>
                                <td style="padding:14px; border-top:1px solid #e5e7eb; font-size:13px; color:#64748b;">
                                    Status
                                </td>
                                <td align="right"
                                    style="padding:14px; border-top:1px solid #e5e7eb; color:#047857; font-weight:bold;">
                                    PAID
                                </td>
                            </tr>

                        </table>

                    </td>
                </tr>

                {{-- Attachment notice --}}
                <tr>
                    <td style="padding:0 30px 25px;">

                        <table role="presentation" width="100%" cellpadding="0"
                               cellspacing="0" border="0"
                               style="background:#f8fafc; border:1px solid #e2e8f0;">

                            <tr>
                                <td style="padding:18px; font-size:13px; line-height:1.8; color:#475569;">
                                    <strong style="color:#011f52;">
                                        Your paid invoice is attached
                                    </strong>
                                    <br>
                                    Keep the attached PDF for your records.
                                    It contains your invoice details and payment status.
                                </td>
                            </tr>

                        </table>

                    </td>
                </tr>

                {{-- View invoice --}}
                <tr>
                    <td align="center" style="padding:0 30px 30px;">

                        <table role="presentation" cellpadding="0" cellspacing="0"
                               border="0">
                            <tr>
                                <td align="center" bgcolor="#011f52"
                                    style="border-radius:5px;">
                                    <a href="{{ route('invoice.show', $invoice->public_token) }}"
                                       style="display:inline-block; padding:14px 26px; color:#ffffff; font-size:14px; font-weight:bold; text-decoration:none;">
                                        View Paid Invoice
                                    </a>
                                </td>
                            </tr>
                        </table>

                    </td>
                </tr>

                {{-- Centered footer --}}
                <tr>
                    <td align="center"
                        style="padding:25px; background:#f8fafc; border-top:1px solid #e5e7eb;">

                        <p style="margin:0 0 8px; font-size:14px; font-weight:bold; color:#011f52;">
                            Thank you for choosing {{ $companyName }}!
                        </p>

                        <p style="margin:0; font-size:12px; line-height:1.8; color:#64748b;">
                            We appreciate your business.
                        </p>

                        @if($company && ($company->address || $company->city || $company->country))
                            <p style="margin:12px 0 0; font-size:11px; line-height:1.8; color:#64748b;">
                                {{ $company->address }}
                                @if($company->city)
                                    {{ $company->address ? ', ' : '' }}{{ $company->city }}
                                @endif
                                @if($company->state)
                                    {{ ', ' . $company->state }}
                                @endif
                                @if($company->postal_code)
                                    {{ ' ' . $company->postal_code }}
                                @endif
                                @if($company->country)
                                    {{ ', ' . $company->country }}
                                @endif
                            </p>
                        @endif

                        <p style="margin:15px 0 0; font-size:10px; color:#94a3b8;">
                            &copy; {{ date('Y') }} {{ $companyName }}. All rights reserved.
                        </p>

                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>

</body>
</html>
