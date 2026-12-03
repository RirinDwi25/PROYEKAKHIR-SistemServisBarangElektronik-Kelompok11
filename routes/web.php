<?php
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{DashboardController,ProfileController};
use App\Http\Controllers\Admin\UserController;
Route::name('public.')->controller(HomeController::class)->group(function () {
 Route::get('/', 'index')->name('home');
 Route::get('/tentang', 'about')->name('about');
});

Route::middleware(['auth','auth.session'])->group(function () {
 Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
 foreach (['admin','staff','technician','customer'] as $role) {
  Route::get('/'.$role.'/dashboard',[DashboardController::class,$role])->middleware(['role:'.$role,'permission:dashboard.'.$role,'can:'.($role==='customer'?'access-portal':'access-internal')])->name($role.'.dashboard');
 }
 Route::middleware('can:profile.manage')->group(function () {
  Route::get('/profile',[ProfileController::class,'edit'])->name('profile.edit');
  Route::patch('/profile',[ProfileController::class,'update'])->name('profile.update');
  Route::put('/password',[ProfileController::class,'password'])->middleware('throttle:10,1')->name('password.update');
 });
 Route::prefix('admin')->name('admin.')->middleware(['role:admin','permission:users.manage','can:access-internal'])->group(function () {
  Route::resource('users',UserController::class)->only(['index','create','store','edit','update']);
 });
});
Route::prefix('master')->name('master.')->middleware(['auth','auth.session'])->group(function () {
 Route::resource('customers',\App\Http\Controllers\MasterData\CustomerController::class)->middleware(['role:admin|staff','permission:customers.manage']);
 Route::resource('categories',\App\Http\Controllers\MasterData\ElectronicCategoryController::class)->parameters(['categories'=>'category'])->middleware(['role:admin|staff','permission:categories.view']);
 Route::resource('devices',\App\Http\Controllers\MasterData\ElectronicDeviceController::class)->middleware(['role:admin|staff|customer','permission:devices.view']);
 Route::resource('service-types',\App\Http\Controllers\MasterData\ServiceTypeController::class)->parameters(['service-types'=>'service_type'])->middleware(['role:admin|staff','permission:services.view']);
});
require __DIR__.'/auth.php';

Route::get('/tracking',[\App\Http\Controllers\TrackingController::class,'index'])->name('tracking.index');
Route::post('/tracking',[\App\Http\Controllers\TrackingController::class,'lookup'])->middleware('throttle:10,1')->name('tracking.lookup');
Route::prefix('servis')->name('orders.')->middleware(['auth','auth.session','permission:orders.view'])->controller(\App\Http\Controllers\ServiceOrderController::class)->group(function(){
 Route::get('/','index')->name('index');
 Route::get('/create','create')->middleware('can:create,App\Models\ServiceOrder')->name('create');
 Route::post('/','store')->middleware('can:create,App\Models\ServiceOrder')->name('store');
 Route::get('/{order}','show')->middleware('can:view,order')->name('show');
 Route::get('/{order}/estimate','estimateForm')->middleware('can:work,order')->name('estimate.form');
 foreach(['receive'=>'receive','assign'=>'assign','begin-diagnosis'=>'work','diagnose'=>'work','estimate'=>'work','decide'=>'decide','start'=>'work','progress'=>'work','complete'=>'work','cancel'=>'cancel','tracking'=>'tracking'] as $path=>$ability){
  $method=$path==='begin-diagnosis'?'beginDiagnosis':$path;
  Route::post('/{order}/'.$path,$method)->middleware(['can:'.$ability.',order','throttle:60,1'])->name($path);
 }
});

Route::prefix('inventory')->name('inventory.')->middleware(['auth','auth.session','role:admin|staff','permission:inventory.view'])->group(function(){
 Route::resource('parts',\App\Http\Controllers\MasterData\SparePartController::class)->parameters(['parts'=>'spare_part']);
 Route::post('/parts/{spare_part}/adjust',[\App\Http\Controllers\MasterData\SparePartController::class,'adjust'])->middleware(['can:adjust,spare_part','throttle:60,1'])->name('parts.adjust');
});
Route::prefix('servis/{order}/parts')->name('orders.parts.')->middleware(['auth','auth.session','permission:orders.view'])->controller(\App\Http\Controllers\ServiceInventoryController::class)->group(function(){
 Route::post('/consume','consume')->middleware(['can:useParts,order','throttle:60,1'])->name('consume');
 Route::post('/{usage}/return','restore')->middleware(['can:returnParts,order','throttle:60,1'])->name('return');
});

Route::prefix('pembayaran')->name('payments.')->middleware(['auth','auth.session','role:admin|staff|customer','permission:payments.view'])->controller(\App\Http\Controllers\PaymentController::class)->group(function(){
 Route::get('/','index')->name('index');
 Route::get('/{order}','show')->middleware('can:viewPayment,order')->name('show');
 Route::get('/{order}/invoice','invoice')->middleware('can:viewPayment,order')->name('invoice');
 Route::get('/{order}/proof/{proof}','proof')->whereUuid('proof')->middleware('can:viewPayment,order')->name('proof');
 foreach(['bill'=>'bill','submit'=>'submitPayment','verify'=>'verifyPayment','correct'=>'correctPayment','deliver'=>'deliver'] as $action=>$ability) {
  Route::post('/{order}/'.$action,$action)->middleware(['can:'.$ability.',order','throttle:30,1'])->name($action);
 }
});
Route::get('/laporan',[\App\Http\Controllers\ReportController::class,'index'])->middleware(['auth','auth.session','role:admin','permission:reports.view','can:access-reports'])->name('reports.index');

Route::get('/klien',function(\Illuminate\Http\Request $request){
 $user=$request->user(); $customers=$user->hasRole('customer')?collect():\App\Models\Customer::orderBy('name')->get(['id','name']);
 return response()->view('api-client.devices',['customers'=>$customers,'own'=>$user->hasRole('customer'),'canCreate'=>$user->can('create',\App\Models\ElectronicDevice::class)])->header('Cache-Control','private, no-store');
})->middleware(['auth','auth.session','can:viewAny,App\Models\ElectronicDevice'])->name('api-client.devices');

// SPA uses session authentication; existing Blade routes remain unchanged.
Route::prefix('spa')->name('spa.')->middleware([\App\Http\Middleware\HandleInertiaRequests::class,'auth','auth.session','permission:orders.view'])->controller(\App\Http\Controllers\SpaController::class)->group(function(){
 Route::get('/monitoring','monitor')->middleware(['role:admin|staff','can:access-internal','can:viewAny,App\Models\ServiceOrder'])->name('monitor');
 Route::get('/kanban','kanban')->middleware(['role:technician','can:access-internal','can:viewAny,App\Models\ServiceOrder'])->name('kanban');
 Route::get('/tracking','tracking')->middleware(['role:customer','can:access-portal','can:viewAny,App\Models\ServiceOrder'])->name('tracking');
 Route::get('/orders/{order}','detail')->middleware('can:view,order')->name('detail');
});
