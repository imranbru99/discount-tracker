<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscountTrackerRecord extends Model
{
    protected $table = 'b0018_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'shelf_price', 'sold_on', 'window_end'];

    protected $casts = ['shelf_price' => 'decimal:2', 'sold_on' => 'date', 'window_end' => 'datetime'];
}
