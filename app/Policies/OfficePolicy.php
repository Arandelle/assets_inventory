<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Office;

class OfficePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        if( $user->role_id == 1 || $user->role_id == 2 ){
            return true;
        }else{
            return false;
        };        
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        if( $user->role_id == 1 || $user->role_id == 2 ){
            return true;
        }else{
            return false;
        };  
    }
    

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Office $office): bool
    {
        if( $user->role_id == 1 || $user->role_id == 2 ){
            return true;
        }else{
            return false;
        };  
    }

}
