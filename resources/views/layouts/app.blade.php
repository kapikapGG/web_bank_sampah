<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Bank Sampah</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        brand: { DEFAULT: '#16a34a', dark: '#15803d', light: '#dcfce7' }
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <style>[x-cloak]{display:none!important} @media print{.no-print{display:none!important} main{padding:0!important} .ml-56{margin-left:0!important}}</style>
</head>
<body class="bg-gray-100 font-sans text-gray-800 text-sm">
@php
    $isNasabah = auth()->user()->role === 'nasabah';
    $menu = $isNasabah ? [
        ['nasabah.dashboard', 'Dashboard', 'nasabah.dashboard', '▣'],
        ['nasabah.riwayat', 'Riwayat Tabungan', 'nasabah.riwayat*', '↺'],
        ['profile', 'Profil', 'profile*', '☺'],
    ] : [
        ['dashboard', 'Dashboard', 'dashboard', '▣'],
        ['transactions.create', 'Input Setoran', 'transactions.create', '🛒'],
        ['withdrawals.index', 'Tarik Saldo', 'withdrawals.*', '💸'],
        ['transactions.index', 'Riwayat Setoran', 'transactions.index', '↺'],
        ['master', 'Data Master', 'master*', '☰'],
        ['reports', 'Laporan', 'reports', '▤'],
        ['profile', 'Profil', 'profile*', '☺'],
    ];
    $inMaster = request()->routeIs('master*', 'waste.*', 'customer.*', 'petugas.*');
@endphp
<div class="flex min-h-screen">
    <aside class="no-print w-56 bg-brand-dark text-white flex flex-col p-4 fixed inset-y-0">
        <div class="flex items-center gap-2 mb-8 px-2 pt-2">
            <div class="w-8 h-8 rounded-lg bg-white/15 border border-white/30 flex items-center justify-center">♻</div>
            <span class="font-bold text-base">Bank Sampah</span>
        </div>
        <nav class="space-y-1 flex-1">
            @foreach ($menu as [$route, $label, $pattern, $icon])
                @php $active = $pattern === 'master*' ? $inMaster : request()->routeIs($pattern); @endphp
                <a href="{{ route($route) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-medium {{ $active ? 'bg-white/20 font-semibold' : 'hover:bg-white/10' }}">
                    <span class="w-4 text-center">{{ $icon }}</span>{{ $label }}
                </a>
            @endforeach
        </nav>
        <form method="POST" action="{{ route('logout') }}">@csrf
            <button class="w-full border border-white/30 rounded-lg py-2 text-xs font-medium hover:bg-white/10">⇦ Keluar</button>
        </form>
    </aside>
    <div class="flex-1 ml-56">
        <header class="no-print bg-white h-14 px-8 flex items-center justify-between sticky top-0 z-10 shadow-sm">
            <h1 class="font-bold text-base">@yield('title')</h1>
            <div class="flex items-center gap-2 border-l pl-4">
                <span class="w-7 h-7 rounded-full bg-brand-light text-brand-dark font-bold text-xs flex items-center justify-center">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                <span class="text-xs font-medium">{{ auth()->user()->name }}</span>
            </div>
        </header>
        <main class="p-8">
            @if (session('success'))
                <div x-data="{s:true}" x-show="s" x-init="setTimeout(()=>s=false,3500)" class="mb-4 rounded-lg bg-brand-light text-brand-dark px-4 py-2.5 text-xs font-medium">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 text-red-700 px-4 py-2.5 text-xs">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>