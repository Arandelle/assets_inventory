<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Elonquent\Relations\BelongsTo;

class LogHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'activity_log',
    ];

    public function employee_log()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }
}
