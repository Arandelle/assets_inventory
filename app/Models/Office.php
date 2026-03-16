<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Office extends Model
{
    protected $fillable = [
        'office_name',
        'description',
        'created_by',
        'updated_by'
    ];

    public function creator_user() : belongsTo
    {
         return $this->belongsTo(User::class, 'created_by');
    }


    public function updated_user() : belongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }


    public function office_details()
    {
        return $this->hasMany(Employee::class, 'office_id');    
    }


    public function office_total_acquisition(){
        return $this->hasManyThrough(
            InventoryAssignment::class,
            Employee::class,
            'office_id',
            'employee_id',
            'id',
            'employee_id'
        );
    }




}
