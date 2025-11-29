<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Relationship dengan Item
     */
    public function items()
    {
        return $this->hasMany(Item::class);
    }

    /**
     * Get jumlah item dalam kategori
     */
    public function getItemsCountAttribute()
    {
        return $this->items()->count();
    }
}
