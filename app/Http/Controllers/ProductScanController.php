<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProductScanController extends Controller
{
   public function getByBarcode(Request $request)
    {
        $request->validate([
            'barcode' => 'required|string'
        ]);

        $product = Product::where('barcode', $request->barcode)->first();

        if (!$product) {
            return response()->json(['success' => false]);
        }

        return response()->json([
            'success' => true,
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'code' => $product->barcode,
                'price' => $product->sell_price,
                'image_url' => $product->image 
                    ? asset('storage/' . $product->image) 
                    : asset('assets/img/no-image.png'),
            ],
        ]);
    }
}
