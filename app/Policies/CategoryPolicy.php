<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    public function viewAny(User $user): bool                        { return true; }
    public function view(User $user, Category $cat): bool            { return $user->id === $cat->user_id; }
    public function create(User $user): bool                         { return true; }
    public function update(User $user, Category $cat): bool          { return $user->id === $cat->user_id && ! $cat->is_system; }
    public function delete(User $user, Category $cat): bool          { return $user->id === $cat->user_id && ! $cat->is_system; }
}