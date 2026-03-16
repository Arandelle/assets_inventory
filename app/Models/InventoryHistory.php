<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryHistory extends Model
{
    protected $fillable = [
        'employee_id',
        'assignment',
        'user_id',
        'description',
        'inventory_id'
    ];

    public function users(){
        return $this->belongsTo(User::class, 'user_id');
    }

    


}
