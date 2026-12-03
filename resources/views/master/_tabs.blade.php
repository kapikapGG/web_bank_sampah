@php $tabs = ['master.sampah' => 'Data Jenis Sampah', 'master.nasabah' => 'Data Nasabah', 'master.petugas' => 'Data Petugas']; @endphp
<div class="bg-white rounded-xl p-1.5 shadow-sm flex mb-5 text-xs font-semibold">
    @foreach ($tabs as $r => $l)
        <a href="{{ route($r) }}" class="flex-1 text-center py-2.5 rounded-lg {{ request()->routeIs($r) ? 'bg-emerald-50 border border-emerald-200 text-brand-dark' : 'text-gray-500' }}">{{ $l }}</a>
    @endforeach
</div>
