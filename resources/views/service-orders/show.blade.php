@extends(auth()->user()->hasRole('customer')?'layouts.customer':'layouts.internal')
@section('title','Detail Servis')
@section('content')
<a href="{{ auth()->user()->hasRole('customer') ? route('customer.dashboard') : route('orders.index') }}" class="text-[#2563EB] text-sm font-semibold hover:underline">← Kembali</a>
<div class="flex flex-wrap justify-between items-start gap-3 mt-3 mb-6">
    <div>
        <div class="flex items-center gap-2">
            <span class="rounded bg-blue-50 px-2.5 py-0.5 text-xs font-extrabold text-[#2563EB]">ID Servis: #{{ $order->id }}</span>
            <span class="text-xs uppercase tracking-widest text-slate-400 font-bold">Detail Transaksi</span>
        </div>
        <h1 class="text-xl sm:text-2xl font-extrabold text-[#1E293B] break-all mt-1.5">{{ $order->ticket_number }}</h1>
        <p class="text-slate-500 mt-1">{{ $order->device->brand }} {{ $order->device->model }} · {{ $order->device->category->name }}</p>
    </div>
    <x-service-status :status="$order->status"/>
</div>

@if($secret)
    <div class="mb-5">
        <x-alert>
            <p class="font-semibold">Antrean berhasil dibuat dengan ID Servis #{{ $order->id }}. Simpan kode tracking ini sekarang (hanya ditampilkan sekali):</p>
            <p class="mt-2 break-all font-mono select-all">{{ $secret }}</p>
        </x-alert>
    </div>
@endif

<div class="grid lg:grid-cols-3 gap-5 items-start">
    <div class="lg:col-span-2 space-y-5">
        <x-card>
            <h2 class="text-lg font-bold mb-4">Informasi Perangkat dan Keluhan</h2>
            <dl class="grid sm:grid-cols-2 gap-4 text-sm">
                <div><dt class="text-slate-500">Pelanggan</dt><dd class="font-semibold">{{ $order->customer->name }} ({{ $order->customer->user_id ? 'Terdaftar' : 'Walk-in' }})</dd></div>
                <div><dt class="text-slate-500">Teknisi</dt><dd>{{ $order->technician?->name ?? 'Belum ditugaskan' }}</dd></div>
                <div><dt class="text-slate-500">Penerimaan Staff</dt><dd>{{ $order->received_at?->format('d/m/Y H:i') ?? 'Belum diterima' }}</dd></div>
                <div><dt class="text-slate-500">Selesai</dt><dd>{{ $order->completed_at?->format('d/m/Y H:i') ?? 'Belum selesai' }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-slate-500">Keluhan</dt><dd class="whitespace-pre-wrap break-words mt-1">{{ $order->complaint }}</dd></div>
            </dl>
        </x-card>

        @if($order->status==='pending')
            @can('receive',$order)
                <x-card><h2 class="font-bold mb-2">Terima Barang</h2><p class="text-sm text-slate-500 mb-3">Konfirmasi setelah perangkat fisik diterima.</p><x-form :action="route('orders.receive',$order)"><x-button>Konfirmasi Penerimaan</x-button></x-form></x-card>
            @endcan
        @endif

        @if($canAssign)
            <x-card><h2 class="font-bold mb-3">Penugasan Teknisi</h2><x-form :action="route('orders.assign',$order)" class="space-y-3"><x-select name="technician_id" label="Teknisi aktif" :options="[''=>'Pilih teknisi']+$technicians" :value="$order->technician_id" required/><x-button :disabled="!$technicians">Simpan Penugasan</x-button></x-form></x-card>
        @endif

        <x-card>
            <h2 class="text-lg font-bold mb-3">Diagnosis Teknisi</h2>
            @forelse($order->diagnostics->sortByDesc('id') as $diagnostic)
                <div class="border-b border-slate-100 py-3 last:border-b-0">
                    <p class="text-xs text-slate-500">{{ $diagnostic->technician->name }} · {{ $diagnostic->created_at->format('d/m/Y H:i') }}</p>
                    <p class="font-medium whitespace-pre-wrap break-words mt-1">{{ $diagnostic->diagnosis }}</p>
                    @if($diagnostic->recommendation)<p class="text-sm text-slate-600 whitespace-pre-wrap mt-1">Rekomendasi: {{ $diagnostic->recommendation }}</p>@endif
                </div>
            @empty
                <p class="text-slate-500 text-sm">Belum ada diagnosis.</p>
            @endforelse
            @can('work',$order)
                @if($order->status==='received')<x-form :action="route('orders.begin-diagnosis',$order)" class="mt-3"><x-button>Mulai Diagnosis</x-button></x-form>@endif
                @if($order->status==='diagnosing')<x-form :action="route('orders.diagnose',$order)" class="space-y-3 mt-4"><x-textarea name="diagnosis" label="Hasil diagnosis" required maxlength="3000"/><x-textarea name="recommendation" label="Rekomendasi" maxlength="3000"/><x-button>Simpan Diagnosis</x-button></x-form>@endif
            @endcan
        </x-card>

        <x-card>
            <div class="flex flex-wrap justify-between items-center gap-3 mb-3">
                <h2 class="text-lg font-bold">Estimasi Pengerjaan & Biaya</h2>
                @if($canEstimate)<x-button :href="route('orders.estimate.form',$order)">{{ $latest?'Ajukan Revisi':'Buat Estimasi' }}</x-button>@endif
            </div>
            @forelse($order->estimates->sortByDesc('version') as $estimate)
                <div class="rounded-lg border border-[#E2E8F0] p-4 mb-3">
                    <div class="flex flex-wrap justify-between gap-2">
                        <p class="font-bold">Versi {{ $estimate->version }} @if($latest->id===$estimate->id)<span class="text-xs text-[#2563EB]">Terbaru</span>@endif</p>
                        <x-badge :tone="match($estimate->approval_status){'approved'=>'success','rejected'=>'danger','pending'=>'warning',default=>'neutral'}">{{ match($estimate->approval_status){'approved'=>'Disetujui','rejected'=>'Ditolak','pending'=>'Menunggu','superseded'=>'Digantikan',default=>$estimate->approval_status} }}</x-badge>
                    </div>
                    <div class="overflow-x-auto mt-3">
                        <table class="w-full text-sm">
                            <thead class="bg-[#F8FAFC] text-slate-600"><tr><th class="text-left p-2">Rincian</th><th class="text-right p-2">Qty</th><th class="text-right p-2">Harga</th><th class="text-right p-2">Subtotal</th></tr></thead>
                            <tbody>@foreach($estimate->items as $item)<tr class="border-b border-slate-100"><td class="p-2">{{ $item->description }}</td><td class="text-right p-2">{{ $item->quantity }}</td><td class="text-right p-2">Rp{{ number_format((float)$item->unit_price,0,',','.') }}</td><td class="text-right p-2">Rp{{ number_format((float)$item->subtotal,0,',','.') }}</td></tr>@endforeach</tbody>
                        </table>
                    </div>
                    <p class="text-right font-bold mt-3">Total Rp{{ number_format((float)$estimate->total_amount,0,',','.') }}</p>
                    @if($estimate->approval_notes)<p class="text-sm text-slate-600 mt-3 whitespace-pre-wrap break-words">{{ $estimate->approval_notes }} @if($estimate->approved_at) · {{ $estimate->approved_at->format('d/m/Y H:i') }}@endif</p>@endif
                </div>
            @empty
                <p class="text-slate-500 text-sm">Belum ada estimasi.</p>
            @endforelse
            @if($order->status==='awaiting_approval' && $latest?->approval_status==='pending')
                @can('decide',$order)
                    <x-form :action="route('orders.decide',$order)" class="space-y-3 mt-4">
                        <input type="hidden" name="estimate_id" value="{{ $latest->id }}">
                        <p class="text-sm text-slate-500">Keputusan berlaku untuk versi {{ $latest->version }} saja.</p>
                        <x-textarea name="notes" label="Catatan (wajib untuk walk-in atau penolakan)" maxlength="2000"/>
                        <div class="flex gap-3 flex-wrap"><x-button name="decision" value="approve">Setujui Estimasi</x-button><x-button name="decision" value="reject" variant="danger">Tolak Estimasi</x-button></div>
                    </x-form>
                @endcan
            @endif
        </x-card>

        @if(!auth()->user()->hasRole('customer'))
            @include('service-orders.inventory')
            @can('work',$order)
                @if($order->status==='approved')<x-card><h2 class="font-bold mb-3">Pengerjaan</h2><x-form :action="route('orders.start',$order)"><x-button>Mulai / Lanjutkan Perbaikan</x-button></x-form></x-card>@endif
                @if($order->status==='in_progress')<x-card><h2 class="font-bold mb-3">Catat Progres</h2><x-form :action="route('orders.progress',$order)" class="space-y-3"><x-textarea name="notes" label="Perkembangan pengerjaan" required maxlength="2000"/><x-button>Simpan Progres</x-button></x-form><div class="border-t border-[#E2E8F0] mt-5 pt-5"><h3 class="font-bold mb-3">Selesaikan Servis</h3><x-form :action="route('orders.complete',$order)" class="space-y-3"><label class="block text-sm font-semibold" for="completion_notes">Hasil pengecekan akhir</label><textarea id="completion_notes" name="notes" class="w-full rounded-lg border-slate-300" required maxlength="2000"></textarea><x-button>Tandai Selesai</x-button></x-form></div></x-card>@endif
            @endcan
            @can('viewPayment',$order) @if($order->payment || $order->status==='completed')<x-card><h2 class="font-bold mb-2">Pembayaran dan Invoice</h2><p class="text-sm text-slate-500 mb-3">{{ $order->payment?->status??'Tagihan belum dibuat' }} · Penyerahan hanya setelah lunas.</p><x-button :href="route('payments.show',$order)">Buka Tagihan</x-button></x-card>@endif @endcan
            @if($canCancel)<x-card><h2 class="font-bold text-red-700 mb-3">Pembatalan</h2><p class="text-sm text-slate-500 mb-3">Hanya sebelum perbaikan dimulai. Histori tetap tersimpan.</p><x-form :action="route('orders.cancel',$order)" class="space-y-3"><label class="block text-sm font-semibold" for="cancel_notes">Alasan pembatalan</label><textarea id="cancel_notes" name="notes" class="w-full rounded-lg border-slate-300" required maxlength="2000"></textarea><x-button variant="danger">Batalkan Servis</x-button></x-form></x-card>@endif
        @endif
    </div>

    <aside class="space-y-5">
        <x-card>
            <h2 class="text-lg font-bold mb-4">Timeline Progres</h2>
            <ol class="border-l-2 border-[#E2E8F0] ml-2 space-y-5">
                @forelse($order->statusHistories->sortByDesc('id') as $history)
                    <li class="relative pl-5">
                        <span class="absolute -left-[6px] top-1.5 rounded-full w-2.5 h-2.5 bg-[#2563EB] ring-4 ring-white"></span>
                        <x-service-status :status="$history->new_status"/>
                        <p class="text-xs text-slate-500 mt-1">{{ $history->created_at->format('d/m/Y H:i') }} · {{ $history->actor?->name ?? 'Sistem' }}</p>
                        @if($history->notes)<p class="text-sm mt-1 whitespace-pre-wrap break-words">{{ $history->notes }}</p>@endif
                    </li>
                @empty
                    <li class="pl-5 text-sm text-slate-500">Belum ada histori.</li>
                @endforelse
            </ol>
        </x-card>
        @if(!auth()->user()->hasRole('customer'))
            @can('tracking',$order)
                <x-card><h2 class="font-bold mb-2">Tracking Privat</h2><p class="text-sm text-slate-500 mb-3">Buat kode baru bila kode hilang atau belum tersedia.</p><x-form :action="route('orders.tracking',$order)"><x-button variant="secondary">Buat Kode Tracking Baru</x-button></x-form></x-card>
            @endcan
        @endif
    </aside>
</div>
@endsection