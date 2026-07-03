<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Objective;
use App\Models\User;

class ObjectivePolicy
{
    public function viewAny(User $user): bool                       { return true; }
    public function view(User $user, Objective $obj): bool          { return $user->id === $obj->user_id; }
    public function create(User $user): bool                        { return true; }
    public function update(User $user, Objective $obj): bool        { return $user->id === $obj->user_id; }
    public function delete(User $user, Objective $obj): bool        { return $user->id === $obj->user_id; }
}