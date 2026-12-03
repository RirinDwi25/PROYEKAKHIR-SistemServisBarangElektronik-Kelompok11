<?php
namespace App\Http\Requests\Auth;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
class LoginRequest extends FormRequest {
 public function authorize(): bool { return true; }
 protected function prepareForValidation(): void { if (is_string($this->email)) $this->merge(['email'=>Str::lower(trim($this->email))]); }
 public function rules(): array { return ['email'=>['required','string','email','max:255'],'password'=>['required','string','max:255'],'remember'=>['sometimes','boolean']]; }
 public function authenticate(): void {
  $this->ensureIsNotRateLimited();
  if (strlen($this->password)>72 || str_contains($this->password,"\0") || !Auth::attempt(['email'=>$this->email,'password'=>$this->password,'is_active'=>true],$this->boolean('remember'))) {
   RateLimiter::hit($this->throttleKey());
   throw ValidationException::withMessages(['email'=>'Email atau password tidak sesuai, atau akun tidak aktif.']);
  }
  if (!Auth::user()->mayUseServiceHub()) {
   Auth::logout(); RateLimiter::hit($this->throttleKey());
   throw ValidationException::withMessages(['email'=>'Email atau password tidak sesuai, atau akun tidak aktif.']);
  }
  RateLimiter::clear($this->throttleKey());
 }
 public function ensureIsNotRateLimited(): void {
  if (!RateLimiter::tooManyAttempts($this->throttleKey(),5)) return;
  event(new Lockout($this));
  throw ValidationException::withMessages(['email'=>'Terlalu banyak percobaan. Coba kembali dalam '.RateLimiter::availableIn($this->throttleKey()).' detik.']);
 }
 public function throttleKey(): string { return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip()); }
}
