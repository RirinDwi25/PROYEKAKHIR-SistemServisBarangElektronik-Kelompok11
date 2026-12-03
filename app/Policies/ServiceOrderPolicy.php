<?php
namespace App\Policies;
use App\Models\{User,ServiceOrder};
class ServiceOrderPolicy {
 public function viewAny(User $user): bool { return $user->mayUseServiceHub() && $user->can('orders.view') && $user->hasAnyRole(['admin','staff','technician','customer']); }
 public function view(User $user, ServiceOrder $order): bool {
  if (!$this->viewAny($user)) return false;
  if ($user->hasAnyRole(['admin','staff'])) return true;
  if ($user->hasRole('technician')) return (int)$order->technician_id===(int)$user->id;
  return $user->hasRole('customer') && $user->customer()->whereKey($order->customer_id)->exists();
 }
 public function create(User $user): bool { return $this->viewAny($user) && $user->can('orders.create') && $user->hasAnyRole(['staff','customer']) && (!$user->hasRole('customer') || $user->customer()->exists()); }
 public function receive(User $user,ServiceOrder $order): bool { return $this->view($user,$order) && $user->hasRole('staff') && $user->can('orders.receive'); }
 public function assign(User $user,ServiceOrder $order): bool { return $this->view($user,$order) && $user->hasAnyRole(['admin','staff']) && $user->can('orders.assign'); }
 public function work(User $user,ServiceOrder $order): bool { return $this->view($user,$order) && $user->hasRole('technician') && $user->can('orders.work') && (int)$order->technician_id===(int)$user->id; }
 public function decide(User $user,ServiceOrder $order): bool { return $this->view($user,$order) && $user->can('orders.decide') && ($user->hasRole('customer') || ($user->hasRole('staff') && $order->customer()->whereNull('user_id')->exists())); }
 public function cancel(User $user,ServiceOrder $order): bool { return $this->view($user,$order) && $user->can('orders.cancel') && ($user->hasAnyRole(['admin','staff']) || ($user->hasRole('customer') && $order->status==='pending')); }
 public function useParts(User $user,ServiceOrder $order): bool { return $this->work($user,$order) && $user->can('inventory.use'); }
 public function returnParts(User $user,ServiceOrder $order): bool { return $this->view($user,$order) && $user->hasRole('admin') && $user->can('inventory.manage'); }
 public function tracking(User $user,ServiceOrder $order): bool { return $this->view($user,$order) && $user->can('orders.tracking') && $user->hasAnyRole(['admin','staff','customer']); }
 public function viewPayment(User $u,ServiceOrder $o): bool {return $this->view($u,$o)&&$u->can('payments.view')&&$u->hasAnyRole(['admin','staff','customer']);}
 public function bill(User $u,ServiceOrder $o): bool {return $this->viewPayment($u,$o)&&$u->hasAnyRole(['admin','staff'])&&$u->can('payments.bill');}
 public function submitPayment(User $u,ServiceOrder $o): bool {return $this->viewPayment($u,$o)&&$u->can('payments.submit')&&($u->hasRole('customer')||($u->hasRole('staff')&&$o->customer()->whereNull('user_id')->exists()));}
 public function verifyPayment(User $u,ServiceOrder $o): bool {return $this->viewPayment($u,$o)&&$u->hasRole('staff')&&$u->can('payments.verify');}
 public function correctPayment(User $u,ServiceOrder $o): bool {return $this->viewPayment($u,$o)&&$u->hasRole('admin')&&$u->can('payments.correct');}
 public function deliver(User $u,ServiceOrder $o): bool {return $this->viewPayment($u,$o)&&$u->hasRole('staff')&&$u->can('orders.deliver');}
}
