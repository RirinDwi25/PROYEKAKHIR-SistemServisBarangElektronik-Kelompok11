<?php
namespace App\Policies;
use App\Models\User;
class UserPolicy {
 public function viewAny(User $actor): bool { return $actor->mayUseServiceHub() && $actor->hasRole('admin') && $actor->can('users.manage'); }
 public function create(User $actor): bool { return $this->viewAny($actor); }
 public function update(User $actor, User $target): bool { return $this->viewAny($actor) && !$actor->is($target); }
}
