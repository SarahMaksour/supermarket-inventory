<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PosController;
use App\Http\Controllers\dashboardController;
use App\Http\Controllers\ProductScanController;
use App\Http\Controllers\Product\productController;

Route::get('/', function () {
    return view('pos.pos');
});

Route::get('/dashboard',[dashboardController::class,'index'])->name('dashboard');
/*Route::get('/product',[productController::class,'index'])->name('product.list');
Route::get('/createProduct',[productController::class,'create'])->name('product.create');
Route::post('/storeProduct',[productController::class,'store'])->name('product.store');
Route::get('/viewProduct/{product}',[productController::class,'view'])->name('product.view');
Route::get('/editProduct/{product}',[productController::class,'edit']);
Route::get('/dd', function () {
    return view('products.list');
})->name('dd');*/
Route::resource('product', \App\Http\Controllers\ProductController::class);
Route::resource('category', \App\Http\Controllers\CategoryController::class);
Route::get('/pos', [PosController::class, 'create'])->name('pos.create'); // صفحة الـ POS
Route::post('/pos/add-product-by-barcode', [ProductScanController::class, 'getByBarcode'])->name('pos.barcode.scan'); // مسح الباركود
Route::post('/pos/sales', [PosController::class, 'store'])->name('pos.store'); // عملية البيع
Route::get('/pos/sales/{sale}/pdf', function(\App\Models\Sale $sale){
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pos.invoice', ['sale' => $sale]);
    return $pdf->stream("invoice-{$sale->id}.pdf");
})->name('pos.sales.pdf');
Route::get('/sales', [PosController::class, 'index'])->name('sales.index');
