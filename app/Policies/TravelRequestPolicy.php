<?php
namespace App\Policies;

use App\Models\User;
use App\Models\TravelRequest;

class TravelRequestPolicy
{
    public function view(User $user, TravelRequest $tar){
        return $user->id === $tar->user_id || $user->hasAnyRole(['supervisor','md','admin']);
    }

    public function update(User $user, TravelRequest $tar){
        return $user->id === $tar->user_id || $user->hasRole('admin');
    }
}
