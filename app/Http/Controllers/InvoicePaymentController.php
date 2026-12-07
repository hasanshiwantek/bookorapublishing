<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Stripe\Checkout\Session;
use Stripe\Stripe;
use App\Models\CompanySetting;

class InvoicePaymentController extends Controller
{
    /**
     * Redirect customer to Stripe Checkout.
     */
    public function checkout($token)
    {
        $invoice = Invoice::with([
            'customer',
            'items',
        ])
            ->where('public_token', $token)
            ->firstOrFail();

        // Already paid
        if ($invoice->status === 'paid') {
            return redirect()
                ->route('invoice.show', $invoice->public_token)
                ->with('message', 'This invoice has already been paid.');
        }

        // Cancelled
        if ($invoice->status === 'cancelled') {
            return redirect()
                ->route('invoice.show', $invoice->public_token)
                ->with('error', 'This invoice has been cancelled.');
        }

        // Zero invoice
        if ((float) $invoice->total <= 0) {
            return redirect()
                ->route('invoice.show', $invoice->public_token)
                ->with('error', 'This invoice cannot be paid because the total amount is zero.');
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        $currency = strtolower($invoice->currency);

        /*
        |--------------------------------------------------------------------------
        | Build Stripe Line Items
        |--------------------------------------------------------------------------
        */

        $lineItems = [];

        foreach ($invoice->items as $item) {

            $unitAmount = (int) round(
                (float) $item->unit_price * 100
            );

            $quantity = (int) $item->quantity;

            if ($unitAmount <= 0 || $quantity <= 0) {
                continue;
            }

            $lineItems[] = [
                'price_data' => [
                    'currency' => $currency,

                    'product_data' => [
                        'name' => $item->description,
                    ],

                    'unit_amount' => $unitAmount,
                ],

                'quantity' => $quantity,
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Add Tax as a Stripe Line Item
        |--------------------------------------------------------------------------
        |
        | Your current tax is a fixed amount rather than a percentage.
        | Therefore we add it as a separate line item.
        |
        */

        if ((float) $invoice->tax > 0) {

            $taxAmount = (int) round(
                (float) $invoice->tax * 100
            );

            $lineItems[] = [
                'price_data' => [
                    'currency' => $currency,

                    'product_data' => [
                        'name' => 'Tax',
                    ],

                    'unit_amount' => $taxAmount,
                ],

                'quantity' => 1,
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Create Stripe Checkout Session
        |--------------------------------------------------------------------------
        */

        $sessionData = [
            'mode' => 'payment',

            'customer_email' => $invoice->customer->email,

            'line_items' => $lineItems,

            'metadata' => [
                'invoice_id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'public_token' => $invoice->public_token,
            ],

            'success_url' => route(
                'invoice.payment.success',
                $invoice->public_token
            ) . '?session_id={CHECKOUT_SESSION_ID}',

            'cancel_url' => route(
                'invoice.payment.cancel',
                $invoice->public_token
            ),
        ];

        /*
        |--------------------------------------------------------------------------
        | Apply Discount
        |--------------------------------------------------------------------------
        |
        | Stripe doesn't accept a negative line item.
        | We therefore create a one-time Stripe coupon for the invoice discount.
        |
        */

        if ((float) $invoice->discount > 0) {

            $discountAmount = (int) round(
                (float) $invoice->discount * 100
            );

            $coupon = \Stripe\Coupon::create([
                'amount_off' => $discountAmount,
                'currency' => $currency,
                'duration' => 'once',
                'name' => 'Invoice ' . $invoice->invoice_number . ' Discount',
            ]);

            $sessionData['discounts'] = [
                [
                    'coupon' => $coupon->id,
                ],
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Create Checkout Session
        |--------------------------------------------------------------------------
        */

        $session = Session::create($sessionData);

        /*
        |--------------------------------------------------------------------------
        | Save Checkout Session
        |--------------------------------------------------------------------------
        */

        $invoice->update([
            'stripe_checkout_session_id' => $session->id,
            'status' => 'pending',
        ]);

        return redirect($session->url);
    }


    /**
     * Payment success page.
     */
    public function success(Request $request, $token)
    {
        $invoice = Invoice::where(
            'public_token',
            $token
        )->firstOrFail();

        $company = CompanySetting::first();

        return view('invoice.payment-success', [
            'invoice' => $invoice,
            'company' => $company,
        ]);
    }


    /**
     * Payment cancelled.
     */
    public function cancel($token)
    {
        $invoice = Invoice::where(
            'public_token',
            $token
        )->firstOrFail();

        return redirect()
            ->route('invoice.show', $invoice->public_token)
            ->with(
                'error',
                'Payment was cancelled. You can try again whenever you are ready.'
            );
    }
}