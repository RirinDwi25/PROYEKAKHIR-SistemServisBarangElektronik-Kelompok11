<?php
namespace App\Http\Requests;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
class StoreInternalUserRequest extends FormRequest {
 public function authorize(): bool { return $this->user()->can('create',User::class); }
 protected function prepareForValidation(): void { if(is_string($this->email)) $this->merge(['email'=>Str::lower(trim($this->email))]); }
 public function rules(): array { return ['name'=>['required','string','max:255'],'email'=>['required','email','max:255','unique:users,email',Rule::notIn(User::DEMO_EMAILS)],'password'=>['required','confirmed','max:72',Password::min(8),new \App\Rules\BcryptPasswordLength],'role'=>['required',Rule::in(['admin','staff','technician'])]]; }
}
