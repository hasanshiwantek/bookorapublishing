<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payment Submitted</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 18px;
            background: #f3f5f9;
            font-family: Arial, Helvetica, sans-serif;
            color: #14213d;
        }

        .success-card {
            width: 100%;
            max-width: 560px;
            padding: 42px 44px 30px;
            background: #fff;
            border: 1px solid #e8edf4;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 18px 55px rgba(15, 35, 70, 0.08);
        }

        .brand {
            margin: 0 auto 32px;
        }

        .company-logo {
            display: block;
            width: auto;
            height: auto;
            max-width: 240px;
            max-height: 64px;
            object-fit: contain;
            margin: 0 auto;
        }

        .brand-name {
            color: #011f52;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.4px;
        }

        .status-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 13px;
            margin-bottom: 20px;
            border-radius: 30px;
            background: #eaf8f0;
            color: #08784e;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #0b9b66;
        }

        .success-icon {
            width: 62px;
            height: 62px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #eaf8f0;
            color: #07845e;
            font-size: 34px;
            font-weight: 600;
        }

        h1 {
            margin: 0 0 12px;
            color: #011f52;
            font-size: 32px;
            line-height: 1.25;
            letter-spacing: -0.8px;
        }

        .subtitle {
            max-width: 390px;
            margin: 0 auto 27px;
            color: #64748b;
            font-size: 15px;
            line-height: 1.7;
        }

        .invoice-box {
            padding: 19px 20px;
            margin-bottom: 22px;
            background: #f8fafc;
            border: 1px solid #e6ebf2;
            border-radius: 12px;
        }

        .invoice-label {
            margin-bottom: 7px;
            color: #718096;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .invoice-number {
            color: #011f52;
            font-size: 21px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .notice {
            margin: 0 auto 25px;
            max-width: 410px;
            color: #64748b;
            font-size: 14px;
            line-height: 1.8;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 49px;
            padding: 0 27px;
            background: #011f52;
            color: #fff;
            border: 1px solid #011f52;
            border-radius: 9px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            box-shadow: 0 5px 12px rgba(1, 31, 82, 0.13);
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .btn:hover {
            background: #073575;
            transform: translateY(-1px);
        }

        .footer {
            margin-top: 32px;
            padding-top: 21px;
            border-top: 1px solid #edf0f5;
            color: #94a3b8;
            font-size: 12px;
            line-height: 1.8;
        }

        .footer strong {
            color: #64748b;
            font-weight: 600;
        }

        @media (max-width: 480px) {
            body {
                padding: 16px 12px;
            }

            .success-card {
                padding: 32px 22px 24px;
                border-radius: 14px;
            }

            .brand {
                margin-bottom: 27px;
            }

            .company-logo {
                max-width: 165px;
                max-height: 55px;
            }

            h1 {
                font-size: 28px;
            }

            .subtitle {
                font-size: 14px;
            }

            .invoice-number {
                font-size: 19px;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <main class="success-card">

        <div class="brand">
            @if (!empty($company?->logo))
                <img
                    src="https://bookorapublishing.com/assets/images/bookora-dark.png"
                    alt="{{ $company->company_name ?? 'Company Logo' }}"
                    class="company-logo"
                >
            @else
                <div class="brand-name">
                    {{ $company->company_name ?? 'Bookora Publishing' }}
                </div>
            @endif
        </div>

        <div class="success-icon" aria-hidden="true">
            &#10003;
        </div>

        <div class="status-label">
            <span class="status-dot"></span>
            Payment submitted
        </div>

        <h1>Thank You!</h1>

        <p class="subtitle">
            We've received your payment submission.
            Your invoice will be updated after Stripe confirms the payment.
        </p>

        <div class="invoice-box">
            <div class="invoice-label">Invoice Number</div>
            <div class="invoice-number">
                #{{ $invoice->invoice_number }}
            </div>
        </div>

        <p class="notice">
            You can view your invoice below. Once payment is confirmed,
            its status will automatically be updated.
        </p>

        <a
            href="{{ route('invoice.show', $invoice->public_token) }}"
            class="btn"
        >
            View Invoice <span aria-hidden="true">&rarr;</span>
        </a>

        <footer class="footer">
            Thank you for choosing
            <strong>{{ $company->company_name ?? 'Bookora Publishing' }}</strong>.<br>
            &copy; {{ date('Y') }}
            {{ $company->company_name ?? 'Bookora Publishing' }}.
            All rights reserved.
        </footer>

    </main>
</body>
</html>