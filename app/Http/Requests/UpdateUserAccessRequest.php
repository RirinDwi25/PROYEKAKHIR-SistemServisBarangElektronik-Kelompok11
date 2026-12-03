<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateUserAccessRequest extends FormRequest {
 public function authorize(): bool { return $this->user()->can('update',$this->route('user')); }
 public function rules(): array { return ['is_active'=>['required','boolean'],'role'=>['nullable',Rule::in(['admin','staff','technician'])]]; }
}
