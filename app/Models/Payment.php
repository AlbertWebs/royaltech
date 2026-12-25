<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    public static function cartKey(): string
    {
        $items = \Cart::getContent()->sortKeys()->map(fn ($item) => [
            $item->id, $item->quantity, $item->price,
        ])->all();

        return json_encode([auth()->id(), config('services.pesapal.environment'), $items, cart_totals()['total']], JSON_THROW_ON_ERROR);
    }
}
