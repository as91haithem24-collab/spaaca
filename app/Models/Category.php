<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Category extends Model
{
    protected static string $table = 'categories';

    /** Visible categories with their translation for the given locale, in sort order. */
    public static function visibleWithTranslation(string $locale): array
    {
        $sql = "SELECT c.id, c.image, c.sort_order, ct.name, ct.slug, ct.description
                FROM categories c
                JOIN category_translations ct ON ct.category_id = c.id AND ct.locale = :locale
                WHERE c.is_visible = 1 AND c.deleted_at IS NULL
                ORDER BY c.sort_order ASC";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute(['locale' => $locale]);
        return $stmt->fetchAll();
    }
}
