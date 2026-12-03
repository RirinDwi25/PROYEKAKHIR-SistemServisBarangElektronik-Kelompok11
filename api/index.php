<?php
// Vercel entry point. Serves bundled Vite assets and invokes Laravel.
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
if (version_compare(PHP_VERSION,'8.4.27','<') || (version_compare(PHP_VERSION,'8.5.0','>=') && version_compare(PHP_VERSION,'8.5.12','<')) || !extension_loaded('pdo_pgsql')) {
    http_response_code(503); header('Cache-Control: no-store'); echo 'Service temporarily unavailable.'; return;
}
require_once __DIR__.'/../app/Support/DeploymentConfiguration.php';
$environment=[];
foreach (\App\Support\DeploymentConfiguration::variables() as $name) {
    $value=getenv($name); $environment[$name]=$value===false?($_SERVER[$name]??$_ENV[$name]??''):$value;
}
$issues=\App\Support\DeploymentConfiguration::issues($environment);
if ($issues || !is_file(__DIR__.'/../public/build/manifest.json') || !is_file(__DIR__.'/../vendor/autoload.php')) {
    // Only names of invalid settings, never credentials or secret values.
    error_log('ServiceHub deployment configuration invalid: '.implode(', ',$issues).' (check manifest/vendor).');
    http_response_code(503); header('Cache-Control: no-store'); echo 'Service temporarily unavailable.'; return;
}
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if (str_starts_with($uriPath, '/build/assets/')) {
    $assetsDir = realpath(__DIR__.'/../public/build/assets');
    $relative = substr($uriPath, strlen('/build/assets/'));
    $realFile = ($assetsDir !== false && $relative !== '') ? realpath($assetsDir.'/'.$relative) : false;
    $mimeTypes = [
        'css' => 'text/css; charset=utf-8',
        'js' => 'application/javascript; charset=utf-8',
        'mjs' => 'application/javascript; charset=utf-8',
        'svg' => 'image/svg+xml',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'webp' => 'image/webp',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf' => 'font/ttf',
    ];
    $ext = strtolower(pathinfo((string) $realFile, PATHINFO_EXTENSION));
    if ($realFile !== false && str_starts_with($realFile, $assetsDir.DIRECTORY_SEPARATOR) && is_file($realFile) && isset($mimeTypes[$ext])) {
        header('Content-Type: '.$mimeTypes[$ext]);
        header('Cache-Control: public, max-age=31536000, immutable');
        header('X-Content-Type-Options: nosniff');
        header('Content-Length: '.filesize($realFile));
        readfile($realFile);
        return;
    }
    http_response_code(404);
    header('Cache-Control: no-store');
    echo 'Not Found';
    return;
}
// Never use /tmp for sessions, cache data, payment proofs, or business data.
$deployment = getenv('VERCEL_DEPLOYMENT_ID') ?: (getenv('VERCEL_URL') ?: 'servicehub');
$root = '/tmp/servicehub-'.substr(hash('sha256',$deployment),0,24);
foreach (['','/framework/views','/framework/cache/data','/framework/sessions','/logs','/app/private','/bootstrap'] as $dir) {
    if (!is_dir($root.$dir) && !@mkdir($root.$dir,0700,true) && !is_dir($root.$dir)) {
        http_response_code(503); header('Cache-Control: no-store'); echo 'Service temporarily unavailable.'; return;
    }
}
foreach (['APP_CONFIG_CACHE'=>'/bootstrap/config.php','APP_EVENTS_CACHE'=>'/bootstrap/events.php','APP_PACKAGES_CACHE'=>'/bootstrap/packages.php','APP_ROUTES_CACHE'=>'/bootstrap/routes.php','APP_SERVICES_CACHE'=>'/bootstrap/services.php','VIEW_COMPILED_PATH'=>'/framework/views','LARAVEL_STORAGE_PATH'=>''] as $key=>$suffix) {
    $value=$root.$suffix; putenv($key.'='.$value); $_ENV[$key]=$value; $_SERVER[$key]=$value;
}
// Vercel terminates TLS at its edge. Trust only the platform environment, not arbitrary headers.
$_SERVER['HTTPS']='on';
define('SERVICEHUB_SERVERLESS_STORAGE',$root);
require __DIR__.'/../public/index.php';
