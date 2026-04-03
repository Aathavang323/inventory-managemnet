<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use Carbon\Carbon;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function report($id)
    {
        $warehouse = Warehouse::with('stocks.product')->find($id);

        if (!$warehouse) {
            return response()->json([
                'message' => 'Warehouse not found',
                'available_warehouses_id' => Warehouse::pluck('id')
            ], 404);
        }

        $stocks = $warehouse->stocks;

        $totalProducts = $stocks->pluck('product_id')->unique()->count();
        $totalQuantity = $stocks->sum('quantity');

        $nearExpiry = 0;
        $expired = 0;

        $productData = [];

        foreach ($stocks as $stock) {
            $isNearExpiry = false;

            if ($stock->expires_at) {
                $expiryDate = Carbon::parse($stock->expires_at);

                if ($expiryDate->isPast()) {
                    $expired += $stock->quantity;
                } elseif ($expiryDate->diffInDays(now()) <= 7) {
                    $nearExpiry += $stock->quantity;
                    $isNearExpiry = true;
                }
            }

            $productData[] = [
                'name' => $stock->product->name,
                'quantity' => $stock->quantity,
                'near_expiry' => $isNearExpiry
            ];
        }

        $goodStock = $totalQuantity - ($nearExpiry + $expired);

        $efficiency = $totalQuantity > 0
            ? round(($goodStock / $totalQuantity) * 100) . '%'
            : '0%';

        return response()->json([
            'warehouse' => $warehouse->name,
            'total_products' => $totalProducts,
            'total_quantity' => $totalQuantity,
            'near_expiry_count' => $nearExpiry,
            'expired_count' => $expired,
            'efficiency' => $efficiency,
            'products' => $productData
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Warehouse $warehouse)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Warehouse $warehouse)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Warehouse $warehouse)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Warehouse $warehouse)
    {
        //
    }
}