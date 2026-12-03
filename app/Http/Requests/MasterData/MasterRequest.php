<?php
namespace App\Http\Requests\MasterData;
use Illuminate\Foundation\Http\FormRequest;
abstract class MasterRequest extends FormRequest {
 public function messages(): array { return [
  'required'=>':attribute wajib diisi.', 'string'=>':attribute harus berupa teks.', 'max'=>':attribute melebihi batas yang diizinkan.',
  'unique'=>':attribute sudah digunakan.', 'exists'=>':attribute tidak ditemukan.', 'integer'=>':attribute tidak valid.',
  'missing'=>':attribute tidak boleh dikirim atau diubah melalui formulir ini.', 'regex'=>':attribute memiliki format yang tidak valid.',
  'boolean'=>':attribute harus aktif atau nonaktif.', 'numeric'=>':attribute harus berupa angka.', 'min'=>':attribute tidak boleh kurang dari :min.',
 ]; }
 public function attributes(): array { return ['name'=>'nama','phone'=>'nomor telepon','address'=>'alamat','description'=>'deskripsi','customer_id'=>'pemilik','category_id'=>'kategori','user_id'=>'akun pengguna','brand'=>'merek','model'=>'model perangkat','serial_number'=>'nomor seri','price'=>'harga','is_active'=>'status']; }
}
