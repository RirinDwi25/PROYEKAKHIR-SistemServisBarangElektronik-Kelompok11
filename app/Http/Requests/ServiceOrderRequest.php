<?php
namespace App\Http\Requests;
use App\Models\ServiceOrder;
use Illuminate\Foundation\Http\FormRequest;
class ServiceOrderRequest extends FormRequest {
 public function authorize(): bool { return $this->user()->can('create',ServiceOrder::class); }
 public function rules(): array { return ['device_id'=>['required','integer','exists:electronic_devices,id'],'complaint'=>['required','string','max:3000'],'customer_id'=>['prohibited'],'status'=>['prohibited'],'technician_id'=>['prohibited'],'ticket_number'=>['prohibited'],'received_by'=>['prohibited']]; }
 public function messages(): array { return ['device_id.required'=>'Pilih perangkat.','device_id.exists'=>'Perangkat tidak ditemukan.','complaint.required'=>'Keluhan pelanggan wajib diisi.','complaint.max'=>'Keluhan maksimal 3000 karakter.','prohibited'=>'Atribut ini ditentukan oleh sistem.']; }
}
