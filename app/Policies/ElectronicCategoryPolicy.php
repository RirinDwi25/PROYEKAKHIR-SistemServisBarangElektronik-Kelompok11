<?php
namespace App\Policies;
use App\Models\{User,ElectronicCategory};
class ElectronicCategoryPolicy {
 public function lookup(User $user): bool { return $this->viewAny($user) || $user->can('viewAny',\App\Models\ElectronicDevice::class); }
 public function viewAny(User $user): bool { return $user->mayUseServiceHub() && $user->hasAnyRole(['admin','staff']) && $user->can('categories.view'); }
 public function view(User $user, ElectronicCategory $record): bool { return $this->viewAny($user); }
 public function create(User $user): bool { return $this->viewAny($user) && $user->can('categories.manage'); }
 public function update(User $user, ElectronicCategory $record): bool { return $this->create($user); }
 public function delete(User $user, ElectronicCategory $record): bool { return $this->create($user); }
}
