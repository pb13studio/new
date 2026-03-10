<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Store
{
    public static function all(): array
    {
        return Database::connection()->query('SELECT * FROM stores ORDER BY name')->fetchAll();
    }

    public static function create(string $name, string $slug, ?string $website): void
    {
        $sql = 'INSERT INTO stores (name, slug, website, created_at, updated_at) VALUES (:name, :slug, :website, NOW(), NOW())';
        Database::connection()->prepare($sql)->execute(compact('name', 'slug', 'website'));
    }
}
