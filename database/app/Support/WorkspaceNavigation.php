<?php

namespace App\Support;

use App\Models\{User, ServiceOrder, Customer, ElectronicCategory, ElectronicDevice, ServiceType, SparePart};
use Illuminate\Http\Request;

/** One permission-aware menu for the Blade and Inertia workspaces. */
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
                'key' => $key, 'label' => $label, 'icon' => $icon,
                'href' => route($route, [], false),
                'active' => $request->routeIs(...$patterns), 'inertia' => $inertia,
            ];
        };
        if ($user->can('dashboard.'.$role) && $user->can($customer ? 'access-portal' : 'access-internal')) {
            $add('dashboard', $customer ? 'Portal saya' : 'Dashboard', 'dashboard', $role.'.dashboard', [$role.'.dashboard', 'dashboard']);
        }
        if ($user->can('viewAny', ServiceOrder::class)) {
            $add('orders', $customer ? 'Servis saya' : 'Transaksi servis', 'wrench', 'orders.index', ['orders.*']);
            if ($user->hasAnyRole(['admin', 'staff']) && $user->can('access-internal')) {
                $add('monitor', 'Monitoring transaksi', 'dashboard', 'spa.monitor', ['spa.monitor', 'spa.detail'], true);
            } elseif ($role === 'technician' && $user->can('access-internal')) {
                $add('kanban', 'Papan pekerjaan', 'dashboard', 'spa.kanban', ['spa.kanban', 'spa.detail'], true);
            } elseif ($customer && $user->can('access-portal')) {
                $add('tracking', 'Pantau servis', 'dashboard', 'spa.tracking', ['spa.tracking', 'spa.detail'], true);
            }
        }
        if ($user->can('viewAny', Customer::class)) $add('customers', 'Pelanggan', 'users', 'master.customers.index', ['master.customers.*']);
        if ($user->can('viewAny', ElectronicCategory::class)) $add('categories', 'Kategori barang', 'layers', 'master.categories.index', ['master.categories.*']);
        if ($user->can('viewAny', ElectronicDevice::class)) {
            // Keep the ordinary resource routes as a fallback and for linked detail pages.
            $add('devices', $customer ? 'Barang saya' : 'Barang elektronik', 'device', 'api-client.devices', ['api-client.*', 'master.devices.*']);
        }
        if ($user->can('viewAny', ServiceType::class)) $add('services', 'Jenis layanan', 'wrench', 'master.service-types.index', ['master.service-types.*']);
        if ($user->can('viewAny', SparePart::class)) $add('inventory', 'Inventory spare part', 'layers', 'inventory.parts.index', ['inventory.*']);
        if ($role === 'admin' && $user->can('users.manage') && $user->can('access-internal')) $add('users', 'Pengguna', 'users', 'admin.users.index', ['admin.users.*']);
        if ($user->can('payments.view') && $user->hasAnyRole(['admin','staff','customer'])) $add('payments', 'Pembayaran', 'wrench', 'payments.index', ['payments.*']);
        if ($user->can('access-reports')) $add('reports', 'Laporan', 'dashboard', 'reports.index', ['reports.*']);
        if ($user->can('profile.manage')) $add('profile', $customer ? 'Profil' : 'Profil saya', 'user', 'profile.edit', ['profile.*']);

        return $items;
    }

    public static function roleLabel(User $user): string
    {
        return match ($user->getRoleNames()->first()) {
            'admin' => 'Admin', 'staff' => 'Staff', 'technician' => 'Teknisi', 'customer' => 'Pelanggan', default => '',
        };
    }
}
