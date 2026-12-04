<?php

namespace App\Http\Controllers;

use App\Enums\ServiceStatus;
use App\Models\ServiceOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TrackingController extends Controller
{
    public function index()
    {
        return $this->page();
    }

    public function lookup(Request $request)
    {
        $valid = Validator::make(
            $request->only(['service_id']),
            [
                'service_id' => ['required', 'integer', 'min:1'],
            ],
            [
                'service_id.required' => 'Masukkan angka ID Servis terlebih dahulu.',
                'service_id.integer' => 'ID Servis harus berupa angka.',
                'service_id.min' => 'ID Servis tidak ditemukan.',
            ]
        );

        if ($valid->fails()) {
            return $this->page(null, $valid->errors()->first('service_id'), 422);
        }

        $order = ServiceOrder::with([
            'device.category',
            'diagnostics',
            'latestEstimate',
            'payment',
        ])->find((int) $valid->validated()['service_id']);

        if (!$order) {
            return $this->page(null, 'Data servis dengan ID tersebut tidak ditemukan.', 404);
        }

        $deviceLabel = trim(implode(' ', array_filter([
            $order->device?->category?->name,
            $order->device?->brand,
            $order->device?->model,
        ])));

        $latestDiagnostic = $order->diagnostics->sortByDesc('id')->first();
        $diagnosisText = $latestDiagnostic?->findings
            ?? $latestDiagnostic?->diagnosis
            ?? $latestDiagnostic?->notes
            ?? null;

        $estimate = $order->latestEstimate;
        $estimatedCost = $estimate?->total_amount
            ?? $estimate?->total
            ?? $estimate?->amount
            ?? null;

        $timeline = $order->statusHistories()
            ->where(fn ($q) => $q->whereNull('old_status')->orWhereColumn('old_status', '!=', 'new_status'))
            ->orderBy('id')
            ->get(['new_status', 'created_at'])
            ->map(fn ($h) => [
                'status' => ServiceStatus::labels()[$h->new_status] ?? $h->new_status,
                'at' => $h->created_at?->format('d/m/Y H:i') ?? '-',
            ]);

        return $this->page([
            'id' => $order->id,
            'ticket' => $order->ticket_number,
            'device' => $deviceLabel !== '' ? $deviceLabel : 'Perangkat elektronik',
            'status' => ServiceStatus::labels()[$order->status] ?? $order->status,
            'diagnosis' => $diagnosisText,
            'estimated_cost' => $estimatedCost,
            'payment_status' => $order->payment?->status ?? null,
            'timeline' => $timeline,
        ]);
    }

    private function page(?array $result = null, ?string $error = null, int $status = 200)
    {
        return response()
            ->view('service-orders.tracking', compact('result', 'error'), $status)
            ->header('Cache-Control', 'private, no-store')
            ->header('Referrer-Policy', 'no-referrer');
    }
}