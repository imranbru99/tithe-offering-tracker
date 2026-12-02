<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfferingGift extends Model
{
    protected $table = 'offering_gifts';

    protected $fillable = ['giver_name', 'given_on', 'fund_name', 'amount', 'receipt_sent', 'method', 'memo'];

    protected $casts = ['given_on' => 'date', 'amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
