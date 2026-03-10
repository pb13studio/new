<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\View;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Store;

final class AdminController
{
    public function dashboard(): void
    {
        View::render('admin/dashboard', [
            'user' => Auth::user(),
            'coupons' => Coupon::allForAdmin(),
            'stores' => Store::all(),
            'categories' => Category::all(),
        ]);
    }

    public function createCoupon(): void
    {
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            http_response_code(419);
            echo 'Invalid CSRF token';
            return;
        }

        Coupon::create([
            'title' => trim($_POST['title'] ?? ''),
            'code' => trim($_POST['code'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'store_id' => (int) ($_POST['store_id'] ?? 0),
            'category_id' => (int) ($_POST['category_id'] ?? 0),
            'status' => $_POST['status'] ?? 'draft',
            'starts_at' => $_POST['starts_at'] ?: null,
            'ends_at' => $_POST['ends_at'] ?: null,
        ]);

        header('Location: /admin');
    }

    public function deleteCoupon(): void
    {
        if (!Csrf::validate($_POST['_csrf'] ?? null)) {
            http_response_code(419);
            echo 'Invalid CSRF token';
            return;
        }

        Coupon::delete((int) ($_POST['id'] ?? 0));
        header('Location: /admin');
    }

    public function createStore(): void
    {
        if (!Csrf::validate($_POST['_csrf'] ?? null) || !Auth::can(['super_admin', 'content_manager'])) {
            http_response_code(403);
            echo 'Forbidden';
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $slug = strtolower(trim($_POST['slug'] ?? ''));
        $website = trim($_POST['website'] ?? '') ?: null;
        Store::create($name, $slug, $website);
        header('Location: /admin');
    }

    public function createCategory(): void
    {
        if (!Csrf::validate($_POST['_csrf'] ?? null) || !Auth::can(['super_admin', 'content_manager'])) {
            http_response_code(403);
            echo 'Forbidden';
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $slug = strtolower(trim($_POST['slug'] ?? ''));
        Category::create($name, $slug);
        header('Location: /admin');
    }
}
