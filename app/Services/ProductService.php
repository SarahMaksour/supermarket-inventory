<?php
namespace App\Services;

use App\Interfaces\ProductRepositoryInterface;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductService
{
    protected ProductRepositoryInterface $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function getAllProducts()
    {
        return $this->productRepository->all();
    }

    public function getProductById(int $id): Product
    {
        return $this->productRepository->find($id);
    }

    public function createProduct(Request $request)
    {
        $validated = $this->validateRequest($request);
        return $this->productRepository->create($validated);
    }

    public function updateProduct(Request $request, int $id)
    {
        $product = $this->productRepository->find($id);
        $validated = $this->validateRequest($request, $product);
        return $this->productRepository->update($product, $validated);
    }

    public function deleteProduct(int $id)
    {
        $product = $this->productRepository->find($id);
        return $this->productRepository->delete($product);
    }

    private function validateRequest(Request $request, Product $product = null)
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'barcode' => 'nullable|string|max:255',
            'cost_price' => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'unit' => 'nullable|string|max:20',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
    }
}
