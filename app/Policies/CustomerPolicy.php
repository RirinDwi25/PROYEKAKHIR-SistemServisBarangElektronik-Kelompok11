<?php
namespace App\Policies;
use App\Models\{User,Customer};
class CustomerPolicy {
 public function viewAny(User $user): bool { return $user->mayUseServiceHub() && $user->hasAnyRole(['admin','staff']) && $user->can('customers.manage'); }
 public function view(User $user, Customer $record): bool { return $this->viewAny($user); }
 public function create(User $user): bool { return $this->viewAny($user) && $user->can('customers.manage'); }
 public function update(User $user, Customer $record): bool { return $this->create($user); }
 public function delete(User $user, Customer $record): bool { return $this->create($user); }
}
