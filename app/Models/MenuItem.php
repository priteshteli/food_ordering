<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $table = 'menu_items';

    protected $fillable = ['name', 'price'];

    public function orderItems()
    {
        return $this->hasMany(ScaleOrderItem::class, 'menu_item_id');
    }
}