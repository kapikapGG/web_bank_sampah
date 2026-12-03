@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
@php
    $badge = fn ($p) => $p === null ? '' : ($p >= 0 ? '<span class="text-[10px] text-emerald-600">↑ +' . $p . '% dibanding bulan lalu</span>' : '<span class="text-[10px] text-red-500">↓ ' . $p . '% dibanding bulan lalu</span>');
@endphp
<div class="grid grid-cols-4 gap-5 mb-5">
    <div class="bg-white rounded-xl p-4 shadow-sm"><div class="text-[11px] text-gray-400">Total Sampah Terkumpul</div><div class="text-xl font-bold mt-1">{{ number_format($berat, 1, ',', '.') }} kg</div>{!! $badge($pctBerat) !!}</div>
    <div class="bg-white rounded-xl p-4 shadow-sm"><div class="text-[11px] text-gray-400">Total Nominal Penyetoran</div><div class="text-xl font-bold mt-1">Rp {{ number_format($nominal, 0, ',', '.') }}</div>{!! $badge($pctNominal) !!}</div>
    <div class="bg-white rounded-xl p-4 shadow-sm"><div class="text-[11px] text-gray-400">Jumlah Transaksi</div><div class="text-xl font-bold mt-1">{{ $jumlah }} Transaksi</div></div>
    <div class="bg-white rounded-xl p-4 shadow-sm"><div class="text-[11px] text-gray-400">Nasabah Teraktif</div><div class="text-xl font-bold mt-1">{{ $top && $top->transactions_count ? $top->nama : '-' }}</div>
        @if ($top && $top->transactions_count)<span class="text-[10px] text-red-400">{{ $top->transactions_count }} kali setor</span>@endif</div>
</div>
<form method="GET" class="no-print bg-white rounded-xl p-4 shadow-sm flex items-center gap-3 mb-5 text-xs">
    <span class="font-semibold">Filter Laporan:</span>
    <select name="bulan" onchange="this.form.submit()" class="border rounded-lg px-3 py-2">@foreach ($options as $v => $l)<option value="{{ $v }}" {{ $bulan->format('Y-m') == $v ? 'selected' : '' }}>{{ $l }}</option>@endforeach</select>
    <select name="kategori" onchange="this.form.submit()" class="border rounded-lg px-3 py-2"><option value="">Semua Kategori Sampah</option>@foreach (['Plastik','Kertas','Logam','Lainnya'] as $k)<option {{ $kategori == $k ? 'selected' : '' }}>{{ $k }}</option>@endforeach</select>
    <button type="button" onclick="window.print()" class="ml-auto bg-brand text-white font-semibold rounded-lg px-4 py-2">🖨 Cetak Laporan PDF</button>
</form>
<div class="bg-white rounded-xl p-5 shadow-sm"><h3 class="font-bold text-xs mb-3">Rekapitulasi Berat Sampah Bulanan (kg)</h3><div class="h-72"><canvas id="line"></canvas></div></div>
@endsection
@push('scripts')
<script>
new Chart(document.getElementById('line'), { type: 'line',
    data: { labels: @json($labels), datasets: [{ data: @json($values), borderColor: '#1f8a5f', backgroundColor: 'rgba(31,138,95,.12)', fill: true, tension: .4, pointRadius: 3 }] },
    options: { maintainAspectRatio: false, plugins: { legend: { display: false } } } });
</script>
@endpush
