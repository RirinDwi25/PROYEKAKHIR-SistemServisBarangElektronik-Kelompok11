<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthenticatedSessionController extends Controller {
 public function create() { return view('auth.login'); }
 public function store(LoginRequest $request) {
  error_log('SH_LOGIN_1_START');
  $request->authenticate();
  error_log('SH_LOGIN_2_AUTH_OK');
  $request->session()->regenerate();
  error_log('SH_LOGIN_3_REGEN_OK');
  return redirect()->intended(route('dashboard'));
 }
 public function destroy(Request $request) {
  Auth::guard('web')->logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
  return redirect()->route('public.home');
 }
}