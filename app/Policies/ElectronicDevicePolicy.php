<?php
namespace App\Policies;
use App\Models\{User,ElectronicDevice};
class ElectronicDevicePolicy {
 public function viewAny(User $user): bool {
  return $user->mayUseServiceHub() && $user->hasAnyRole(['admin','staff','customer']) && $user->can('devices.view')
   && (!$user->hasRole('customer') || $user->customer()->exists());
 }
 public function view(User $user, ElectronicDevice $device): bool {
  return $this->viewAny($user) && (!$user->hasRole('customer') || $user->customer()->whereKey($device->customer_id)->exists());
 }
 public function create(User $user): bool { return $this->viewAny($user) && $user->can('devices.manage'); }
 public function update(User $user, ElectronicDevice $device): bool { return $this->view($user,$device) && $user->can('devices.manage'); }
 public function delete(User $user, ElectronicDevice $device): bool { return $this->update($user,$device); }
}
