@extends('layouts.app')
@section('title', 'Profil Petugas')
@section('content')
<div class="max-w-4xl space-y-5">
    <div class="bg-white rounded-xl p-6 shadow-sm flex items-center gap-5">
        <div class="w-16 h-16 rounded-full bg-brand-light border border-emerald-300 text-brand-dark text-2xl font-bold flex items-center justify-center">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
        <div><h2 class="font-bold text-base">{{ $user->name }}</h2>
            <div class="text-[11px] text-gray-500">ID: {{ $user->kode }} | Role: <span class="text-brand-dark font-semibold">{{ ['admin' => 'Administrator Operasional', 'petugas' => 'Petugas', 'nasabah' => 'Nasabah'][$user->role] }}</span></div>
            <div class="flex gap-2 mt-2 text-[11px]"><span class="bg-gray-100 rounded-full px-3 py-1">✉ {{ $user->email }}</span><span class="bg-gray-100 rounded-full px-3 py-1">☎ {{ $user->phone }}</span></div></div>
    </div>
    <div class="grid grid-cols-2 gap-5 text-xs">
        <form method="POST" action="{{ route('profile.update') }}" class="bg-white rounded-xl p-5 shadow-sm space-y-3">@csrf @method('PUT')
            <h3 class="font-bold border-b pb-3">Informasi Akun</h3>
            <div><label class="text-gray-500">Nama Lengkap</label><input name="name" value="{{ old('name', $user->name) }}" class="w-full mt-1 border rounded-lg px-3 py-2"></div>
            <div><label class="text-gray-500">Email</label><input name="email" type="email" value="{{ old('email', $user->email) }}" class="w-full mt-1 border rounded-lg px-3 py-2"></div>
            <div><label class="text-gray-500">No. Telepon / Whatsapp</label><input name="phone" value="{{ old('phone', $user->phone) }}" class="w-full mt-1 border rounded-lg px-3 py-2"></div>
            <button class="w-full bg-brand text-white font-semibold rounded-lg py-2.5">Simpan Perubahan</button>
        </form>
        <form method="POST" action="{{ route('profile.password') }}" class="bg-white rounded-xl p-5 shadow-sm space-y-3">@csrf @method('PUT')
            <h3 class="font-bold border-b pb-3">Keamanan Kata Sandi</h3>
            <div><label class="text-gray-500">Kata Sandi Saat Ini</label><input name="current_password" type="password" class="w-full mt-1 border rounded-lg px-3 py-2"></div>
            <div><label class="text-gray-500">Kata Sandi Baru</label><input name="password" type="password" placeholder="Masukkan password baru" class="w-full mt-1 border rounded-lg px-3 py-2"></div>
            <div><label class="text-gray-500">Konfirmasi Kata Sandi Baru</label><input name="password_confirmation" type="password" placeholder="Ulangi password baru" class="w-full mt-1 border rounded-lg px-3 py-2"></div>
            <button class="w-full bg-gray-800 text-white font-semibold rounded-lg py-2.5">Ubah Kata Sandi</button>
        </form>
    </div>
</div>
@endsection
