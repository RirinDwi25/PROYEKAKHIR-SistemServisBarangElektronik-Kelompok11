<?php
namespace App\Http\Requests\Api;
use Illuminate\Foundation\Http\FormRequest;
class OrderStatusRequest extends FormRequest {
 public function authorize(): bool { return $this->user()->can('view',$this->route('order')); }
 public function rules(): array { return ['action'=>'required|in:receive,begin_diagnosis,start,progress,complete,cancel','notes'=>'required_if:action,progress,complete,cancel|nullable|string|max:2000','status'=>'missing','amount'=>'missing','stock'=>'missing','customer_id'=>'missing','technician_id'=>'missing','verified_by'=>'missing']; }
 public function messages(): array { return ['action.in'=>'Gunakan aksi workflow yang tersedia.','notes.required_if'=>'Catatan wajib diisi untuk tindakan ini.','status.missing'=>'Status tidak dapat ditetapkan langsung.']; }
}
