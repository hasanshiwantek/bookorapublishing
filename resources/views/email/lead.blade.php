@php
    // Lead notification email. This template is also rendered as the PDF attachment (dompdf),
    // so it uses table layout and inline CSS only. All values are escaped on output.
    $na = 'Not Available';
    $val = function ($value) use ($na) {
        $value = is_scalar($value) ? trim((string) $value) : '';
        return $value !== '' ? $value : $na;
    };

    // Contact information (same source as before: the submitted form fields).
    $leadName    = $val($_REQUEST['firstName'] ?? null);
    $leadEmail   = $val($_REQUEST['emailAddress'] ?? null);
    $leadPhone   = $val($_REQUEST['mobileNumber'] ?? null);
    $leadMessage = $val($lead_message ?? $_REQUEST['description'] ?? null);

    // Visitor & submission information (passed in $data by LeadController).
    $ip      = $val($visitor_ip ?? null);
    $city    = $val($visitor_city ?? null);
    $region  = $val($visitor_region ?? null);
    $country = $val($visitor_country ?? null);
    $pageUrl = $val($visitor_page_url ?? null);
    $domain  = $val($visitor_domain ?? null);
    $sentAt  = $val($submitted_at ?? null);

    $emailIsLink = filter_var($leadEmail, FILTER_VALIDATE_EMAIL) !== false;
    $urlIsLink   = filter_var($pageUrl, FILTER_VALIDATE_URL) !== false && preg_match('#^https?://#i', $pageUrl);

    // Shared inline styles.
    $font      = "font-family: Arial, Helvetica, sans-serif;";
    $labelCell = $font . " width: 34%; padding: 12px 16px; font-size: 14px; font-weight: bold; color: #282863; border-bottom: 1px solid #e3e5ee; border-right: 1px solid #e3e5ee; vertical-align: top; text-align: left;";
    $valueCell = $font . " padding: 12px 16px; font-size: 14px; line-height: 20px; color: #333333; border-bottom: 1px solid #e3e5ee; vertical-align: top; text-align: left; word-wrap: break-word; overflow-wrap: break-word; word-break: break-word;";
    $section   = $font . " padding: 11px 16px; font-size: 12px; font-weight: bold; letter-spacing: 1px; color: #ffffff; background-color: #3b3b8f; text-align: left;";
    $link      = "color: #2b5fd9; text-decoration: underline;";
    $rowBg     = ['#ffffff', '#f5f6fa'];
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>New Lead Received</title>
    <style>
        /* PDF attachment only (email clients ignore @page). */
        @page { margin: 24px 28px; }
        @media print { .email-pad { padding: 0 !important; } }

        /* Optional enhancement for clients that support <style>; layout works without it. */
        @media only screen and (max-width: 620px) {
            .email-container { width: 100% !important; }
            .email-pad { padding: 20px 12px !important; }
            .label-cell { width: 38% !important; padding: 10px !important; }
            .value-cell { padding: 10px !important; }
        }
    </style>
</head>

<body style="margin: 0; padding: 0; background-color: #ffffff;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width: 100%; background-color: #ffffff;">
        <tr>
            <td class="email-pad" align="center" style="padding: 30px 15px;">
                <!--[if mso]><table role="presentation" width="640" cellpadding="0" cellspacing="0" border="0"><tr><td><![endif]-->
                <table role="presentation" class="email-container" width="640" cellpadding="0" cellspacing="0" border="0" style="width: 100%; max-width: 640px; border: 1px solid #e3e5ee; background-color: #ffffff;">

                    <!-- Header -->
                    <tr>
                        <td align="center" style="{{ $font }} background-color: #282863; padding: 28px 24px;">
                            <div style="{{ $font }} font-size: 12px; letter-spacing: 2px; color: #c9cbe8; text-transform: uppercase;">Bookora Publishing</div>
                            <h1 style="{{ $font }} margin: 8px 0 0 0; font-size: 24px; line-height: 30px; font-weight: bold; color: #ffffff;">New Lead Received</h1>
                        </td>
                    </tr>

                    <!-- Intro -->
                    <tr>
                        <td style="{{ $font }} padding: 22px 24px 10px 24px; font-size: 14px; line-height: 21px; color: #555555;">
                            A new enquiry was submitted through the website. Details are below.
                        </td>
                    </tr>

                    <!-- Lead details: one unified table -->
                    <tr>
                        <td style="padding: 10px 24px 24px 24px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width: 100%; border: 1px solid #e3e5ee; border-collapse: collapse; table-layout: fixed;">
                                <tr>
                                    <th class="label-cell" style="{{ $font }} width: 34%; padding: 11px 16px; font-size: 13px; font-weight: bold; color: #282863; background-color: #e9eaf4; border-bottom: 1px solid #d6d8e8; border-right: 1px solid #d6d8e8; text-align: left;">Field</th>
                                    <th class="value-cell" style="{{ $font }} padding: 11px 16px; font-size: 13px; font-weight: bold; color: #282863; background-color: #e9eaf4; border-bottom: 1px solid #d6d8e8; text-align: left;">Details</th>
                                </tr>

                                <tr>
                                    <td colspan="2" style="{{ $section }}">CONTACT INFORMATION</td>
                                </tr>
                                <tr style="background-color: {{ $rowBg[0] }};">
                                    <td class="label-cell" style="{{ $labelCell }}">Name</td>
                                    <td class="value-cell" style="{{ $valueCell }}">{{ $leadName }}</td>
                                </tr>
                                <tr style="background-color: {{ $rowBg[1] }};">
                                    <td class="label-cell" style="{{ $labelCell }}">Email Address</td>
                                    <td class="value-cell" style="{{ $valueCell }}">
                                        @if ($emailIsLink)
                                            <a href="mailto:{{ $leadEmail }}" style="{{ $link }}">{{ $leadEmail }}</a>
                                        @else
                                            {{ $leadEmail }}
                                        @endif
                                    </td>
                                </tr>
                                <tr style="background-color: {{ $rowBg[0] }};">
                                    <td class="label-cell" style="{{ $labelCell }}">Contact Number</td>
                                    <td class="value-cell" style="{{ $valueCell }}">{{ $leadPhone }}</td>
                                </tr>
                                <tr style="background-color: {{ $rowBg[1] }};">
                                    <td class="label-cell" style="{{ $labelCell }}">Message</td>
                                    <td class="value-cell" style="{{ $valueCell }}">{!! nl2br(e($leadMessage)) !!}</td>
                                </tr>

                                <tr>
                                    <td colspan="2" style="{{ $section }}">VISITOR &amp; SUBMISSION DETAILS</td>
                                </tr>
                                <tr style="background-color: {{ $rowBg[0] }};">
                                    <td class="label-cell" style="{{ $labelCell }}">IP Address</td>
                                    <td class="value-cell" style="{{ $valueCell }}">{{ $ip }}</td>
                                </tr>
                                <tr style="background-color: {{ $rowBg[1] }};">
                                    <td class="label-cell" style="{{ $labelCell }}">City</td>
                                    <td class="value-cell" style="{{ $valueCell }}">{{ $city }}</td>
                                </tr>
                                <tr style="background-color: {{ $rowBg[0] }};">
                                    <td class="label-cell" style="{{ $labelCell }}">State/Region</td>
                                    <td class="value-cell" style="{{ $valueCell }}">{{ $region }}</td>
                                </tr>
                                <tr style="background-color: {{ $rowBg[1] }};">
                                    <td class="label-cell" style="{{ $labelCell }}">Country</td>
                                    <td class="value-cell" style="{{ $valueCell }}">{{ $country }}</td>
                                </tr>
                                <tr style="background-color: {{ $rowBg[0] }};">
                                    <td class="label-cell" style="{{ $labelCell }}">Page URL</td>
                                    <td class="value-cell" style="{{ $valueCell }} word-break: break-all;">
                                        @if ($urlIsLink)
                                            <a href="{{ $pageUrl }}" style="{{ $link }}">{{ $pageUrl }}</a>
                                        @else
                                            {{ $pageUrl }}
                                        @endif
                                    </td>
                                </tr>
                                <tr style="background-color: {{ $rowBg[1] }};">
                                    <td class="label-cell" style="{{ $labelCell }}">Domain</td>
                                    <td class="value-cell" style="{{ $valueCell }}">{{ $domain }}</td>
                                </tr>
                                <tr style="background-color: {{ $rowBg[0] }};">
                                    <td class="label-cell" style="{{ $labelCell }} border-bottom: 0;">Submitted At</td>
                                    <td class="value-cell" style="{{ $valueCell }} border-bottom: 0;">{{ $sentAt }}</td>
                                </tr>
                            </table>

                            <p style="{{ $font }} margin: 12px 0 0 0; font-size: 11px; line-height: 16px; color: #888888;">
                                Location is approximate. <a href="https://db-ip.com" style="color: #888888; text-decoration: underline;">IP Geolocation by DB-IP</a>
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" style="{{ $font }} background-color: #f5f6fa; border-top: 1px solid #e3e5ee; padding: 20px 24px; font-size: 12px; line-height: 18px; color: #777777;">
                            <strong style="color: #282863; font-size: 14px;">Bookora Publishing</strong><br>
                            This is an automated notification from the Bookora Publishing website.
                        </td>
                    </tr>

                </table>
                <!--[if mso]></td></tr></table><![endif]-->
            </td>
        </tr>
    </table>
</body>

</html>
