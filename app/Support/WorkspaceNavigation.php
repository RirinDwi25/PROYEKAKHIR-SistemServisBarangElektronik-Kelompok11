<?php

namespace App\Support;

use App\Models\{User, ServiceOrder, Customer, ElectronicDevice, SparePart};
use Illuminate\Http\Request;

final class WorkspaceNavigation
{
    public static function forUser(User $user, Request $request): array
    {
        if (!$user->mayUseServiceHub()) return [];

        $items = [];
        $role = $user->getRoleNames()->first();
        $customer = $role === 'customer';

        $add = function (string $key, string $label, string $icon, string $route, array $patterns, bool $inertia = false) use (&$items, $request) {
            $items[] = [
                'key' => $key,
                'label' => $label,
                'icon' => $icon,
                'href' => route($route, [], false),
                'active' => $request->routeIs(...$patterns),
                'inertia' => $inertia,
            ];
        };

        if ($customer) {
            if ($user->can('dashboard.customer') && $user->can('access-portal')) {
                $add('dashboard', 'Cek Estimasi Servis', 'dashboard', 'customer.dashboard', ['customer.dashboard', 'dashboard', 'orders.show']);
            }
            if ($user->can('create', ServiceOrder::class)) {
                $add('queue', 'Ambil Antrean Online', 'wrench', 'orders.create', ['orders.create']);
            }
            if ($user->can('profile.manage')) {
                $add('profile', 'Profil', 'user', 'profile.edit', ['profile.*']);
            }
            return $items;
        }

        if ($user->can('dashboard.'.$role) && $user->can('access-internal')) {
            $add('dashboard', 'Dashboard', 'dashboard', $role.'.dashboard', [$role.'.dashboard', 'dashboard']);
        }

        if ($user->can('viewAny', ServiceOrder::class)) {
            if ($user->hasAnyRole(['admin', 'staff'])) {
                // Transaksi servis & pembayaran digabung menjadi 1 bagian besar
                $add('transactions', 'Transaksi & Pembayaran', 'wrench', 'orders.index', ['orders.*', 'payments.*', 'spa.*']);
            } else {
                $add('orders', 'Tugas Servis', 'wrench', 'orders.index', ['orders.*']);
                if ($role === 'technician' && $user->can('access-internal')) {
                    $add('kanban', 'Papan Pekerjaan', 'dashboard', 'spa.kanban', ['spa.kanban', 'spa.detail'], true);
                }
            }
        }

        if ($user->hasAnyRole(['admin', 'staff']) && ($user->can('viewAny', Customer::class) || $user->can('viewAny', ElectronicDevice::class))) {
            $add('customers', 'Pelanggan & Perangkat', 'users', 'master.customers.index', ['master.customers.*', 'master.devices.*', 'api-client.*']);
        }

        if ($user->hasAnyRole(['admin', 'staff']) && $user->can('viewAny', SparePart::class)) {
            $add('inventory', 'Spare Part & Layanan', 'layers', 'inventory.parts.index', ['inventory.*', 'master.service-types.*', 'master.categories.*']);
        }

        if ($role === 'admin' && $user->can('users.manage') && $user->can('access-internal')) {
            $add('users', 'Pengguna', 'users', 'admin.users.index', ['admin.users.*']);
        }

        if ($user->can('access-reports')) {
            $add('reports', 'Laporan', 'dashboard', 'reports.index', ['reports.*']);
        }

        return $items;
    }

    public static function roleLabel(User $user): string
    {
        return match ($user->getRoleNames()->first()) {
            'admin' => 'Administrator',
            'staff' => 'Staff Pelayanan',
            'technician' => 'Teknisi',
            'customer' => 'Pelanggan',
            default => '',
        };
    }
}