<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryAssignment extends Model
{

    protected $fillable = [
        'user_id',
        'employee_id',
        'log_id',
        'date_assigned',
        'date_returned',
        'location_id',
        'inventory_id'
    ];


    public function inventory_details() : BelongsTo
    {
        return $this->belongsTo(Inventory::class, 'inventory_id', 'id');
    }

    
    public function assignee_details() : BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    public function employee_assigned() : BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'employee_id' );
    }





}

 

