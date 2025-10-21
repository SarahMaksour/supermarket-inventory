<?php

namespace App\Services;

use Exception;
use App\Models\Sale;
use App\Models\Product;
use App\Models\SaleItem;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Repositories\SaleRepository;

class SaleService
{
    protected $saleRepo;

    public function __construct(SaleRepository $saleRepo)
    {
        $this->saleRepo = $saleRepo;
    }

   public function processSale(array $data)
{
    return DB::transaction(function () use ($data) {

        // إنشاء الفاتورة الأساسية
        $sale = Sale::create([
            'payment_method' => $data['payment_method'] ?? 'cash',
            'total' => collect($data['items'])->sum(fn ($i) => $i['quantity'] * $i['price']),
        ]);

        // حفظ تفاصيل الفاتورة وخصم المخزون
        foreach ($data['items'] as $item) {
            SaleItem::create([
                'sale_id' => $sale->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'subtotal' => $item['quantity'] * $item['price'],
            ]);

            $product = Product::find($item['product_id']);
            $product->decrement('quantity', $item['quantity']); // خصم من المخزون
        }

        // ✅ تعديل هنا فقط: تحميل العناصر مع المنتجات
        $sale->load('items.product');

        return $sale;
    });
}
 public function getAllSales($filters = [])
    {
        $query = Sale::with('user')->orderBy('sale_date','desc');

        if(!empty($filters['reference'])){
            $query->where('reference','like',"%{$filters['reference']}%");
        }

        if(!empty($filters['status'])){
            $query->where('payment_status',$filters['status']);
        }

        if(!empty($filters['customer_name'])){
            $query->whereHas('user', function($q) use ($filters) {
                $q->where('name','like',"%{$filters['customer_name']}%");
            });
        }

        return $query->paginate(15);
    }

}
