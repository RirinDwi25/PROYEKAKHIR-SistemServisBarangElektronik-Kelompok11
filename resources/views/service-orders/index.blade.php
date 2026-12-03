@extends(auth()->user()->hasRole('customer')?'layouts.customer':'layouts.internal')
@section('title','Transaksi & Pembayaran')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <p class="uppercase tracking-widest text-xs font-bold text-[#2563EB]">Service & Billing</p>
        <h1 class="text-2xl font-extrabold text-[#1E293B] mt-1">{{ auth()->user()->hasRole('customer') ? 'Servis Saya' : 'Transaksi & Pembayaran' }}</h1>
        <p class="text-slate-500 mt-1">Kelola antrean servis, diagnosis teknisi, estimasi biaya, dan status pembayaran.</p>
    </div>
    @can('create', \App\Models\ServiceOrder::class)
        <x-button :href="route('orders.create')">{{ auth()->user()->hasRole('staff') ? '+ Terima Servis Langsung' : '+ Ambil Antrean Online' }}</x-button>
    @endcan
</div>

<x-master-filters :index-url="route('orders.index')" search-hint="ID servis, nomor tiket, merek, model" :sort-options="['created_at'=>'Tanggal dibuat','ticket_number'=>'Tiket','status'=>'Status']">
    <x-select name="status" label="Status servis" :options="[''=>'Semua']+$labels" :value="request('status')"/>
</x-master-filters>

<p class="text-sm text-slate-500 mb-3">{{ $orders->total() }} transaksi ditemukan</p>

<x-table :headings="['ID', 'Tiket', 'Pelanggan', 'Perangkat', 'Teknisi', 'Status Servis', 'Pembayaran', 'Aksi']">
    @forelse($orders as $order)
        <tr>
            <td class="px-4 py-3 font-bold text-[#2563EB]">#{{ $order->id }}</td>
            <td class="px-4 py-3 font-semibold text-xs break-all">{{ $order->ticket_number }}</td>
            <td class="px-4 py-3">{{ $order->customer->name }}</td>
            <td class="px-4 py-3">{{ $order->device->brand }} {{ $order->device->model }}</td>
            <td class="px-4 py-3">{{ $order->technician?->name ?? 'Belum ditugaskan' }}</td>
            <td class="px-4 py-3"><x-service-status :status="$order->status"/></td>
            <td class="px-4 py-3">
                <x-badge :tone="$order->payment?->status === 'paid' ? 'success' : 'neutral'">
                    {{ match($order->payment?->status) { 'paid' => 'Lunas', 'pending_verification' => 'Verifikasi', 'unpaid' => 'Belum Lunas', default => 'Belum Ditagih' } }}
                </x-badge>
            </td>
            <td class="px-4 py-3 whitespace-nowrap space-x-2">
                <a class="text-[#2563EB] font-semibold hover:underline" href="{{ route('orders.show', $order) }}">Detail</a>
                @can('viewPayment', $order)
                    @if($order->payment || $order->status === 'completed')
                        <a class="text-slate-600 font-semibold hover:underline" href="{{ route('payments.show', $order) }}">Tagihan</a>
                    @endif
                @endcan
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="8"><x-empty-state title="Belum ada transaksi" description="Tidak ada servis sesuai pencarian."/></td>
        </tr>
    @endforelse
</x-table>
<x-pagination :paginator="$orders"/>
@endsection