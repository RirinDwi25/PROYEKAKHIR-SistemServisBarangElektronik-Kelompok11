<?php
namespace App\Http\Controllers;

use App\Enums\ServiceStatus;
use App\Models\{Customer, ServiceOrder, Payment, SparePart};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        foreach (['admin', 'staff', 'technician', 'customer'] as $role) {
            if ($request->user()->hasRole($role)) return redirect()->route($role.'.dashboard');
        }
        abort(403, 'Akun belum memiliki role.');
    }

    public function admin(Request $r)
    {
        $q = ServiceOrder::visibleTo($r->user());
        $paid = Payment::paid()->whereHas('order', fn($q) => $q->visibleTo($r->user()));

        $stats = [
            'Transaksi aktif' => (clone $q)->active()->count(),
            'Dalam pengerjaan' => (clone $q)->where('status', 'in_progress')->count(),
            'Servis selesai' => (clone $q)->whereIn('status', ['completed', 'delivered'])->count(),
            'Total pendapatan (Rp)' => (clone $paid)->sum('amount'),
        ];

        $counts = (clone $q)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $descriptions = [
            'pending' => 'Pengajuan antrean online baru yang menunggu penerimaan barang oleh staff.',
            'received' => 'Perangkat sudah diterima staff dan siap ditugaskan ke teknisi.',
            'diagnosing' => 'Sedang dalam tahap pengecekan kerusakan oleh teknisi.',
            'awaiting_approval' => 'Estimasi biaya dari teknisi telah diteruskan staff dan menunggu persetujuan pelanggan.',
            'approved' => 'Estimasi telah disetujui pelanggan dan siap dikerjakan teknisi.',
            'in_progress' => 'Perangkat sedang dalam proses perbaikan oleh teknisi.',
            'completed' => 'Perbaikan selesai, menunggu pelunasan pembayaran.',
            'delivered' => 'Pembayaran lunas dan perangkat sudah diserahkan ke pelanggan.',
            'cancelled' => 'Transaksi servis dibatalkan.',
        ];

        $statusSummary = [];
        foreach (ServiceStatus::labels() as $key => $label) {
            $statusSummary[] = [
                'status' => $key,
                'label' => $label,
                'description' => $descriptions[$key] ?? '-',
                'total' => (int) $counts->get($key, 0),
            ];
        }

        $lowParts = SparePart::where('is_active', true)->lowStock()->orderBy('stock')->limit(8)->get(['id', 'name', 'code', 'stock', 'minimum_stock']);
        $totalCustomers = Customer::count();

        return $this->render('admin', $q, $stats, compact('statusSummary', 'lowParts', 'totalCustomers'));
    }

    public function staff(Request $r)
    {
        $q = ServiceOrder::visibleTo($r->user());
        return $this->render('staff', $q, [
            'Pengajuan baru' => (clone $q)->where('status', 'pending')->count(),
            'Servis aktif' => (clone $q)->active()->count(),
            'Menunggu persetujuan' => (clone $q)->where('status', 'awaiting_approval')->count(),
            'Belum lunas' => (clone $q)->where('status', 'completed')->where(fn($q) => $q->whereDoesntHave('payment')->orWhereHas('payment', fn($p) => $p->where('status', '!=', 'paid')))->count(),
        ]);
    }

    public function technician(Request $r)
    {
        $q = ServiceOrder::visibleTo($r->user());
        $board = [];
        foreach (['received' => 'Menunggu diagnosis', 'diagnosing' => 'Diagnosis', 'awaiting_approval' => 'Menunggu persetujuan', 'approved' => 'Disetujui', 'in_progress' => 'Pengerjaan', 'completed' => 'Selesai'] as $state => $label) {
            $group = (clone $q)->where('status', $state);
            $board[] = ['label' => $label, 'total' => (clone $group)->count(), 'orders' => $group->with('device')->latest('id')->limit(5)->get()];
        }
        return $this->render('technician', $q, [
            'Tugas aktif' => (clone $q)->active()->count(),
            'Menunggu diagnosis' => (clone $q)->where('status', 'received')->count(),
            'Sedang diperbaiki' => (clone $q)->where('status', 'in_progress')->count(),
            'Selesai' => (clone $q)->whereIn('status', ['completed', 'delivered'])->count(),
        ], compact('board'));
    }

    public function customer(Request $r)
    {
        $q = ServiceOrder::visibleTo($r->user());
        $rawId = trim((string) $r->query('service_id', ''));
        $searchedId = $rawId !== '' ? (int) preg_replace('/\D+/', '', $rawId) : null;
        $searchedOrder = null;

        if ($searchedId) {
            $searchedOrder = (clone $q)
                ->with(['customer', 'device.category', 'technician', 'receiver', 'diagnostics.technician', 'estimates.items', 'payment'])
                ->find($searchedId);
        }

        $myOrders = (clone $q)->with(['device', 'latestEstimate'])->latest('id')->get();

        return response()
            ->view('dashboard.index', [
                'role' => 'customer',
                'stats' => [],
                'orders' => $myOrders,
                'rawId' => $rawId,
                'searchedId' => $searchedId,
                'searchedOrder' => $searchedOrder,
            ])
            ->header('Cache-Control', 'private, no-store');
    }

    private function render(string $role, $query, array $stats, array $extra = [])
    {
        $orders = $query->withDetails()->latest('id')->limit(10)->get();
        return response()->view('dashboard.index', compact('role', 'stats', 'orders') + $extra)->header('Cache-Control', 'private, no-store');
    }
}