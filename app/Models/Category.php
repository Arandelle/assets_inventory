<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Category extends Model
{
    protected $fillable = [
        'id',
        'category_name',
        'description',
        'created_by',
        'updated_by'
    ];



    public function inventory_reference() : belongsTo
    {
        return $this->belongsTo(Inventory::class, 'id');
    }


    public function user_creator() : belongsTo
    {
         return $this->belongsTo(User::class, 'created_by');
    }


    public function updated_by() : belongsTo
    {
         return $this->belongsTo(User::class, 'updated_by');
    }

    public function total_category_item(){
        return $this->hasMany(Inventory::class, 'category_id');
    }
    
}
