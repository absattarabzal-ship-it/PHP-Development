<?php
declare(strict_types=1);

namespace App\Model;

final class Product
{
    public static function normalizeRow(array $row): array
    {
        $item = [
            'id'    => (int)$row['id'],
            'sku'   => (string)$row['sku'],
            'title' => (string)$row['title'],
            'stock' => (int)$row['stock'],
        ];

        if (array_key_exists('description', $row) && $row['description'] !== null) {
            $item['description'] = (string)$row['description'];
        }

        return $item;
    }
}