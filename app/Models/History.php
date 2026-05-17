<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['monitor_id', 'status_code', 'response_time_ms', 'is_up', 'checked_at'])]
class History extends Model
{
    public function monitor()
    {
        return $this->belongsTo(Monitor::class, 'monitor_id');
    }
}
