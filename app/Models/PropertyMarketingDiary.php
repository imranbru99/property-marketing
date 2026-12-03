<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyMarketingDiary extends Model
{
    protected $table = 'b0441_diary';

    protected $fillable = ['entry_title', 'happened_on', 'happened_at', 'follow_up_on', 'closed_flag', 'public_flag'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime', 'follow_up_on' => 'date', 'closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
