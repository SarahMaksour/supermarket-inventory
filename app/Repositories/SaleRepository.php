<?php

namespace App\Repositories;

use App\Models\Sale;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class SaleRepository
{
    public function createSale(array $data)
    {
        return Sale::create($data);
    }

    public function attachSaleItems(Sale $sale, array $items)
    {
        foreach ($items as $item) {
            $sale->items()->create([
                'product_id' => $item['product_id'],
                'quantity'   => $item['quantity'],
                'price'      => $item['price'],
            ]);

            // تحديث المخزون
            Product::where('id', $item['product_id'])
                ->decrement('quantity', $item['quantity']);
        }
    }

    public function withRelations()
    {
        return Sale::with(['user', 'items.product']);
    }
}
