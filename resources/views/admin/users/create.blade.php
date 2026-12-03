@extends('layouts.internal')
@section('title','Tambah pengguna')
@section('content')
<div class="max-w-2xl"><a class="text-royal text-sm font-semibold" href="{{ route('admin.users.index') }}">Kembali ke pengguna</a><h1 class="text-2xl font-extrabold mt-3 mb-6">Tambah pengguna internal</h1><x-card><x-form :action="route('admin.users.store')" class="space-y-4"><x-input name="name" label="Nama" required/><x-input name="email" label="Email" type="email" required/><x-select name="role" label="Role" :options="['staff'=>'Staff','technician'=>'Technician','admin'=>'Admin']" required/><x-input name="password" label="Password awal (minimal 8 karakter)" type="password" required autocomplete="new-password"/><x-input name="password_confirmation" label="Konfirmasi password" type="password" required autocomplete="new-password"/><x-button>Buat akun</x-button></x-form></x-card></div>
@endsection
