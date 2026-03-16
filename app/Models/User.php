<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'role_id',
        'office_id',
        'employee_id',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Category methods
    public function created_categories() : HasMany
    {
        return $this->hasMany(Category::class, 'created_by');
    }


    public function updated_categories() : HasMany
    {
        return $this->hasMany(Category::class, 'updated_by');
    }



    // Inventory methods
    public function created_inventory() : HasMany
    {
        return $this->hasMany(Inventory::class, 'created_by');
    }

    public function updated_inventory () : HasMany
    {
        return $this->hasMany(Inventory::class, 'updated_by');
    }


    public function equipment_assignment() : HasMany
    {
        return $this->hasMany(InventoryAssignment::class, 'user_id');
    }


}
