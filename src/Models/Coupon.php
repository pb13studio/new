<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Coupon
{
    public static function allForAdmin(): array
    {
        $sql = 'SELECT c.*, s.name AS store_name, cat.name AS category_name
                FROM coupons c
                JOIN stores s ON s.id = c.store_id
                JOIN categories cat ON cat.id = c.category_id
                ORDER BY c.created_at DESC';
        return Database::connection()->query($sql)->fetchAll();
    }

    public static function activePublic(): array
    {
        $sql = "SELECT c.*, s.name AS store_name, s.slug AS store_slug, cat.name AS category_name, cat.slug AS category_slug
                FROM coupons c
                JOIN stores s ON s.id = c.store_id
                JOIN categories cat ON cat.id = c.category_id
                WHERE c.status = 'active'
                  AND (c.starts_at IS NULL OR c.starts_at <= NOW())
                  AND (c.ends_at IS NULL OR c.ends_at >= NOW())
                ORDER BY c.created_at DESC";
        return Database::connection()->query($sql)->fetchAll();
    }

    public static function create(array $data): void
    {
        $sql = 'INSERT INTO coupons (title, code, description, store_id, category_id, status, starts_at, ends_at, created_at, updated_at)
                VALUES (:title, :code, :description, :store_id, :category_id, :status, :starts_at, :ends_at, NOW(), NOW())';
        Database::connection()->prepare($sql)->execute($data);
    }

    public static function update(int $id, array $data): void
    {
        $data['id'] = $id;
        $sql = 'UPDATE coupons SET title=:title, code=:code, description=:description, store_id=:store_id, category_id=:category_id,
                status=:status, starts_at=:starts_at, ends_at=:ends_at, updated_at=NOW() WHERE id=:id';
        Database::connection()->prepare($sql)->execute($data);
    }

    public static function delete(int $id): void
    {
        Database::connection()->prepare('DELETE FROM coupons WHERE id = :id')->execute(['id' => $id]);
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM coupons WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function archiveExpired(): int
    {
        $stmt = Database::connection()->prepare("UPDATE coupons SET status='archived', updated_at=NOW() WHERE ends_at < NOW() AND status IN ('active', 'scheduled')");
        $stmt->execute();
        return $stmt->rowCount();
    }
}
