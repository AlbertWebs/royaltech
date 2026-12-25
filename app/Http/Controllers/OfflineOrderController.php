<?php

namespace App\Http\Controllers;

use App\Mail\OfflineOrder;
use App\Models\orders;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

class OfflineOrderController extends Controller
{
    public function store(Request $request)
    {
        $reference = $request->validate(['reference' => 'required|uuid'])['reference'];
        $receipt = $request->session()->get('offline_order');
        if ($receipt && $receipt['reference'] === $reference && $receipt['user'] === $request->user()->id) {
            return redirect()->route('offline.receipt', $reference);
        }

        $attempt = $request->session()->get('pesapal_checkout');
        if (!$attempt || $attempt['reference'] !== $reference || isset($attempt['url'])
            || $attempt['cart'] !== Payment::cartKey() || \Cart::getContent()->isEmpty()
            || Payment::where('transactionid', $reference)->exists()) {
            return redirect()->route('checkout');
        }

        $totals = cart_totals();
        $items = [];
        foreach (\Cart::getContent() as $item) {
            $items[] = ['name' => $item->name, 'quantity' => $item->quantity, 'price' => $item->price];
        }
        $customer = $request->user()->only(['name', 'mobile', 'email', 'company', 'address', 'country', 'notes']);
        $order = DB::transaction(fn () => orders::createOrder($totals['total']));
        $receipt = compact('reference', 'totals', 'items', 'customer') + [
            'id' => $order->id, 'user' => $request->user()->id, 'sent' => false,
        ];

        $request->session()->forget(['pesapal_checkout', 'amount', 'description']);
        \Cart::clear();

        return $this->notifyStore($request, $receipt);
    }

    public function show(Request $request, string $reference)
    {
        $receipt = $this->receipt($request, $reference);

        return view('shop.offline-receipt', compact('receipt'));
    }

    public function retry(Request $request, string $reference)
    {
        $receipt = $this->receipt($request, $reference);
        if ($receipt['sent']) {
            return redirect()->route('offline.receipt', $reference);
        }

        return $this->notifyStore($request, $receipt);
    }

    private function receipt(Request $request, string $reference): array
    {
        $receipt = $request->session()->get('offline_order');
        abort_unless($receipt && $receipt['reference'] === $reference && $receipt['user'] === $request->user()->id, 404);

        return $receipt;
    }

    private function notifyStore(Request $request, array $receipt)
    {
        try {
            if (in_array(config('mail.mailers.'.config('mail.default').'.transport'), ['array', 'log'], true)) {
                throw new \RuntimeException('Set a delivery mailer for offline orders.');
            }
            // Older configuration caches do not contain mail.orders_to.
            $recipient = trim((string) config('mail.orders_to'));
            if ($recipient === '' && Schema::hasTable('_site_settings')) {
                $recipient = trim((string) (DB::table('_site_settings')->first()?->email_one ?? ''));
            }
            Mail::to($recipient ?: 'info@royaltech.co.ke')->send(new OfflineOrder($receipt));
            $receipt['sent'] = true;
        } catch (\Throwable $error) {
            logger()->error('Offline order email failed', [
                'order_id' => $receipt['id'],
                'mailer' => config('mail.default'),
                'exception' => $error,
            ]);
        }

        $request->session()->put('offline_order', $receipt);

        return redirect()->route('offline.receipt', $receipt['reference']);
    }
}
