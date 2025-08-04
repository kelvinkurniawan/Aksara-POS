<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model {
    use HasFactory;

    protected $fillable = [
        'name',
        'sku',
        'barcode',
        'description',
        'category_id',
        'purchase_price',
        'selling_price',
        'discount_price',
        'current_stock',
        'minimum_stock',
        'unit',
        'image',
        'is_active',
        'track_stock',
        'attributes',
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'selling_price'  => 'decimal:2',
        'discount_price' => 'decimal:2',
        'is_active'      => 'boolean',
        'track_stock'    => 'boolean',
        'attributes'     => 'array',
    ];

    /**
     * Boot the model.
     */
    protected static function boot() {
        parent::boot();

        static::creating(function ($product) {
            if(empty($product->sku)) {
                $product->sku = static::generateSku();
            }
        });
    }

    /**
     * Generate unique SKU.
     */
    public static function generateSku(): string {
        do {
            $sku = 'PRD-' . strtoupper(Str::random(8));
        } while(static::where('sku', $sku)->exists());

        return $sku;
    }

    /**
     * Get the category that owns the product.
     */
    public function category() {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the sale items for the product.
     */
    public function saleItems() {
        return $this->hasMany(SaleItem::class);
    }

    /**
     * Get the inventory transactions for the product.
     */
    public function inventoryTransactions() {
        return $this->hasMany(InventoryTransaction::class);
    }

    /**
     * Check if product is low stock.
     */
    public function isLowStock(): bool {
        return $this->track_stock && $this->current_stock <= $this->minimum_stock;
    }

    /**
     * Check if product is out of stock.
     */
    public function isOutOfStock(): bool {
        return $this->track_stock && $this->current_stock <= 0;
    }

    /**
     * Get the effective selling price (with discount if applicable).
     */
    public function getEffectivePriceAttribute() {
        return $this->discount_price ?: $this->selling_price;
    }

    /**
     * Update stock and create inventory transaction.
     */
    public function updateStock(int $quantity, string $type, ?User $user = NULL, array $metadata = []): void {
        if(!$this->track_stock) {
            return;
        }

        $oldStock = $this->current_stock;

        if($type === 'in') {
            $this->current_stock += $quantity;
        } elseif($type === 'out') {
            $this->current_stock -= $quantity;
        } else {
            $this->current_stock = $quantity; // For adjustments
        }

        $this->save();

        // Create inventory transaction
        InventoryTransaction::create([
            'product_id'   => $this->id,
            'user_id'      => $user?->id ?: auth()->id(),
            'type'         => $type,
            'quantity'     => $type === 'adjustment' ? $quantity : abs($quantity),
            'stock_before' => $oldStock,
            'stock_after'  => $this->current_stock,
            'metadata'     => $metadata,
        ]);
    }

    /**
     * Scope for active products.
     */
    public function scopeActive($query) {
        return $query->where('is_active', TRUE);
    }

    /**
     * Scope for products with low stock.
     */
    public function scopeLowStock($query) {
        return $query->where('track_stock', TRUE)
            ->whereColumn('current_stock', '<=', 'minimum_stock');
    }

    /**
     * Scope for products out of stock.
     */
    public function scopeOutOfStock($query) {
        return $query->where('track_stock', TRUE)
            ->where('current_stock', '<=', 0);
    }
}
