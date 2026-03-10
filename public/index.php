<?php

declare(strict_types=1);

use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\PublicController;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Env;

require __DIR__ . '/../src/bootstrap.php';

Env::load(__DIR__ . '/../.env');

session_name(Env::get('SESSION_NAME', 'couponcms_session'));
session_set_cookie_params([
    'httponly' => true,
    'secure' => isset($_SERVER['HTTPS']),
    'samesite' => 'Lax',
]);
session_start();
Csrf::token();

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

$authController = new AuthController();
$adminController = new AdminController();
$publicController = new PublicController();

$requiresAuth = static function (): bool {
    if (!Auth::check()) {
        header('Location: /login');
        return false;
    }

    return true;
};

if ($uri === '/' && $method === 'GET') {
    $publicController->home();
    return;
}

if ($uri === '/api/coupons' && $method === 'GET') {
    $publicController->couponsJson();
    return;
}

if ($uri === '/login' && $method === 'GET') {
    $authController->showLogin();
    return;
}

if ($uri === '/login' && $method === 'POST') {
    $authController->login();
    return;
}

if ($uri === '/logout' && $method === 'POST') {
    $authController->logout();
    return;
}

if ($uri === '/admin' && $method === 'GET' && $requiresAuth()) {
    $adminController->dashboard();
    return;
}

if ($uri === '/admin/coupons' && $method === 'POST' && $requiresAuth()) {
    $adminController->createCoupon();
    return;
}

if ($uri === '/admin/coupons/delete' && $method === 'POST' && $requiresAuth()) {
    $adminController->deleteCoupon();
    return;
}

if ($uri === '/admin/stores' && $method === 'POST' && $requiresAuth()) {
    $adminController->createStore();
    return;
}

if ($uri === '/admin/categories' && $method === 'POST' && $requiresAuth()) {
    $adminController->createCategory();
    return;
}

http_response_code(404);
echo 'Not found';
