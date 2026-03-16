<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Location extends Model
{
    
    protected $fillable = [
        'id',
        'location_name',
        'description',
        'created_by',
        'updated_by'
    ];


    public function creator_user() : belongsTo{
         return $this->belongsTo(User::class, 'created_by');
    }

    public function updated_user() : belongsTo{
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function location_inventory(){
        return $this->hasMany(Inventory::class,'location_id', 'id');
    }

    
}
