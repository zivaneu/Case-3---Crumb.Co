<?php

namespace App\Jobs;

use App\Models\Product;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class CheckLowStockJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $threshold = 10) {}

    public function handle(): void
    {
        $lowStockProducts = Product::query()
            ->where('stock', '<=', $this->threshold)
            ->orderBy('stock')
            ->get(['id', 'name', 'stock', 'status']);

        if ($lowStockProducts->isEmpty()) {
            Log::info('[Crumb & Co. Stock Check] Semua stok produk aman (> '.$this->threshold.').');

            return;
        }

        $summary = $lowStockProducts->map(fn ($p) => "{$p->name} (stok: {$p->stock})")->implode(', ');

        Log::warning("[Crumb & Co. Low Stock Alert] {$lowStockProducts->count()} produk stok menipis: {$summary}");
    }
}
