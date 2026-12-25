<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $orders = $user->orders()->latest('id')->limit(4)->get();
        $orderCount = $user->orders()->count();
        $items = $this->itemsFor($orders->modelKeys());

        return view('dashboard.index', compact('orders', 'items', 'orderCount'));
    }

    public function history(Request $request)
    {
        $orders = $request->user()->orders()->latest('id')->paginate(10);
        $items = $this->itemsFor($orders->getCollection()->modelKeys());

        return view('dashboard.history', compact('orders', 'items'));
    }

    public function history_expand(Request $request, int $order)
    {
        $order = $request->user()->orders()->findOrFail($order);
        $items = $this->itemsFor([$order->id])->get($order->id, collect());

        $payment = DB::table('payments')->where('user_id', $request->user()->id)
            ->where('order_id', $order->id)->latest('id')->first();

        return view('dashboard.history_expand', compact('order', 'items', 'payment'));
    }

    private function itemsFor(array $orderIds)
    {
        return DB::table('orders_product as line')
            ->leftJoin('products as product', 'product.id', '=', 'line.product_id')
            ->whereIn('line.orders_id', $orderIds)
            ->orderBy('line.product_id')
            ->get(['line.orders_id', 'line.qty', 'line.total', 'product.id as product_id', 'product.name', 'product.image_one', 'product.slung'])
            ->groupBy('orders_id');
    }

    public function transaction(Request $request)
    {
        $payments = DB::table('payments')->where('user_id', $request->user()->id)
            ->latest('id')->paginate(10);

        return view('dashboard.transactions', compact('payments'));
    }

    public function profile()
    {
        return view('dashboard.profile');
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $changingEmail = $request->input('email') !== $user->email;
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:254', Rule::unique('users')->ignore($user)],
            'mobile' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9][0-9 ()-]{6,29}$/'],
            'company' => ['nullable', 'string', 'max:150'],
            'address' => ['nullable', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:100'],
            'current_password' => [Rule::excludeIf(!$changingEmail), 'required', 'current_password'],
        ]);
        unset($data['current_password']);
        if ($changingEmail && isset($user->email_verified_at)) {
            $user->email_verified_at = null;
        }
        $user->fill($data)->save();

        return redirect()->route('dashboard')->with('profile_saved', true);
    }
}
