<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyMarketingCash extends Model
{
    protected $table = 'b0441_cash';

    protected $fillable = ['reference_code', 'chase_on', 'receipt_sent', 'currency_code', 'tax_amount', 'money_state'];

    protected $casts = ['chase_on' => 'date', 'receipt_sent' => 'boolean', 'tax_amount' => 'decimal:2'];
}
