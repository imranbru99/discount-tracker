<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscountTrackerParty extends Model
{
    protected $table = 'b0018_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'lifetime_spend', 'quantity_count', 'window_start'];

    protected $casts = ['lifetime_spend' => 'decimal:2', 'window_start' => 'datetime'];
}
