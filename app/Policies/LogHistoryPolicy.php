<?php

namespace App\Policies;

use App\Models\LogHistory;
use App\Models\User;

class LogHistoryPolicy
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
}
