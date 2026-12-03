<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
class RegisteredUserController extends Controller {
 public function create() { return view('auth.register'); }
 public function store(RegisterRequest $request) {
  $data=$request->validated();
  $user=DB::transaction(function() use($data) {
   $user=User::create(['name'=>$data['name'],'email'=>$data['email'],'password'=>$data['password'],'is_active'=>true]);
   $user->assignRole('customer');
   $user->customer()->create(['name'=>$data['name'],'phone'=>$data['phone'],'address'=>$data['address']??null]);
   return $user;
  });
  event(new Registered($user)); Auth::login($user); $request->session()->regenerate();
  return redirect()->route('dashboard');
 }
}
