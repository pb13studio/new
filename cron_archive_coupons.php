<?php

declare(strict_types=1);

use App\Core\Database;
use App\Core\Env;
use App\Models\Coupon;

require __DIR__ . '/src/bootstrap.php';
Env::load(__DIR__ . '/.env');
Database::connection();
$count = Coupon::archiveExpired();
echo "Archived {$count} coupons\n";
