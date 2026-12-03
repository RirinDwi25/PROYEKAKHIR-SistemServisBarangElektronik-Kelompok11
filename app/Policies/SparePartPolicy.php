<?php
namespace App\Policies;
use App\Models\{User,SparePart,ServiceOrder};
class SparePartPolicy {
 public function viewAny(User $u): bool { return $u->mayUseServiceHub() && $u->hasAnyRole(['admin','staff']) && $u->can('inventory.view'); }
 public function view(User $u,SparePart $p): bool { return $this->viewAny($u); }
 public function create(User $u): bool { return $this->viewAny($u) && $u->hasRole('admin') && $u->can('inventory.manage'); }
 public function update(User $u,SparePart $p): bool { return $this->create($u); }
 public function delete(User $u,SparePart $p): bool { return $this->create($u); }
 public function adjust(User $u,SparePart $p): bool { return $this->create($u); }
 public function history(User $u,SparePart $p): bool { return $this->create($u); }
}
