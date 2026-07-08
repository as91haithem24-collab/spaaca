<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Product extends Model
{
    protected static string $table = 'products';

    public static function featured(string $locale, int $limit = 8): array
    {
        $sql = "SELECT p.id, p.price, p.old_price, p.main_image, p.is_new, p.is_best_seller,
                       pt.name, pt.slug
                FROM products p
                JOIN product_translations pt ON pt.product_id = p.id AND pt.locale = :locale
                WHERE p.is_featured = 1 AND p.is_visible = 1 AND p.deleted_at IS NULL
                ORDER BY p.sort_order ASC
                LIMIT :limit";
        $stmt = Database::connection()->prepare($sql);
        $stmt->bindValue(':locale', $locale);
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function findBySlug(string $slug, string $locale): ?array
    {
        $sql = "SELECT p.*, pt.name, pt.description, pt.ingredients, pt.meta_title, pt.meta_description
                FROM products p
                JOIN product_translations pt ON pt.product_id = p.id AND pt.locale = :locale
                WHERE pt.slug = :slug AND p.deleted_at IS NULL
                LIMIT 1";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute(['slug' => $slug, 'locale' => $locale]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
