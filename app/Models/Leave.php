<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
    protected $fillable = [
        'user_id',
        'start_date',
        'end_date',
        'reason',
        'leave_type',
        'hours',
        'status',
    ];

    public function employee()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
