<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
class ProfileUpdateRequest extends FormRequest {
 public function authorize(): bool { return $this->user()->can('profile.manage'); }
 protected function prepareForValidation(): void { if(is_string($this->email)) $this->merge(['email'=>Str::lower(trim($this->email))]); }
 public function rules(): array { return ['name'=>['required','string','max:255'],'email'=>['required','string','email','max:255',Rule::unique('users')->ignore($this->user()->id), ...($this->user()->email===$this->email?[]:[Rule::notIn(\App\Models\User::DEMO_EMAILS)])],'phone'=>[$this->user()->hasRole('customer')?'required':'nullable','string','max:30','regex:/^[0-9+() .-]{7,30}$/'],'address'=>['nullable','string','max:500']]; }
}
