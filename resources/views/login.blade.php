<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk - Bank Sampah</title>
<script src="https://cdn.tailwindcss.com"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>body{font-family:Inter,sans-serif}</style></head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center text-sm">
<form method="POST" action="{{ route('login') }}" x-data="{ tipe: '{{ old('tipe', 'petugas') }}' }" class="bg-white rounded-2xl shadow p-8 w-full max-w-sm space-y-4">
    @csrf
    <input type="hidden" name="tipe" :value="tipe">
    <div class="text-center mb-2"><div class="text-3xl">♻</div><h1 class="font-bold text-lg text-[#066b3a]">Bank Sampah</h1>
        <p class="text-xs text-gray-500" x-text="tipe === 'petugas' ? 'Masuk sebagai petugas' : 'Masuk sebagai nasabah'"></p></div>

    <div class="flex bg-gray-100 rounded-xl p-1 text-xs font-semibold">
        <button type="button" @click="tipe='petugas'" :class="tipe==='petugas' ? 'bg-white shadow text-[#066b3a]' : 'text-gray-500'" class="flex-1 py-2 rounded-lg transition">Petugas</button>
        <button type="button" @click="tipe='nasabah'" :class="tipe==='nasabah' ? 'bg-white shadow text-[#066b3a]' : 'text-gray-500'" class="flex-1 py-2 rounded-lg transition">Nasabah</button>
    </div>

    @error('email')<div class="bg-red-50 text-red-700 text-xs rounded-lg p-2.5">{{ $message }}</div>@enderror
    <div><label class="text-xs text-gray-500">Email</label>
        <input name="email" type="email" value="{{ old('email') }}" required class="w-full mt-1 border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#00a86b]"></div>
    <div><label class="text-xs text-gray-500">Kata Sandi</label>
        <input name="password" type="password" required class="w-full mt-1 border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#00a86b]"></div>
    <label class="flex items-center gap-2 text-xs text-gray-500"><input type="checkbox" name="remember"> Ingat saya</label>
    <button class="w-full bg-[#00a86b] text-white font-semibold rounded-lg py-2.5">Masuk</button>
</form></body></html>
