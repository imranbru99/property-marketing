<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyMarketingSupply extends Model
{
    protected $table = 'b0441_supply';

    protected $fillable = ['tax_number', 'currency_code', 'min_order', 'contract_until', 'quality_ok', 'supply_note'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}
