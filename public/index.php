<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor_autoload.php'; // simple PSR-4-ish autoloader, no Composer needed
require dirname(__DIR__) . '/app/Core/helpers.php';

use App\Core\Request;
use App\Core\Router;
use App\Core\Lang;
use App\Core\Config;
use App\Core\Response;
use App\Controllers\HomeController;
use App\Controllers\PageController;

$config = require dirname(__DIR__) . '/config/app.php';

date_default_timezone_set($config['timezone']);
error_reporting(E_ALL);
ini_set('display_errors', $config['debug'] ? '1' : '0');

// Catch anything unexpected so a visitor never sees a raw PHP error/white page.
set_exception_handler(function (\Throwable $e) use ($config): void {
    error_log('[UNCAUGHT] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    Response::serverError($e->getMessage());
});

$request = new Request();

// Config must know the real base path (auto-detected from the request)
// BEFORE any view renders, so asset()/base_url() always resolve correctly
// regardless of the folder name/case the app is deployed under.
Config::load($config, $request->basePath());

session_name($config['session_name']);
session_start();

Lang::resolve($request); // sets locale from /ar|/en, cookie, or browser header

$router = new Router();

// ---- Public site ----
$router->get('/{lang}', [HomeController::class, 'index']);
$router->get('/', [HomeController::class, 'index']); // redirects to default locale in prod

// Phase 2+ (see ARCHITECTURE.md): these render an honest "coming soon" page
// today instead of a broken 404, and will be swapped for real controllers
// (Menu, Cart, Checkout, About, Offers, Gallery, Contact) as each phase lands.
$router->get('/{lang}/menu', [PageController::class, 'comingSoon']);
$router->get('/{lang}/about', [PageController::class, 'comingSoon']);
$router->get('/{lang}/offers', [PageController::class, 'comingSoon']);
$router->get('/{lang}/gallery', [PageController::class, 'comingSoon']);
$router->get('/{lang}/contact', [PageController::class, 'comingSoon']);
$router->get('/{lang}/cart', [PageController::class, 'comingSoon']);

// Phase 3+ will additionally register: /api/*, /admin/*

$router->dispatch($request);
