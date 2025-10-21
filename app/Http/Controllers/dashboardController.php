<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\User;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class dashboardController extends Controller
{
    public function index(){
        $totalPurchaseDue = Purchase::sum('total'); 
        $totalSaleAmount = Sale::where('payment_status', 'completed')->sum('total'); // مبيعات مكتملة
        $suppliersCount = Supplier::count();
        $purchaseCount = Purchase::count();
        $salesCount = Sale::count();
        $recentProducts = Product::latest()->take(5)->get();

        return view('dashboard.dashboard', compact(
            'totalPurchaseDue',
            'totalSaleAmount',
            'suppliersCount',
            'purchaseCount',
            'salesCount',
            'recentProducts'
                )
            );
    }
}
