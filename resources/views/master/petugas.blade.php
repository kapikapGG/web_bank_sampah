@extends('layouts.app')
@section('title', 'Data Master')
@section('content')
@include('master._tabs')
<div x-data="{ open:false }">
    <div class="flex justify-end mb-4">
        @if (auth()->user()->role === 'admin')<button @click="open=true" class="bg-brand text-white rounded-lg px-4 py-2 text-xs font-semibold">+ Tambah Petugas</button>@endif
    </div>
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-xs"><thead class="bg-gray-50 text-gray-500"><tr><th class="text-left p-3 pl-5">ID</th><th class="text-left p-3">Nama</th><th class="text-left p-3">Email</th><th class="text-left p-3">Telepon</th><th class="text-left p-3">Role</th><th class="p-3">Aksi</th></tr></thead>
        <tbody>@foreach ($items as $i)
            <tr class="border-t"><td class="p-3 pl-5 font-mono">{{ $i->kode }}</td><td class="p-3 font-medium">{{ $i->name }}</td><td class="p-3">{{ $i->email }}</td><td class="p-3">{{ $i->phone }}</td>
                <td class="p-3">{{ $i->role === 'admin' ? 'Administrator Operasional' : 'Petugas' }}</td>
                <td class="p-3 text-center">@if (auth()->user()->role === 'admin' && $i->id !== auth()->id())
                    <form method="POST" action="{{ route('petugas.destroy', $i) }}" onsubmit="return confirm('Hapus petugas ini?')">@csrf @method('DELETE')<button class="text-gray-400 hover:text-red-500">🗑</button></form>@endif</td></tr>
        @endforeach</tbody></table>
    </div>
    <div x-show="open" x-cloak class="fixed inset-0 bg-black/40 flex items-center justify-center z-30">
        <form method="POST" action="{{ route('petugas.store') }}" @click.outside="open=false" class="bg-white rounded-xl p-6 w-96 space-y-3 text-xs">
            @csrf <h3 class="font-bold text-sm">Tambah Petugas</h3>
            <input name="name" placeholder="Nama lengkap" required class="w-full border rounded-lg px-3 py-2">
            <input name="email" type="email" placeholder="Email" required class="w-full border rounded-lg px-3 py-2">
            <input name="phone" placeholder="No. Telepon" class="w-full border rounded-lg px-3 py-2">
            <select name="role" class="w-full border rounded-lg px-3 py-2"><option value="petugas">Petugas</option><option value="admin">Administrator Operasional</option></select>
            <input name="password" type="password" placeholder="Kata sandi (min. 6)" required class="w-full border rounded-lg px-3 py-2">
            <div class="flex gap-2 justify-end"><button type="button" @click="open=false" class="border rounded-lg px-4 py-2">Batal</button><button class="bg-brand text-white rounded-lg px-4 py-2 font-semibold">Simpan</button></div>
        </form>
    </div>
</div>
@endsection
