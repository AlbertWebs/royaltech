<?php

if (!function_exists('activity')) {
    /**
     * Get the activity logger instance.
     *
     * @return \App\Helpers\ActivityLogger
     */
    function activity()
    {
        return app(\App\Helpers\ActivityLogger::class);
    }
}

// Older services used the display title, including spaces, as the URL key.
function service_slug(string $value): string
{
    return str_contains($value, ' ') ? \Illuminate\Support\Str::slug($value) : $value;
}

function cart_totals(): array
{
    $count = \Cart::getTotalQuantity();
    $subtotal = \Cart::getTotal();
    $rate = 700;
    $shipping = $rate * $count;

    return compact('count', 'subtotal', 'rate', 'shipping') + ['total' => $subtotal + $shipping];
}
