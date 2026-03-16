<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\hasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class Inventory extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'id',
        'item_name',
        'item_value',
        'category_id',
        'property_tag_no',
        'serial_number',
        'created_by',
        'updated_by',
        'quantity',
        'attachment',
        'inventory_assigned',
        'description',
        'location_id'
    ];

    protected function casts(): array
    { 
        return [
            'attachments' => 'array',
        ];
    }

    public function category() : belongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function creator_user() : BelongsTo
    {
         return $this->belongsTo(User::class, 'created_by');
    }


    public function updated_user() : BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }


    public function status_assignment() : HasMany
    {
        return $this->hasMany(InventoryAssignment::class, 'inventory_id');
    }


    public function inventory_assignment()
    {
        return $this->hasOne(InventoryAssignment::class,'inventory_id', 'id' );
    }


    public function inventory_description() : belongsTo
    {
        return $this->belongsTo(InventoryAssignment::class, 'id', 'inventory_id');
    }


    public function location_name() : BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id', 'id' );
    }


}
