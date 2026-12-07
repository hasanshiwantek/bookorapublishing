<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;
use App\Mail\PaymentConfirmationMail;
use Illuminate\Support\Facades\Mail;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $signature = $request->header('Stripe-Signature');

        $webhookSecret = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent(
                $payload,
                $signature,
                $webhookSecret
            );
        } catch (\UnexpectedValueException $e) {
            return response()->json([
                'error' => 'Invalid payload',
            ], 400);
        } catch (SignatureVerificationException $e) {
            return response()->json([
                'error' => 'Invalid signature',
            ], 400);
        }

        /*
        |--------------------------------------------------------------------------
        | Checkout Session Completed
        |--------------------------------------------------------------------------
        */

        if ($event->type === 'checkout.session.completed') {

            $session = $event->data->object;

            /*
            |--------------------------------------------------------------------------
            | Make sure payment was actually successful
            |--------------------------------------------------------------------------
            */

            if (($session->payment_status ?? null) !== 'paid') {
                return response()->json([
                    'message' => 'Payment has not been completed.',
                ], 200);
            }

            /*
            |--------------------------------------------------------------------------
            | Get Invoice
            |--------------------------------------------------------------------------
            */

            $invoiceId = $session->metadata->invoice_id ?? null;

            if (!$invoiceId) {
                return response()->json([
                    'message' => 'Invoice ID missing from Stripe session.',
                ], 200);
            }

            $invoice = Invoice::with('customer')
                ->find($invoiceId);

            if (!$invoice) {
                return response()->json([
                    'message' => 'Invoice not found.',
                ], 200);
            }

            /*
            |--------------------------------------------------------------------------
            | Prevent Duplicate Payment Records
            |--------------------------------------------------------------------------
            */

            $existingPayment = Payment::where(
                'stripe_checkout_session_id',
                $session->id
            )->first();

            if ($existingPayment) {

                // Make sure invoice is still marked paid.
                if ($invoice->status !== 'paid') {
                    $invoice->update([
                        'status' => 'paid',
                        'paid_at' => $existingPayment->paid_at ?? now(),
                    ]);
                }

                // Send the receipt if it hasn't been sent yet.
                $this->sendPaymentReceiptIfNeeded($invoice);

                return response()->json([
                    'message' => 'Payment already processed.',
                ], 200);
            }

            /*
            |--------------------------------------------------------------------------
            | Payment Amount
            |--------------------------------------------------------------------------
            */

            $amount = isset($session->amount_total)
                ? $session->amount_total / 100
                : (float) $invoice->total;

            /*
            |--------------------------------------------------------------------------
            | Create Payment Record
            |--------------------------------------------------------------------------
            */

            Payment::create([
                'invoice_id' => $invoice->id,

                'customer_id' => $invoice->customer_id,

                'stripe_payment_intent_id' =>
                    $session->payment_intent ?? null,

                'stripe_checkout_session_id' =>
                    $session->id,

                'amount' => $amount,

                'currency' =>
                    strtolower(
                        $session->currency ?? $invoice->currency
                    ),

                'status' => 'paid',

                'paid_at' => now(),
            ]);

            /*
            |--------------------------------------------------------------------------
            | Update Invoice
            |--------------------------------------------------------------------------
            */

            $invoice->update([
                'status' => 'paid',

                'stripe_checkout_session_id' =>
                    $session->id,

                'stripe_payment_intent_id' =>
                    $session->payment_intent ?? null,

                'paid_at' => now(),
            ]);

            $invoice->refresh();

            $this->sendPaymentReceiptIfNeeded($invoice);
        }

        return response()->json([
            'received' => true,
        ], 200);
    }

    private function sendPaymentReceiptIfNeeded(\App\Models\Invoice $invoice): void
    {
        $invoice->refresh();

        // Only send receipts for confirmed payments.
        if (
            $invoice->status !== 'paid' ||
            $invoice->payment_receipt_sent_at !== null
        ) {
            return;
        }

        $invoice->load(['customer', 'items']);

        if (!$invoice->customer || !$invoice->customer->email) {
            \Illuminate\Support\Facades\Log::warning(
                'Payment receipt could not be sent: customer email missing.',
                ['invoice_id' => $invoice->id]
            );

            return;
        }

        Mail::to($invoice->customer->email)
            ->send(new PaymentConfirmationMail($invoice));

        // Mark the receipt as sent only after Mail::send succeeds.
        $invoice->forceFill([
            'payment_receipt_sent_at' => now(),
        ])->save();
    }
}