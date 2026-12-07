<?php
declare(strict_types=1);

namespace App\Validation;

use App\Exception\ValidationException;

final class ProductValidator
{
    public static function validateStock(int $value): int
    {
        if ($value < 1 || $value > 1000) {
            throw new \InvalidArgumentException('Stock must be between 1 and 1000');
        }
        return $value;
    }

    public static function validatePayload(array $data): array
    {
        $errors = [];

        $sku = trim((string)($data['sku'] ?? ''));
        if ($sku === '' || !preg_match('/^[A-Z0-9\-]{3,32}$/', $sku)) {
            $errors['sku'] = 'SKU must be 3-32 uppercase alphanumeric characters or hyphens';
        }

        $title = trim((string)($data['title'] ?? ''));
        if ($title === '' || mb_strlen($title) > 150) {
            $errors['title'] = 'Title is required and must be <= 150 chars';
        }

        if (!array_key_exists('stock', $data) || !is_int($data['stock'])) {
            $errors['stock'] = 'Stock must be an integer';
        } else {
            try {
                self::validateStock($data['stock']);
            } catch (\InvalidArgumentException $e) {
                $errors['stock'] = $e->getMessage();
            }
        }

        if ($errors !== []) {
            throw new ValidationException($errors);
        }

        return [
            'sku'   => $sku,
            'title' => $title,
            'stock' => (int)$data['stock'],
        ];
    }
}