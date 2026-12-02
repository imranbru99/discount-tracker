<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscountTrackerCash extends Model
{
    protected $table = 'b0018_cash';

    protected $fillable = ['money_title', 'payer_name', 'net_amount', 'paid_amount', 'method_name', 'money_state'];

    protected $casts = ['net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
