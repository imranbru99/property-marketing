<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyMarketingRecord extends Model
{
    protected $table = 'b0441_record';

    protected $fillable = ['property_code', 'address_line', 'available_on', 'keys_ready', 'quantity_count', 'window_end'];

    protected $casts = ['available_on' => 'date', 'keys_ready' => 'boolean', 'window_end' => 'datetime'];
}
