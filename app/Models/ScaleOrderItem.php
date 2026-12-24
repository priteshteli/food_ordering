<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScaleOrderItem extends Model
{
    protected $table = 'order_items';

    protected $fillable = [
        'order_id',
        'menu_item_id',
        'quantity',
        'price'
    ];

    public function order()
    {
        return $this->belongsTo(ScaleOrder::class, 'order_id');
    }

    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class, 'menu_item_id');
    }
}