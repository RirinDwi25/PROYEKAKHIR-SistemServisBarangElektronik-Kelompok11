<?php
namespace Tests;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Contracts\Auth\Authenticatable;
use Tests\Support\TestDatabaseGuard;
abstract class TestCase extends BaseTestCase {
 private ?string $testActor = null;
 public function createApplication() {
  // Do not allow a cached production configuration to influence test boot.
  if (is_file(dirname(__DIR__).'/bootstrap/cache/config.php')) throw new \RuntimeException('Hapus config cache dengan php artisan config:clear sebelum testing.');
  $app=parent::createApplication();
  $config=$app['config']; $driver=(string)$config->get('database.default');
  $connection=$config->get('database.connections.'.$driver,[]);
  TestDatabaseGuard::assertSafe($app->environment(),$driver,$connection,$app->configurationIsCached());
  if ($driver!=='sqlite') {
   $password=getenv('SERVICEHUB_TEST_DB_PASSWORD');
   if (!is_string($password)||$password==='') throw new \RuntimeException('Isi SERVICEHUB_TEST_DB_PASSWORD untuk user database testing khusus.');
   $config->set('database.connections.'.$driver.'.password',$password);
  }
  return $app;
 }
 // Model a separate login when a feature scenario switches account. Do not disable auth.session.
 // Same-account tests keep session state, including CSRF and stale-password checks.
 protected function asAccount(Authenticatable $user, ?string $guard=null): static {
  $guard=$guard??'web'; $identity=$guard.':'.$user->getAuthIdentifier();
  if ($this->testActor!==null && $this->testActor!==$identity) {
   $this->app['session']->invalidate();
   $this->app['session']->regenerateToken();
   $this->app['auth']->forgetGuards();
  }
  $this->testActor=$identity;
  return $this->actingAs($user,$guard);
 }
}
