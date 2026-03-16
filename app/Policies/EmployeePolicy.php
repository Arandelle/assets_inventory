<?php

namespace App\Policies;

use App\Models\User;

class EmployeePolicy
{
 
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
     * Determine whether the user can edit models.
     */
    public function edit(User $user): bool
    {
        if( $user->role_id == 1 || $user->role_id == 2 ){
            return true;
        }else{
            return false;
        };  
    }
    
}
