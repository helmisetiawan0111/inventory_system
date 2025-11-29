<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'name',
        'code',
        'barcode',
        'category_id',
        'supplier_id',
        'unit',
        'location',
        'min_stock',
        'current_stock',
        'price',
        'image',
        'description',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'min_stock' => 'integer',
        'current_stock' => 'integer',
    ];

    /**
     * Relationship dengan Category
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relationship dengan Supplier
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Relationship dengan StockMovement
     */
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * Generate kode unik untuk item
     */
    public static function generateCode()
    {
        $lastItem = self::orderBy('id', 'desc')->first();
        $nextId = $lastItem ? $lastItem->id + 1 : 1;
        return 'ITM' . str_pad($nextId, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Generate barcode unik
     */
    public static function generateBarcode()
    {
        do {
            $barcode = 'BR' . rand(1000000000, 9999999999);
        } while (self::where('barcode', $barcode)->exists());

        return $barcode;
    }

    /**
     * Cek apakah stok rendah
     */
    public function isLowStock()
    {
        return $this->current_stock <= $this->min_stock;
    }

    /**
     * Update stok
     */
    public function updateStock($quantity, $type)
    {
        if ($type === 'in') {
            $this->current_stock += $quantity;
        } elseif ($type === 'out') {
            if ($this->current_stock < $quantity) {
                throw new \Exception('Stok tidak mencukupi');
            }
            $this->current_stock -= $quantity;
        }

        $this->save();
    }

    /**
     * Get status stok
     */
    public function getStockStatusAttribute()
    {
        if ($this->current_stock <= 0) {
            return 'Habis';
        } elseif ($this->isLowStock()) {
            return 'Stok Rendah';
        } else {
            return 'Tersedia';
        }
    }

    /**
     * Get total nilai inventory
     */
    public function getTotalValueAttribute()
    {
        return $this->current_stock * $this->price;
    }
}
