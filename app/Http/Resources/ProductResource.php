<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'category' => $this->whenLoaded('category', fn () => [
                'id' => $this->category?->id,
                'name' => $this->category?->name,
                'slug' => $this->category?->slug,
            ]),
            'category_id' => $this->category_id,
            'price' => (float) $this->price,
            'formatted_price' => 'Rp '.number_format((float) $this->price, 0, ',', '.'),
            'stock' => $this->stock,
            'is_low_stock' => $this->isLowStock(),
            'description' => $this->description,
            'status' => $this->status,
            'production_date' => $this->production_date?->toDateString(),
            'expiration_date' => $this->expiration_date?->toDateString(),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
