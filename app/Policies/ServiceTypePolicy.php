<?php
namespace App\Policies;
use App\Models\{User,ServiceType};
class ServiceTypePolicy {
 public function viewAny(User $user): bool { return $user->mayUseServiceHub() && $user->hasAnyRole(['admin','staff']) && $user->can('services.view'); }
 public function view(User $user, ServiceType $record): bool { return $this->viewAny($user); }
 public function create(User $user): bool { return $this->viewAny($user) && $user->can('services.manage'); }
 public function update(User $user, ServiceType $record): bool { return $this->create($user); }
 public function delete(User $user, ServiceType $record): bool { return $this->create($user); }
}
