<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\SecurityHeaders;
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(api: __DIR__.'/../routes/api.php', web: __DIR__.'/../routes/web.php', commands: __DIR__.'/../routes/console.php', health: '/up')
    ->withMiddleware(function (Middleware $middleware): void { $middleware->append([SecurityHeaders::class,\App\Http\Middleware\RejectSensitiveQuery::class]);
        $middleware->statefulApi();
        $middleware->api(prepend: [\App\Http\Middleware\ForceJsonResponse::class]);
        $middleware->web(append: [\App\Http\Middleware\EnsureAccountIsActive::class]);
        $middleware->alias(['role'=>\Spatie\Permission\Middleware\RoleMiddleware::class,'permission'=>\Spatie\Permission\Middleware\PermissionMiddleware::class,'role_or_permission'=>\Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class]);
        $middleware->redirectGuestsTo(fn()=>route('login'));
        $middleware->redirectUsersTo(fn()=>route('dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontFlash(['current_password','password','password_confirmation','_token','tracking_code','token','authorization','proof','content_base64']);
        $exceptions->report(function (\Illuminate\Database\QueryException $e) {
            if (config('app.debug')) return null;
            // QueryException messages may interpolate user credentials or private proof payloads.
            \Illuminate\Support\Facades\Log::error('Operasi database gagal.', ['sqlstate'=>(string)$e->getCode()]);
            return false;
        });
        $exceptions->respond(fn(\Symfony\Component\HttpFoundation\Response $response) => SecurityHeaders::apply($response,request()));
        $exceptions->shouldRenderJsonWhen(fn($request,$e) => $request->is('api/*') || $request->expectsJson());
    })
    ->create();
