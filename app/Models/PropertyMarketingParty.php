<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyMarketingParty extends Model
{
    protected $table = 'b0441_party';

    protected $fillable = ['account_name', 'contact_name', 'since_on', 'balance_due', 'condition_note', 'sequence_no'];

    protected $casts = ['since_on' => 'date', 'balance_due' => 'decimal:2'];
}
