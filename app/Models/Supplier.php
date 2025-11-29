<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = [
        'name',
        'contact',
        'address',
        'phone',
        'email',
    ];

    /**
     * Relationship dengan Item
     */
    public function items()
    {
        return $this->hasMany(Item::class);
    }

    /**
     * Get jumlah item dari supplier
     */
    public function getItemsCountAttribute()
    {
        return $this->items()->count();
    }
}
