<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Daftar produk roti & kue dengan filter & pagination.
     */
    public function index(Request $request): JsonResponse
    {
        $products = Product::with('category')
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%'.$request->string('search').'%'))
            ->when($request->filled('category_id'), fn ($q) => $q->where('category_id', $request->integer('category_id')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->boolean('low_stock'), fn ($q) => $q->where('stock', '<=', 10))
            ->latest()
            ->paginate($request->integer('per_page', 10));

        return response()->json([
            'success' => true,
            'message' => 'Daftar produk berhasil diambil.',
            'data' => ProductResource::collection($products),
            'meta' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ],
        ]);
    }

    /**
     * Detail satu produk.
     */
    public function show(Product $product): JsonResponse
    {
        $product->load('category');

        return response()->json([
            'success' => true,
            'message' => 'Detail produk berhasil diambil.',
            'data' => new ProductResource($product),
        ]);
    }

    /**
     * Tambah produk baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $this->validateProduct($request);

        $product = Product::create($validated);
        $product->load('category');

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan.',
            'data' => new ProductResource($product),
        ], 201);
    }

    /**
     * Perbarui data produk.
     */
    public function update(Request $request, Product $product): JsonResponse
    {
        $validated = $this->validateProduct($request, isUpdate: true);

        $product->update($validated);
        $product->load('category');

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil diperbarui.',
            'data' => new ProductResource($product),
        ]);
    }

    /**
     * Hapus produk (Soft Delete).
     */
    public function destroy(Product $product): JsonResponse
    {
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus (Soft Delete).',
            'data' => null,
        ]);
    }

    /**
     * Validasi payload produk API.
     *
     * @return array<string, mixed>
     */
    private function validateProduct(Request $request, bool $isUpdate = false): array
    {
        $required = $isUpdate ? 'sometimes' : 'required';

        return $request->validate([
            'name' => [$required, 'string', 'max:255'],
            'category_id' => [$required, 'exists:categories,id'],
            'price' => [$required, 'numeric', 'min:0'],
            'stock' => [$required, 'integer', 'min:0'],
            'status' => [$required, 'in:active,inactive'],
            'production_date' => ['nullable', 'date'],
            'expiration_date' => ['nullable', 'date', 'after_or_equal:production_date'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak ditemukan.',
            'price.required' => 'Harga wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'stock.required' => 'Stok wajib diisi.',
            'stock.integer' => 'Stok harus berupa bilangan bulat.',
            'status.in' => 'Status harus active atau inactive.',
            'expiration_date.after_or_equal' => 'Tanggal kedaluwarsa tidak boleh sebelum tanggal produksi.',
        ]);
    }
}
