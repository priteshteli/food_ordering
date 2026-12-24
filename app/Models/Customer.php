<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customers';

    protected $fillable = ['name', 'mobile', 'email'];

    public function orders()
    {
        return $this->hasMany(ScaleOrder::class, 'customer_id');
    }
}