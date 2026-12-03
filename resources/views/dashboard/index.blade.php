@extends($role==='customer'?'layouts.customer':'layouts.internal')
@section('title', $role==='customer' ? 'Cek Estimasi Servis' : 'Dashboard')
@section('content')
@php
    $roles = ['admin' => 'Administrator', 'staff' => 'Staff Pelayanan', 'technician' => 'Teknisi', 'customer' => 'Pelanggan'];
    $statusLabels = [
        'pending' => 'Antrean Baru',
        'received' => 'Diterima Staff',
        'diagnosing' => 'Proses Diagnosis',
        'awaiting_approval' => 'Menunggu Persetujuan',
        'approved' => 'Estimasi Disetujui',
        'in_progress' => 'Sedang Dikerjakan',
        'completed' => 'Selesai',
        'delivered' => 'Diserahkan',
        'cancelled' => 'Dibatalkan',
    ];
    $statusPillStyles = [
        'pending' => 'bg-sky-50 text-sky-700 ring-sky-600/20',
        'received' => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20',
        'diagnosing' => 'bg-violet-50 text-violet-700 ring-violet-600/20',
        'awaiting_approval' => 'bg-amber-50 text-amber-800 ring-amber-600/25',
        'approved' => 'bg-teal-50 text-teal-700 ring-teal-600/20',
        'in_progress' => 'bg-blue-50 text-[#2563EB] ring-blue-600/20',
        'completed' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        'delivered' => 'bg-slate-100 text-slate-700 ring-slate-500/20',
        'cancelled' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
    ];
@endphp

@if($role === 'customer')
    <div class="rounded-2xl bg-gradient-to-r from-[#090E1A] via-[#0F172A] to-[#1E3A8A] text-white p-6 md:p-7 mb-6 shadow-lg flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-blue-300">Portal Pelanggan</p>
            <h1 class="text-2xl md:text-3xl font-extrabold mt-1">Halo, {{ auth()->user()->name }}</h1>
            <p class="text-slate-300 text-sm mt-1">Ambil antrean servis secara online atau cek estimasi pengerjaan dari teknisi menggunakan ID Servis Anda.</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            @can('create', \App\Models\ServiceOrder::class)
                <x-button :href="route('orders.create')">+ Ambil Antrean Online</x-button>
            @endcan
            <a href="{{ route('master.devices.create') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-white/10 border border-white/15 px-4 py-2.5 text-sm font-semibold text-white hover:bg-white/20 transition">+ Tambah Perangkat</a>
        </div>
    </div>

    <x-card class="mb-6">
        <h2 class="text-lg font-bold text-[#1E293B]">Cari Estimasi Pengerjaan Servis (Berdasarkan ID)</h2>
        <p class="text-sm text-slate-500 mt-1 mb-4">Masukkan angka <strong>ID Servis</strong> Anda untuk melihat hasil pemeriksaan teknisi yang telah diteruskan oleh staff.</p>
        <form method="GET" action="{{ route('customer.dashboard') }}" class="flex flex-col sm:flex-row gap-3">
            <input
                type="text"
                name="service_id"
                value="{{ $rawId }}"
                placeholder="Masukkan ID Servis (contoh: 1)"
                required
                class="w-full sm:max-w-xs rounded-lg border border-slate-300 bg-[#F8FAFC] px-3.5 py-2.5 text-sm text-[#1E293B] focus:bg-white focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20"
            />
            <div class="flex gap-2">
                <x-button type="submit">Cari Estimasi</x-button>
                @if($rawId !== '')
                    <x-button variant="secondary" :href="route('customer.dashboard')">Reset</x-button>
                @endif
            </div>
        </form>
    </x-card>

    @if($rawId !== '')
        @if($searchedOrder)
            @php($latestEst = $searchedOrder->estimates->sortByDesc('version')->first())
            @php($latestDiag = $searchedOrder->diagnostics->sortByDesc('id')->first())
            <x-card class="mb-6 border-2 border-[#2563EB]/40 shadow-md">
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-200 pb-4 mb-5">
                    <div>
                        <span class="inline-block rounded-md bg-blue-50 px-2.5 py-1 text-xs font-bold text-[#2563EB]">ID Servis: #{{ $searchedOrder->id }}</span>
                        <h3 class="text-xl font-extrabold text-[#1E293B] mt-2">{{ $searchedOrder->device->brand }} {{ $searchedOrder->device->model }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Nomor Tiket: {{ $searchedOrder->ticket_number }}</p>
                    </div>
                    <x-badge :tone="in_array($searchedOrder->status,['completed','delivered'])?'success':($searchedOrder->status==='cancelled'?'danger':($searchedOrder->status==='awaiting_approval'?'warning':'info'))">
                        {{ $statusLabels[$searchedOrder->status] ?? $searchedOrder->status }}
                    </x-badge>
                </div>

                <div class="grid md:grid-cols-2 gap-4 mb-5 text-sm">
                    <div class="rounded-xl bg-blue-50/50 border border-blue-200/70 p-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#2563EB]">Informasi dari Teknisi</p>
                        <p class="mt-1 font-semibold text-[#1E293B]">Teknisi: {{ $searchedOrder->technician?->name ?? 'Menunggu penugasan staff' }}</p>
                        @if($latestDiag)
                            <p class="mt-2 text-[#1E293B] whitespace-pre-wrap">{{ $latestDiag->diagnosis }}</p>
                            @if($latestDiag->recommendation)
                                <p class="mt-1.5 text-xs text-slate-600"><strong>Rekomendasi:</strong> {{ $latestDiag->recommendation }}</p>
                            @endif
                        @else
                            <p class="mt-2 text-slate-500">Belum ada catatan diagnosis dari teknisi.</p>
                        @endif
                    </div>

                    <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Keterangan Konfirmasi Staff</p>
                        <p class="mt-1 font-semibold text-[#1E293B]">Staff Penerima: {{ $searchedOrder->receiver?->name ?? 'Menunggu penerimaan di loket' }}</p>
                        <p class="mt-2 text-slate-600">Keluhan awal: <span class="text-[#1E293B]">{{ $searchedOrder->complaint }}</span></p>
                        <p class="mt-1.5 text-xs text-slate-500">Diterima pada: {{ $searchedOrder->received_at?->format('d/m/Y H:i') ?? 'Belum diterima fisik' }}</p>
                    </div>
                </div>

                <div class="border-t border-slate-200 pt-4">
                    <h4 class="font-bold text-[#1E293B] mb-3">Rincian Estimasi Pengerjaan Servis</h4>
                    @if($latestEst)
                        <div class="overflow-x-auto rounded-xl border border-slate-200">
                            <table class="w-full text-sm">
                                <thead class="bg-[#0F172A] text-slate-200">
                                    <tr>
                                        <th class="text-left p-3">Rincian Pengerjaan / Spare Part</th>
                                        <th class="text-right p-3">Qty</th>
                                        <th class="text-right p-3">Harga Satuan</th>
                                        <th class="text-right p-3">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($latestEst->items as $item)
                                        <tr class="border-b border-slate-100 last:border-b-0">
                                            <td class="p-3">{{ $item->description }}</td>
                                            <td class="text-right p-3">{{ $item->quantity }}</td>
                                            <td class="text-right p-3">Rp{{ number_format((float)$item->unit_price, 0, ',', '.') }}</td>
                                            <td class="text-right p-3 font-medium">Rp{{ number_format((float)$item->subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-blue-50/70 font-bold">
                                    <tr>
                                        <td colspan="3" class="p-3 text-right">Total Estimasi Biaya</td>
                                        <td class="p-3 text-right text-[#2563EB]">Rp{{ number_format((float)$latestEst->total_amount, 0, ',', '.') }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        @if($searchedOrder->status === 'awaiting_approval' && $latestEst->approval_status === 'pending')
                            @can('decide', $searchedOrder)
                                <x-form :action="route('orders.decide', $searchedOrder)" class="mt-4 rounded-xl bg-amber-50/60 border border-amber-200 p-4 space-y-3">
                                    <input type="hidden" name="estimate_id" value="{{ $latestEst->id }}">
                                    <p class="text-sm font-semibold text-[#1E293B]">Konfirmasi Persetujuan Estimasi</p>
                                    <x-textarea name="notes" label="Catatan pelanggan (opsional)" maxlength="2000"/>
                                    <div class="flex flex-wrap gap-3">
                                        <x-button name="decision" value="approve">Setujui Estimasi Pengerjaan</x-button>
                                        <x-button name="decision" value="reject" variant="danger">Tolak Estimasi</x-button>
                                    </div>
                                </x-form>
                            @endcan
                        @endif
                    @else
                        <p class="text-sm text-slate-500 rounded-xl bg-slate-50 border border-slate-200 p-4">Estimasi pengerjaan belum dibuat oleh teknisi atau belum diteruskan oleh staff.</p>
                    @endif
                </div>
            </x-card>
        @else
            <x-alert type="danger" class="mb-6">Data servis dengan ID <strong>{{ $rawId }}</strong> tidak ditemukan pada akun Anda. Pastikan ID Servis yang dimasukkan sesuai dengan daftar antrean Anda.</x-alert>
        @endif
    @endif

    <div class="mb-3">
        <h2 class="text-lg font-bold text-[#1E293B]">Daftar ID Antrean Servis Anda</h2>
        <p class="text-xs text-slate-500">Gunakan angka pada kolom <strong>ID Servis</strong> untuk mengecek rincian estimasi pengerjaan.</p>
    </div>
    <x-table :headings="['ID Servis', 'Perangkat', 'Status', 'Total Estimasi', 'Aksi']">
        @forelse($orders as $order)
            <tr class="hover:bg-blue-50/40 transition">
                <td class="px-5 py-3.5 font-extrabold text-[#2563EB]">#{{ $order->id }}</td>
                <td class="px-5 py-3.5 font-medium">{{ $order->device->brand }} {{ $order->device->model }}</td>
                <td class="px-5 py-3.5">
                    <x-badge :tone="in_array($order->status,['completed','delivered'])?'success':($order->status==='cancelled'?'danger':($order->status==='awaiting_approval'?'warning':'info'))">
                        {{ $statusLabels[$order->status] ?? $order->status }}
                    </x-badge>
                </td>
                <td class="px-5 py-3.5 font-semibold">
                    {{ $order->latestEstimate ? 'Rp'.number_format((float)$order->latestEstimate->total_amount, 0, ',', '.') : 'Belum ada estimasi' }}
                </td>
                <td class="px-5 py-3.5">
                    <a class="inline-flex items-center rounded-lg bg-[#2563EB] px-3 py-1.5 text-xs font-bold text-white hover:bg-[#1D4ED8] transition" href="{{ route('customer.dashboard', ['service_id' => $order->id]) }}">Lihat Estimasi</a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">
                    <x-empty-state title="Belum ada antrean servis" description="Klik tombol 'Ambil Antrean Online' di atas untuk mendaftarkan servis perangkat Anda."/>
                </td>
            </tr>
        @endforelse
    </x-table>

@else
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-[#2563EB]">{{ $roles[$role] }}</p>
            <h1 class="text-2xl md:text-3xl font-extrabold text-[#1E293B] mt-1">Dashboard {{ $roles[$role] }}</h1>
            <p class="text-slate-600 text-sm mt-1">Ringkasan operasional dan tabel keterangan transaksi ServiceHub.</p>
        </div>
        @if($role === 'admin')
            <div class="text-sm text-slate-700 bg-white border border-slate-300/80 shadow-xs rounded-xl px-4 py-2.5 flex items-center gap-2.5">
                <span class="h-2.5 w-2.5 rounded-full bg-emerald-500 ring-4 ring-emerald-500/20"></span>
                <span>Total Pelanggan Terdaftar: <strong class="text-[#0F172A]">{{ number_format($totalCustomers, 0, ',', '.') }}</strong></span>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8 items-stretch">
        @foreach($stats as $label => $number)
            @php($cleanLabel = trim(str_replace('(Rp)', '', $label)))
            @if($loop->last && str_contains($label, '(Rp)'))
                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#1E40AF] via-[#2563EB] to-[#4F46E5] p-6 text-white shadow-lg shadow-blue-600/20 flex flex-col justify-between h-full">
                    <div class="pointer-events-none absolute -right-6 -top-6 h-24 w-24 rounded-full bg-white/10"></div>
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-sm font-medium text-blue-100 whitespace-nowrap">{{ $cleanLabel }}</p>
                        <span class="h-9 w-9 shrink-0 grid place-items-center rounded-xl bg-white/15 text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2h14a2 2 0 002-2v-5zm0 0h-4a2 2 0 000 4h4"/></svg>
                        </span>
                    </div>
                    <p class="text-2xl font-extrabold text-white mt-3">
                        Rp{{ number_format((float)$number, 0, ',', '.') }}
                    </p>
                </div>
            @else
                @php($accent = match($loop->index) {
                    0 => ['border' => 'border-t-4 border-t-[#2563EB]', 'icon' => 'bg-blue-50 text-[#2563EB]'],
                    1 => ['border' => 'border-t-4 border-t-amber-500', 'icon' => 'bg-amber-50 text-amber-600'],
                    default => ['border' => 'border-t-4 border-t-emerald-500', 'icon' => 'bg-emerald-50 text-emerald-600'],
                })
                <div class="bg-[#FFFFFF] rounded-2xl border border-slate-200/90 {{ $accent['border'] }} p-6 shadow-[0_1px_3px_rgba(15,23,42,0.05)] hover:-translate-y-0.5 hover:shadow-md transition-all duration-150 flex flex-col justify-between h-full">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-sm font-medium text-slate-500 whitespace-nowrap">{{ $cleanLabel }}</p>
                        <span class="h-9 w-9 shrink-0 grid place-items-center rounded-xl {{ $accent['icon'] }}">
                            @if($loop->index === 0)
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            @elseif($loop->index === 1)
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @else
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @endif
                        </span>
                    </div>
                    <p class="text-2xl font-extrabold text-[#1E293B] mt-3">
                        {{ str_contains($label, '(Rp)') ? 'Rp'.number_format((float)$number, 0, ',', '.') : number_format($number, 0, ',', '.') }}
                    </p>
                </div>
            @endif
        @endforeach
    </div>

    @if($role === 'admin')
        <div class="space-y-8 mb-8">
            <div>
                <h2 class="text-lg font-bold text-[#1E293B] mb-3">Tabel Keterangan Status Servis</h2>
                <div class="overflow-x-auto border border-slate-300/80 rounded-2xl bg-[#FFFFFF] shadow-[0_2px_8px_rgba(15,23,42,0.06)]">
                    <table class="min-w-full text-left text-sm">
                        <thead class="bg-[#0F172A] text-xs uppercase tracking-wider text-slate-200">
                            <tr>
                                <th scope="col" class="px-5 py-3.5 font-bold whitespace-nowrap">Status Servis</th>
                                <th scope="col" class="px-5 py-3.5 font-bold whitespace-nowrap">Keterangan Tahapan</th>
                                <th scope="col" class="px-5 py-3.5 font-bold whitespace-nowrap text-right">Jumlah Transaksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/70 text-[#1E293B]">
                            @foreach($statusSummary as $row)
                                @php($pill = $statusPillStyles[$row['status']] ?? 'bg-slate-100 text-slate-700 ring-slate-500/20')
                                <tr class="hover:bg-blue-50/40 transition">
                                    <td class="px-5 py-3.5 whitespace-nowrap">
                                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold ring-1 ring-inset {{ $pill }}">
                                            {{ $row['label'] }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-slate-600">{{ $row['description'] }}</td>
                                    <td class="px-5 py-3.5 whitespace-nowrap text-right">
                                        @if($row['total'] > 0)
                                            <span class="inline-flex items-center rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-extrabold text-[#2563EB]">
                                                {{ number_format($row['total'], 0, ',', '.') }} transaksi
                                            </span>
                                        @else
                                            <span class="text-xs font-medium text-slate-400">0 transaksi</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h2 class="text-lg font-bold text-[#1E293B]">Tabel Keterangan Stok Spare Part Minimum</h2>
                    <a href="{{ route('inventory.parts.index') }}" class="text-sm font-bold text-[#2563EB] hover:underline">Kelola Stok →</a>
                </div>
                <x-table :headings="['Kode', 'Nama Spare Part', 'Sisa Stok', 'Batas Minimum', 'Keterangan']">
                    @forelse($lowParts as $part)
                        <tr class="hover:bg-blue-50/40 transition">
                            <td class="px-5 py-3.5 font-mono text-xs">{{ $part->code }}</td>
                            <td class="px-5 py-3.5 font-semibold text-[#1E293B]">
                                <a class="text-[#2563EB] hover:underline" href="{{ route('inventory.parts.show', $part) }}">{{ $part->name }}</a>
                            </td>
                            <td class="px-5 py-3.5 font-bold text-red-600">{{ $part->stock }}</td>
                            <td class="px-5 py-3.5">{{ $part->minimum_stock }}</td>
                            <td class="px-5 py-3.5"><x-badge tone="warning">Perlu restock segera</x-badge></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-6 text-center text-sm text-slate-500">Seluruh stok spare part aktif dalam kondisi aman.</td>
                        </tr>
                    @endforelse
                </x-table>
            </div>
        </div>
    @endif

    @if($role === 'technician')
        <h2 class="font-bold text-lg text-[#1E293B] mb-3">Papan Pekerjaan Saya</h2>
        <div class="overflow-x-auto mb-8">
            <div class="grid grid-cols-6 gap-3 min-w-[1100px]">
                @foreach($board as $column)
                    <div class="bg-slate-200/80 rounded-2xl p-3 border border-slate-300/80">
                        <div class="flex justify-between gap-1 text-sm font-bold mb-3">{{ $column['label'] }} <x-badge>{{ $column['total'] }}</x-badge></div>
                        @forelse($column['orders'] as $job)
                            <a class="block rounded-xl bg-white border border-slate-200 shadow-xs p-3 mb-2 text-sm hover:border-[#2563EB] transition" href="{{ route('orders.show', $job) }}">
                                <p class="font-bold text-[#2563EB] break-all">#{{ $job->id }} · {{ $job->ticket_number }}</p>
                                <p class="text-[#1E293B]">{{ $job->device->brand }} {{ $job->device->model }}</p>
                            </a>
                        @empty
                            <p class="text-xs text-slate-500">Tidak ada pekerjaan.</p>
                        @endforelse
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="flex flex-wrap justify-between items-center gap-3 mb-3">
        <h2 class="text-lg font-bold text-[#1E293B]">{{ $role === 'technician' ? 'Pekerjaan Terbaru' : 'Tabel Keterangan Transaksi & Pembayaran Terbaru' }}</h2>
        <div class="flex flex-wrap gap-2">
            @can('viewAny', \App\Models\ServiceOrder::class)
                <x-button variant="secondary" :href="route('orders.index')">Semua Transaksi</x-button>
            @endcan
            @can('create', \App\Models\ServiceOrder::class)
                <x-button :href="route('orders.create')">+ Buat Transaksi</x-button>
            @endcan
        </div>
    </div>

    <x-table :headings="['ID', 'Tiket', 'Pelanggan', 'Perangkat', 'Status Servis', 'Status Pembayaran']">
        @forelse($orders as $order)
            <tr class="hover:bg-blue-50/40 transition">
                <td class="px-5 py-3.5 font-extrabold text-slate-600">#{{ $order->id }}</td>
                <td class="px-5 py-3.5 font-semibold text-[#2563EB] whitespace-nowrap">
                    @can('view', $order)
                        <a href="{{ route('orders.show', $order) }}">{{ $order->ticket_number }}</a>
                    @else
                        {{ $order->ticket_number }}
                    @endcan
                </td>
                <td class="px-5 py-3.5">{{ $order->customer->name }}</td>
                <td class="px-5 py-3.5">{{ $order->device->brand }} {{ $order->device->model }}</td>
                <td class="px-5 py-3.5">
                    <x-badge :tone="in_array($order->status,['completed','delivered'])?'success':($order->status==='cancelled'?'danger':($order->status==='awaiting_approval'?'warning':'info'))">
                        {{ $statusLabels[$order->status] ?? $order->status }}
                    </x-badge>
                </td>
                <td class="px-5 py-3.5">
                    <x-badge :tone="$order->payment?->status === 'paid' ? 'success' : 'neutral'">
                        {{ match($order->payment?->status) { 'paid' => 'Lunas', 'pending_verification' => 'Menunggu Verifikasi', 'unpaid' => 'Belum Lunas', default => 'Belum Ditagih' } }}
                    </x-badge>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">
                    <x-empty-state title="Belum ada transaksi" description="Ringkasan akan muncul ketika data tersedia."/>
                </td>
            </tr>
        @endforelse
    </x-table>
@endif
@endsection