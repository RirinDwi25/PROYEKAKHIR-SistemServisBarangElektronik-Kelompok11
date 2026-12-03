<?php
namespace App\Http\Middleware;
use App\Support\WorkspaceNavigation;
use Illuminate\Http\Request;
use Inertia\Middleware;
class HandleInertiaRequests extends Middleware {
 protected $rootView = 'spa';
 public function share(Request $request): array {
  return array_merge(parent::share($request), [
   'auth' => fn()=> $request->user() ? ['name'=>$request->user()->name,'role'=>$request->user()->getRoleNames()->first(),'roleLabel'=>WorkspaceNavigation::roleLabel($request->user())] : null,
   'navigation' => fn()=> $request->user() ? WorkspaceNavigation::forUser($request->user(), $request) : [],
   'workspaceTitle' => fn()=> match($request->route()?->getName()) {
     'spa.monitor'=>'Monitoring transaksi', 'spa.kanban'=>'Papan pekerjaan',
     'spa.tracking'=>'Pantau servis', 'spa.detail'=>'Riwayat servis', default=>'Ruang kerja',
   },
  ]);
 }
}
