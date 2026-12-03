<?php
namespace App\Http\Requests\Auth;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
class RegisterRequest extends FormRequest {
 public function authorize(): bool { return true; }
 protected function prepareForValidation(): void { if(is_string($this->email)) $this->merge(['email'=>Str::lower(trim($this->email))]); }
 public function rules(): array { return ['name'=>['required','string','max:255'],'email'=>['required','string','email','max:255','unique:users,email','not_in:admin@servicehub.test,staff@servicehub.test,technician@servicehub.test,customer@servicehub.test'],'phone'=>['required','string','max:30','regex:/^[0-9+() .-]{7,30}$/'],'address'=>['nullable','string','max:500'],'password'=>['required','confirmed','max:72',Password::min(8),new \App\Rules\BcryptPasswordLength]]; }
}
