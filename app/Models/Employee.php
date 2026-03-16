<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class Employee extends Model
{
    use HasFactory;
    use SoftDeletes;
    
    protected $fillable = [
        'id',
        'fullname',
        'first_name',
        'last_name',
        'employee_id',
        'role_id',
        'office_id'
    ];

    public function office_designation()
    {
        return $this->belongsTo(Office::class, 'office_id');
    }

    public function assignment()
    {
        return $this->hasMany(InventoryAssignment::class, 'employee_id', 'employee_id');
    }

    public function item_assignment()
    {
        return $this->hasMany(InventoryAssignment::class, 'inventory_id');    
    }

    public function inventory_assignment_details(){
        return $this->hasManyThrough(
            Inventory::class, 
            InventoryAssignment::class,
            'employee_id',             
            'id',                      
            'employee_id',          
            'inventory_id'  
        );
    }


}
