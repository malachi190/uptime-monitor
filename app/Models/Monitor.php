<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'url', 'check_interval', 'threshhold', 'status', 'last_checked_at', 'uptime_percentage'])]
class Monitor extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function history()
    {
        return $this->hasMany(History::class, 'monitor_id');
    }
}
