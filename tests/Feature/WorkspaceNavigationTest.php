<?php
namespace Tests\Feature;

use App\Models\{User, ServiceOrder};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class WorkspaceNavigationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
    }

    public function test_blade_and_inertia_share_role_appropriate_menu_order(): void
    {
        $expected = [
            'admin' => ['dashboard','orders','monitor','customers','categories','devices','services','inventory','users','payments','reports','profile'],
            'staff' => ['dashboard','orders','monitor','customers','categories','devices','services','inventory','payments','profile'],
            'technician' => ['dashboard','orders','kanban','profile'],
            'customer' => ['dashboard','orders','tracking','devices','payments','profile'],
        ];
        foreach ($expected as $role => $keys) {
            $this->asAccount(User::whereEmail($role.'@servicehub.test')->firstOrFail());
            $blade = $this->get(route($role.'.dashboard'))->assertOk()->getContent();
            preg_match_all('/data-nav-key="([a-z]+)"/', $blade, $matches);
            $this->assertSame($keys, $matches[1]);
            $entry = match ($role) {'admin','staff'=>'monitor','technician'=>'kanban','customer'=>'tracking'};
            $this->get(route('spa.'.$entry))->assertOk()->assertInertia(fn(Assert $p) => $p
                ->has('navigation', count($keys))
                ->where('navigation', fn($menu) => collect($menu)->pluck('key')->all() === $keys
                    && collect($menu)->where('active',true)->pluck('key')->all() === [$entry]
                    && collect($menu)->where('key','devices')->every(fn($item)=>$item['href'] === '/klien'))
                ->etc());
        }
    }

    public function test_detail_keeps_role_navigation_active_and_device_pages_share_one_menu(): void
    {
        $this->asAccount(User::whereEmail('admin@servicehub.test')->firstOrFail());
        $order = ServiceOrder::whereTicketNumber('SH-DEMO-001')->firstOrFail();
        $this->get(route('spa.detail',$order))->assertOk()->assertInertia(fn(Assert $p) => $p
            ->where('workspaceTitle','Riwayat servis')
            ->where('navigation',fn($menu)=>collect($menu)->where('active',true)->pluck('key')->all() === ['monitor'])->etc());
        foreach (['api-client.devices','master.devices.index'] as $name) {
            $response = $this->get(route($name))->assertOk()->assertDontSee('Barang · API');
            $html = $response->getContent();
            $this->assertSame(1, substr_count($html, 'data-nav-key="devices"'));
            $this->assertMatchesRegularExpression('/<a[^>]*data-nav-key="devices"[^>]*aria-current="page"/',$html);
        }
    }

    public function test_revoked_device_permission_hides_menu_and_route_stays_protected(): void
    {
        $staff = User::whereEmail('staff@servicehub.test')->firstOrFail();
        $staff->roles()->firstOrFail()->revokePermissionTo('devices.view');
        $this->asAccount($staff->fresh());
        $this->get(route('spa.monitor'))->assertOk()->assertInertia(fn(Assert $p)=>$p
            ->where('navigation',fn($menu)=>!collect($menu)->contains('key','devices'))->etc());
        $this->get(route('api-client.devices'))->assertForbidden();
    }
}
