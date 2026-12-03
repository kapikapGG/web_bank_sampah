@extends('layouts.app')
@section('title', 'Data Master')
@section('content')
@include('master._tabs')
<div x-data="{ open:false, edit:null, f:{nama:'',alamat:'',telepon:'',email:'',aktif:true},
    add(){ this.edit=null; this.f={nama:'',alamat:'',telepon:'',email:'',aktif:true}; this.open=true },
    mod(r){ this.edit=r; this.f={nama:r.nama,alamat:r.alamat,telepon:r.telepon,email:r.user?.email ?? '',aktif:!!r.aktif}; this.open=true } }">
    <div class="flex justify-between mb-4">
        <form><input name="q" value="{{ request('q') }}" placeholder="Cari nasabah..." class="border rounded-lg px-3 py-2 text-xs bg-white w-60"></form>
        <button @click="add()" class="bg-brand text-white rounded-lg px-4 py-2 text-xs font-semibold">+ Tambah Nasabah</button>
    </div>
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-xs"><thead class="bg-gray-50 text-gray-500"><tr><th class="text-left p-3 pl-5">Kode</th><th class="text-left p-3">Nama</th><th class="text-left p-3">Alamat</th><th class="text-left p-3">Telepon</th><th class="p-3">Status</th><th class="p-3">Aksi</th></tr></thead>
        <tbody>@foreach ($items as $i)
            <tr class="border-t"><td class="p-3 pl-5 font-mono">{{ $i->kode }}</td><td class="p-3 font-medium">{{ $i->nama }}@if ($i->user)<div class="text-[10px] text-gray-400 font-normal">{{ $i->user->email }}</div>@endif</td><td class="p-3">{{ $i->alamat }}</td><td class="p-3">{{ $i->telepon }}</td>
                <td class="p-3 text-center"><span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold {{ $i->aktif ? 'bg-brand-light text-brand-dark' : 'bg-gray-100 text-gray-500' }}">{{ $i->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td class="p-3 text-center whitespace-nowrap"><button @click='mod(@json($i))' class="px-1">✎</button>
                    <form method="POST" action="{{ route('customer.destroy', $i) }}" class="inline" onsubmit="return confirm('Hapus nasabah ini?')">@csrf @method('DELETE')<button class="px-1 text-gray-400 hover:text-red-500">🗑</button></form></td></tr>
        @endforeach</tbody></table>
    </div>
    <div x-show="open" x-cloak class="fixed inset-0 bg-black/40 flex items-center justify-center z-30">
        <form method="POST" :action="edit ? '{{ url('master/nasabah') }}/' + edit.id : '{{ route('customer.store') }}'" @click.outside="open=false" class="bg-white rounded-xl p-6 w-96 space-y-3 text-xs">
            @csrf <template x-if="edit"><input type="hidden" name="_method" value="PUT"></template>
            <h3 class="font-bold text-sm" x-text="edit ? 'Ubah Nasabah' : 'Tambah Nasabah'"></h3>
            <input name="nama" x-model="f.nama" placeholder="Nama lengkap" required class="w-full border rounded-lg px-3 py-2">
            <input name="alamat" x-model="f.alamat" placeholder="Alamat" class="w-full border rounded-lg px-3 py-2">
            <input name="telepon" x-model="f.telepon" placeholder="No. Telepon" class="w-full border rounded-lg px-3 py-2">
            <div class="border-t pt-3 text-gray-500">Akun login nasabah (opsional)</div>
            <input name="email" type="email" x-model="f.email" placeholder="Email login" class="w-full border rounded-lg px-3 py-2">
            <input name="password" type="password" placeholder="Kata sandi (min. 6, kosongkan jika tidak diubah)" class="w-full border rounded-lg px-3 py-2">
            <label class="flex gap-2 items-center" x-show="edit"><input type="checkbox" name="aktif" value="1" x-model="f.aktif"> Aktif</label>
            <div class="flex gap-2 justify-end"><button type="button" @click="open=false" class="border rounded-lg px-4 py-2">Batal</button><button class="bg-brand text-white rounded-lg px-4 py-2 font-semibold">Simpan</button></div>
        </form>
    </div>
</div>
@endsection
