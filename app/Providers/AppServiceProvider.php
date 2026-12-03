<?php
namespace App\Providers;
use App\Models\{User,ServiceOrder};
use App\Policies\{UserPolicy,ServiceOrderPolicy};
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
class AppServiceProvider extends ServiceProvider {
 public function register(): void {}
 public function boot(): void {
  if (!in_array(config('app.env'),['local','testing'],true)) \Illuminate\Support\Facades\URL::forceScheme('https');
  Gate::policy(User::class,UserPolicy::class);
  Gate::policy(\App\Models\Customer::class,\App\Policies\CustomerPolicy::class);
  Gate::policy(\App\Models\ElectronicCategory::class,\App\Policies\ElectronicCategoryPolicy::class);
  Gate::policy(\App\Models\ElectronicDevice::class,\App\Policies\ElectronicDevicePolicy::class);
  Gate::policy(\App\Models\ServiceType::class,\App\Policies\ServiceTypePolicy::class); Gate::policy(ServiceOrder::class,ServiceOrderPolicy::class);
  Gate::policy(\App\Models\SparePart::class,\App\Policies\SparePartPolicy::class);
  Gate::define('access-internal',fn(User $user)=>$user->mayUseServiceHub() && $user->hasAnyRole(['admin','staff','technician']));
  Gate::define('access-reports',fn(User $user)=>$user->mayUseServiceHub() && $user->hasRole('admin') && $user->hasPermissionTo('reports.view'));
  Gate::define('access-portal',fn(User $user)=>$user->mayUseServiceHub() && $user->hasRole('customer'));
 }
}
