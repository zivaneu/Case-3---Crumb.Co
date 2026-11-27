<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'price',
        'stock',
        'description',
        'status',
        'production_date',
        'expiration_date',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'production_date' => 'date',
        'expiration_date' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function (Product $product) {
            if (empty($product->slug) || $product->isDirty('name')) {
                $product->slug = Str::slug($product->name);
            }
        });

        static::saved(fn () => static::clearDashboardCache());
        static::deleted(fn () => static::clearDashboardCache());
        static::restored(fn () => static::clearDashboardCache());
        static::forceDeleted(fn () => static::clearDashboardCache());
    }

    public static function clearDashboardCache(): void
    {
        Cache::forget('dashboard_stats');
        Cache::forget('dashboard_stats_v2');
        Cache::forget('categories_list');
        Cache::forget('categories_select_list');
        Cache::forget('trashed_products_count');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function isLowStock(int $threshold = 10): bool
    {
        return $this->stock <= $threshold;
    }

    public function isExpired(): bool
    {
        return $this->expiration_date !== null && $this->expiration_date->isPast() && ! $this->expiration_date->isToday();
    }

    public function isExpiringSoon(int $days = 2): bool
    {
        if ($this->expiration_date === null || $this->isExpired()) {
            return false;
        }

        return $this->expiration_date->lte(now()->startOfDay()->addDays($days));
    }
}
