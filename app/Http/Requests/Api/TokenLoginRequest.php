<?php
namespace App\Http\Requests\Api;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
class TokenLoginRequest extends FormRequest {
 public function authorize(): bool { return true; }
 protected function prepareForValidation(): void { if(is_string($this->email)) $this->merge(['email'=>Str::lower(trim($this->email))]); }
 public function rules(): array { return ['email'=>'required|string|email|max:255','password'=>'required|string|max:255','device_name'=>'nullable|string|max:100']; }
 public function messages(): array { return ['email.required'=>'Email wajib diisi.','password.required'=>'Password wajib diisi.']; }
}
