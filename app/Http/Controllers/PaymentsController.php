<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\Pesapal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentsController extends Controller
{
    public function paymentsuccess(Request $request, Pesapal $gateway)
    {
        $payment = $this->verify($request, $gateway);
        $attempt = $request->session()->get('pesapal_checkout');
        if ($payment->status === 'Confirmed' && $request->user()
            && $payment->transactionid === ($attempt['reference'] ?? null)
            && $attempt['cart'] === Payment::cartKey()) {
            \Cart::clear();
            $request->session()->forget('pesapal_checkout');
        }

        return view('shop.checkout-payment', ['payment' => $payment, 'url' => null]);
    }

    public function paymentconfirmation(Request $request, Pesapal $gateway)
    {
        try {
            $payment = $this->verify($request, $gateway);
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $error) {
            if ($error->getStatusCode() !== 503) {
                throw $error;
            }

            return response()->json([
                'orderNotificationType' => 'IPNCHANGE',
                'orderTrackingId' => $request->query('OrderTrackingId'),
                'orderMerchantReference' => $request->query('OrderMerchantReference'),
                'status' => 500,
            ], 503);
        }

        return response()->json([
            'orderNotificationType' => 'IPNCHANGE',
            'orderTrackingId' => $payment->trackingid,
            'orderMerchantReference' => $payment->transactionid,
            'status' => 200,
        ]);
    }

    private function verify(Request $request, Pesapal $gateway): Payment
    {
        $reference = $request->query('OrderMerchantReference');
        $tracking = $request->query('OrderTrackingId');
        abort_unless(is_string($reference) && $reference !== '' && is_string($tracking) && $tracking !== '', 400);

        $payment = Payment::where('transactionid', $reference)->where('trackingid', $tracking)->firstOrFail();
        try {
            $status = $gateway->status($payment);
        } catch (\Throwable $error) {
            report($error);
            abort(503, 'Unable to verify this payment. Please check its status before paying again.');
        }

        return DB::transaction(function () use ($payment, $status) {
            $current = Payment::lockForUpdate()->findOrFail($payment->id);
            if ($current->status === 'REVERSED'
                || ($current->status === 'Confirmed' && $status !== 'REVERSED')) {
                return $current;
            }
            $current->status = $status;
            $current->save();

            return $current;
        });
    }
}
