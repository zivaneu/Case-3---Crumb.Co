<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard utama dengan statistik yang dicache.
     */
    public function index(): View
    {
        // Cache statistik dashboard selama 10 menit (600 detik)
        // Invalidasi terjadi otomatis saat event model produk/kategori dipicu
        $stats = Cache::remember('dashboard_stats_v2', 600, function () {
            $totalProducts = Product::count();
            $totalStock = (int) Product::sum('stock');
            $lowStockProducts = Product::where('stock', '<=', 10)
                ->orderBy('stock')
                ->get(['id', 'name', 'price', 'stock', 'status'])
                ->map(fn (Product $p) => [
                    'id' => $p->id,
                    'name' => $p->name,
                    'price' => (float) $p->price,
                    'stock' => (int) $p->stock,
                    'status' => $p->status,
                ])
                ->all();
            $availableProducts = Product::where('status', 'active')->where('stock', '>', 0)->count();
            $inactiveProducts = Product::where('status', 'inactive')->count();

            $categoriesSummary = Category::withCount('products')
                ->with(['products' => function ($q) {
                    $q->select('id', 'category_id', 'stock');
                }])
                ->get()
                ->map(function ($cat) {
                    return [
                        'id' => $cat->id,
                        'name' => $cat->name,
                        'slug' => $cat->slug,
                        'products_count' => (int) $cat->products_count,
                        'total_stock' => (int) $cat->products->sum('stock'),
                    ];
                })
                ->all();

            return [
                'total_products' => $totalProducts,
                'total_stock' => $totalStock,
                'low_stock_count' => count($lowStockProducts),
                'available_products' => $availableProducts,
                'inactive_products' => $inactiveProducts,
                'low_stock_items' => $lowStockProducts,
                'categories_summary' => $categoriesSummary,
                'cached_at' => now()->format('d M Y, H:i:s'),
            ];
        });

        // 5 produk terbaru untuk aktivitas terkini
        $recentProducts = Product::with('category')->latest()->take(5)->get();

        return view('dashboard.index', compact('stats', 'recentProducts'));
    }

    /**
     * Invalidate cache dashboard secara manual jika diperlukan.
     */
    public static function clearCache(): void
    {
        Cache::forget('dashboard_stats');
        Cache::forget('dashboard_stats_v2');
        Cache::forget('categories_list');
        Cache::forget('categories_select_list');
        Cache::forget('trashed_products_count');
    }
}
