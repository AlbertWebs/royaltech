<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class Pesapal
{
    private function client(): PendingRequest
    {
        $base = match (config('services.pesapal.environment')) {
            'sandbox' => 'https://cybqa.pesapal.com/pesapalv3/api',
            'live' => 'https://pay.pesapal.com/v3/api',
            default => throw new RuntimeException('Select a Pesapal environment.'),
        };
        $credentials = [
            'consumer_key' => config('services.pesapal.key'),
            'consumer_secret' => config('services.pesapal.secret'),
        ];
        if (in_array(null, $credentials, true) || in_array('', $credentials, true)) {
            throw new RuntimeException('Pesapal credentials are missing.');
        }

        $client = Http::baseUrl($base)->acceptJson()->asJson()->withoutRedirecting()
            ->connectTimeout(5)->timeout(12);
        $response = $this->data($client->post('Auth/RequestToken', $credentials));
        if (empty($response['token'])) {
            throw new RuntimeException('Pesapal authentication failed.');
        }

        return $client->withToken($response['token']);
    }

    private function data(Response $response): array
    {
        $data = $response->json();
        if (!$response->successful() || !is_array($data) || ($data['status'] ?? null) != 200 || !empty($data['error'])) {
            throw new RuntimeException('Pesapal rejected the request.');
        }

        return $data;
    }

    public function registerIpn(): string
    {
        $data = $this->data($this->client()->post('URLSetup/RegisterIPN', [
            'url' => route('pesapal.ipn'),
            'ipn_notification_type' => 'GET',
        ]));

        return $data['ipn_id'] ?? throw new RuntimeException('Missing Pesapal notification ID.');
    }

    public function submit(User $customer, string $reference, float $amount): array
    {
        $ipn = config('services.pesapal.ipn');
        if (blank($ipn) || $amount <= 0) {
            throw new RuntimeException('Missing Pesapal notification ID or invalid amount.');
        }

        $data = $this->data($this->client()->post('Transactions/SubmitOrderRequest', [
            'id' => $reference,
            'amount' => $amount,
            'currency' => 'KES',
            'description' => 'RoyalTech Computers order',
            'callback_url' => route('paymentsuccess'),
            'notification_id' => $ipn,
            'billing_address' => [
                'email_address' => $customer->email,
                'phone_number' => $customer->mobile,
            ],
        ]));

        $url = $data['redirect_url'] ?? '';
        $host = config('services.pesapal.environment') === 'live' ? 'pay.pesapal.com' : 'cybqa.pesapal.com';
        if (($data['merchant_reference'] ?? null) !== $reference || empty($data['order_tracking_id'])
            || !str_starts_with($url, "https://$host/")) {
            throw new RuntimeException('Invalid Pesapal order response.');
        }

        return ['tracking' => $data['order_tracking_id'], 'url' => $url];
    }

    public function status(Payment $payment): string
    {
        $data = $this->data($this->client()->get('Transactions/GetTransactionStatus', [
            'orderTrackingId' => $payment->trackingid,
        ]));
        if (($data['merchant_reference'] ?? null) !== $payment->transactionid
            || ($data['order_tracking_id'] ?? null) !== $payment->trackingid
            || ($data['currency'] ?? null) !== $payment->currency
            || !is_numeric($data['amount'] ?? null)
            || round($data['amount'] * 100) !== round($payment->amount * 100)) {
            throw new RuntimeException('Pesapal transaction details do not match.');
        }

        return match ((string) ($data['status_code'] ?? '')) {
            '1' => 'Confirmed',
            '2' => 'FAILED',
            '3' => 'REVERSED',
            '0' => 'PENDING',
            default => throw new RuntimeException('Unexpected Pesapal status.'),
        };
    }
}
