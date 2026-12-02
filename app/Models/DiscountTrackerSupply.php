<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscountTrackerSupply extends Model
{
    protected $table = 'b0018_supply';

    protected $fillable = ['supplier_name', 'item_name', 'next_delivery', 'preferred', 'warehouse_name', 'supply_note'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean'];
}
