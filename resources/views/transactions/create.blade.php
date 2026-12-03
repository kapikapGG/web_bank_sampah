@extends('layouts.app')
@section('title', 'Input Transaksi')
@section('content')
<form method="POST" action="{{ route('transactions.store') }}" x-data="trx()" class="grid grid-cols-3 gap-6 items-start">
@csrf
<div class="col-span-2 space-y-5">
    <section class="bg-white rounded-xl p-5 shadow-sm">
        <h3 class="font-bold text-xs border-b pb-3 mb-4">1. Data Transaksi</h3>
        <div class="grid grid-cols-3 gap-4 text-xs">
            <div><label class="text-gray-500">No. Transaksi</label><input readonly value="{{ $noTransaksi }} (otomatis)" class="w-full mt-1 border rounded-lg px-3 py-2 bg-gray-50 text-gray-500"></div>
            <div><label class="text-gray-500">Tanggal</label><input type="date" name="tanggal" value="{{ now()->toDateString() }}" class="w-full mt-1 border rounded-lg px-3 py-2"></div>
            <div><label class="text-gray-500">Petugas</label><input readonly value="{{ auth()->user()->name }} (otomatis)" class="w-full mt-1 border rounded-lg px-3 py-2 bg-gray-50 text-gray-500"></div>
        </div>
    </section>

    <section class="bg-white rounded-xl p-5 shadow-sm">
        <h3 class="font-bold text-xs border-b pb-3 mb-4">2. Data Nasabah</h3>
        <div class="flex gap-3 relative text-xs">
            <div class="flex-1 relative">
                <label class="text-gray-500">Cari Nasabah</label>
                <input type="text" x-model="query" @input.debounce.250ms="search()" placeholder="Ketik nama nasabah..." class="w-full mt-1 border rounded-lg px-3 py-2">
                <ul x-show="results.length" x-cloak @click.outside="results=[]" class="absolute z-20 bg-white border rounded-lg shadow w-full mt-1">
                    <template x-for="c in results" :key="c.id">
                        <li @click="pick(c)" class="px-3 py-2 hover:bg-gray-50 cursor-pointer" x-text="c.nama + ' — ' + (c.alamat ?? '')"></li>
                    </template>
                </ul>
            </div>
            <button type="button" @click="modal=true" class="self-end border border-brand text-brand-dark font-semibold rounded-lg px-4 py-2">+ Nasabah baru</button>
        </div>
        <input type="hidden" name="customer_id" :value="customer?.id">
        <div x-show="customer" x-cloak class="mt-3 bg-emerald-50 border border-emerald-200 rounded-lg px-3 py-2.5 text-xs flex justify-between">
            <span><b x-text="customer?.nama"></b> | <span x-text="customer?.alamat"></span> | <span x-text="customer?.telepon"></span></span>
            <span class="bg-brand-light text-brand-dark rounded px-2 font-semibold">Aktif</span>
        </div>
    </section>

    <section class="bg-white rounded-xl p-5 shadow-sm">
        <h3 class="font-bold text-xs border-b pb-3 mb-4">3. Item Sampah</h3>
        <table class="w-full text-xs">
            <thead class="text-gray-500"><tr><th class="text-left w-8">No</th><th class="text-left">Jenis Sampah</th><th class="text-left">Harga / kg</th><th class="text-left">Berat (kg)</th><th class="text-right">Subtotal</th><th></th></tr></thead>
            <tbody>
            <template x-for="(it, i) in items" :key="i">
                <tr class="border-t">
                    <td class="py-2" x-text="i+1"></td>
                    <td><select :name="`items[${i}][waste_type_id]`" x-model="it.id" class="border rounded-lg px-2 py-1.5 w-44">
                        <option value="">Pilih jenis...</option>
                        <template x-for="w in available(it.id)" :key="w.id"><option :value="w.id" x-text="w.nama" :selected="w.id == it.id"></option></template>
                    </select></td>
                    <td x-text="'Rp ' + fmt(price(it.id))"></td>
                    <td><input type="number" step="0.01" min="0" :name="`items[${i}][berat]`" x-model.number="it.berat" class="border rounded-lg px-2 py-1.5 w-24 text-right"></td>
                    <td class="text-right font-medium" x-text="'Rp ' + fmt(price(it.id) * (it.berat||0))"></td>
                    <td class="text-right"><button type="button" @click="items.splice(i,1)" class="text-gray-400 hover:text-red-500 px-2">✕</button></td>
                </tr>
            </template>
            </tbody>
        </table>
        <button type="button" @click="items.push({id:'',berat:''})" class="mt-3 border border-dashed border-brand text-brand-dark rounded-full px-4 py-1.5 text-xs font-medium">+ Tambah Item</button>
        <p class="text-[11px] text-gray-400 mt-3">Subtotal = berat x harga/kg dan total dihitung otomatis. Jenis sampah yang sudah dipilih tidak muncul lagi di baris lain.</p>
    </section>
</div>

<aside class="bg-white rounded-xl p-5 shadow-sm sticky top-20">
    <h3 class="font-bold text-sm mb-4">Ringkasan</h3>
    <dl class="space-y-2 text-xs">
        <div class="flex justify-between"><dt class="text-gray-500">Nasabah</dt><dd class="font-bold" x-text="customer?.nama ?? '-'"></dd></div>
        <div class="flex justify-between"><dt class="text-gray-500">Jumlah item</dt><dd class="font-bold" x-text="items.filter(i=>i.id).length"></dd></div>
        <div class="flex justify-between"><dt class="text-gray-500">Total berat</dt><dd class="font-bold" x-text="fmt(totalBerat, 1) + ' kg'"></dd></div>
    </dl>
    <div class="border-t mt-4 pt-4"><div class="text-[11px] text-gray-500">Total rupiah</div>
        <div class="text-2xl font-bold text-brand" x-text="'Rp ' + fmt(total)"></div></div>
    <button class="w-full mt-4 bg-brand text-white font-semibold rounded-lg py-2.5 text-xs">Simpan Transaksi</button>
    <button type="button" @click="reset()" class="w-full mt-2 border rounded-lg py-2.5 text-xs font-medium">Reset</button>
</aside>

<div x-show="modal" x-cloak class="fixed inset-0 bg-black/40 flex items-center justify-center z-30">
    <div class="bg-white rounded-xl p-6 w-96 space-y-3 text-xs" @click.outside="modal=false">
        <h3 class="font-bold text-sm">Nasabah Baru</h3>
        <input x-model="nb.nama" placeholder="Nama lengkap" class="w-full border rounded-lg px-3 py-2">
        <input x-model="nb.alamat" placeholder="Alamat" class="w-full border rounded-lg px-3 py-2">
        <input x-model="nb.telepon" placeholder="No. Telepon / WhatsApp" class="w-full border rounded-lg px-3 py-2">
        <div class="flex gap-2 justify-end"><button type="button" @click="modal=false" class="border rounded-lg px-4 py-2">Batal</button>
            <button type="button" @click="saveNew()" class="bg-brand text-white rounded-lg px-4 py-2 font-semibold">Simpan</button></div>
    </div>
</div>
</form>
@endsection
@push('scripts')
<script>
function trx() {
    const wastes = @json($wastes);
    return {
        wastes, query: '', results: [], customer: null, modal: false, nb: { nama: '', alamat: '', telepon: '' },
        items: [{ id: '', berat: '' }],
        fmt: (n, d = 0) => Number(n || 0).toLocaleString('id-ID', { minimumFractionDigits: d, maximumFractionDigits: d }),
        price(id) { return this.wastes.find(w => w.id == id)?.harga ?? 0; },
        available(current) { const used = this.items.map(i => String(i.id)).filter(Boolean); return this.wastes.filter(w => w.id == current || !used.includes(String(w.id))); },
        get total() { return this.items.reduce((s, i) => s + this.price(i.id) * (i.berat || 0), 0); },
        get totalBerat() { return this.items.reduce((s, i) => s + (i.id ? (i.berat || 0) : 0), 0); },
        async search() {
            if (this.query.length < 2) return this.results = [];
            this.results = await (await fetch(`{{ route('customers.search') }}?q=` + encodeURIComponent(this.query))).json();
        },
        pick(c) { this.customer = c; this.query = c.nama; this.results = []; },
        async saveNew() {
            const r = await fetch(`{{ route('customers.quick') }}`, { method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                body: JSON.stringify(this.nb) });
            if (!r.ok) return alert('Nama nasabah wajib diisi.');
            this.pick(await r.json()); this.modal = false; this.nb = { nama: '', alamat: '', telepon: '' };
        },
        reset() { this.customer = null; this.query = ''; this.items = [{ id: '', berat: '' }]; }
    }
}
</script>
@endpush
