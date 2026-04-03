<?php

namespace App\Services;

use Carbon\Carbon;

class DynamicPricingService
{
    public function calculate($product)
    {
        $totalStock = $product->stocks->sum('quantity');
        $price = $product->base_price;

        // Quantity-based pricing
        if ($totalStock < 10) {
            $price *= 1.30;
        } elseif ($totalStock >= 10 && $totalStock <= 50) {
            $price *= 1.10;
        } elseif ($totalStock > 100) {
            $price *= 0.80;
        }

        // Expiry-based discount
        $nearExpiryStock = $product->stocks->filter(function ($stock) {
            return $stock->expires_at &&
                Carbon::parse($stock->expires_at)->diffInDays(now()) <= 7;
        });

        if ($nearExpiryStock->count() > 0) {
            $price *= 0.75;
        }

        return round($price, 2);
    }
}