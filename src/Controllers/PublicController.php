<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Coupon;

final class PublicController
{
    public function home(): void
    {
        View::render('public/home', ['coupons' => Coupon::activePublic()]);
    }

    public function couponsJson(): void
    {
        header('Content-Type: application/json');
        echo json_encode(['data' => Coupon::activePublic()], JSON_THROW_ON_ERROR);
    }
}
