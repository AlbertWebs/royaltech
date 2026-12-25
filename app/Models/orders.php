<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class orders extends Model
{
    use HasFactory;

    protected $fillable = ['total', 'status'];

    public function orderFields()
    {
        return $this->belongsToMany(Product::class)->withPivot('qty', 'total');
    }

    public static function createOrder(float $total): self
    {
        $order = Auth::user()->orders()->create(['total' => $total, 'status' => 'pending']);
        foreach (\Cart::getContent() as $item) {
            $order->orderFields()->attach($item->id, [
                'qty' => $item->quantity, 'tax' => 0, 'total' => $item->price * $item->quantity,
            ]);
        }

        $notification = new Notifications;
        $notification->type = 'Order';
        $notification->content = 'You have a new Order';
        $notification->save();

        return $order;
    }
}
