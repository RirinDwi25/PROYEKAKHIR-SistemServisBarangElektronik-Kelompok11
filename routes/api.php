<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\{AuthController,DeviceController,CatalogController,OrderController,DashboardController};
use App\Http\Middleware\EnsureApiAccountIsActive;
Route::prefix('v1')->name('api.v1.')->group(function(){
 Route::post('login',[AuthController::class,'login'])->middleware('throttle:20,1')->name('login');
 Route::middleware(['auth:sanctum',EnsureApiAccountIsActive::class,'throttle:120,1'])->group(function(){
  Route::post('logout',[AuthController::class,'logout'])->name('logout');
  Route::get('me',[AuthController::class,'me'])->name('me');
  Route::patch('me',[AuthController::class,'updateProfile'])->name('me.update');
  Route::get('categories',[CatalogController::class,'categories'])->name('categories.index');
  Route::get('categories/{category}',[CatalogController::class,'category'])->name('categories.show');
  Route::apiResource('devices',DeviceController::class)->middlewareFor('index','can:viewAny,App\\Models\\ElectronicDevice')->middlewareFor('store','can:create,App\\Models\\ElectronicDevice')->middlewareFor('show','can:view,device')->middlewareFor('update','can:update,device')->middlewareFor('destroy','can:delete,device');
  Route::get('service-statuses',[OrderController::class,'statuses'])->name('service-statuses.index');
  Route::apiResource('service-orders',OrderController::class)->only(['index','show','store'])->parameters(['service-orders'=>'order'])->middlewareFor('index','can:viewAny,App\\Models\\ServiceOrder')->middlewareFor('store','can:create,App\\Models\\ServiceOrder')->middlewareFor('show','can:view,order');
  Route::get('service-orders/{order}/timeline',[OrderController::class,'timeline'])->middleware('can:view,order')->name('service-orders.timeline');
  Route::get('service-orders/{order}/status',[OrderController::class,'timeline'])->middleware('can:view,order')->name('service-orders.status.show');
  Route::patch('service-orders/{order}/status',[OrderController::class,'status'])->middleware('can:view,order')->name('service-orders.status');
  Route::get('spare-parts',[CatalogController::class,'parts'])->middleware(['role:admin|staff','permission:inventory.view'])->name('spare-parts.index');
  Route::get('spare-parts/{sparePart}',[CatalogController::class,'part'])->middleware(['role:admin|staff','permission:inventory.view','can:view,sparePart'])->name('spare-parts.show');
  Route::get('dashboard/stats',DashboardController::class)->name('dashboard.stats');
 });
});
