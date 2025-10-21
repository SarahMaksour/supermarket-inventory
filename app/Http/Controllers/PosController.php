<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SaleService;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;

class PosController extends Controller
{

    protected $saleService;

    public function __construct(SaleService $saleService)
    {
        $this->saleService = $saleService;
    }

  public function store(Request $request)
{
    $validated = $request->validate([
        'items' => 'required|array|min:1',
        'items.*.product_id' => 'required|exists:products,id',
        'items.*.quantity' => 'required|integer|min:1',
        'items.*.price' => 'required|numeric|min:0',
        'payment_method' => 'nullable|in:cash,sham_cash',
    ]);

    $sale = $this->saleService->processSale($validated);

    
    $pdf = Pdf::loadView('pos.invoice', ['sale' => $sale]);

    return response()->json([
        'success' => true,
        'message' => 'تم تسجيل عملية البيع بنجاح ',
        'sale_id' => $sale->id,
        'pdf_url' => route('pos.sales.pdf', $sale->id)
    ]);
}
public function index(Request $request)
    {
        $filters = $request->only(['reference','status','customer_name']);
        $sales = $this->saleService->getAllSales($filters);
        return view('pos.saleList', compact('sales'));
    }
    public function create(){
        return view('pos.pos');
    }
}
