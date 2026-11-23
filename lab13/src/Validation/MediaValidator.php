<?php
declare(strict_types=1);

namespace App\Validation;

final class MediaValidator
{
    public const array ALLOWED_TYPES = ['book', 'film', 'music', 'game', 'podcast'];

    /**
     * @param array<string, mixed> $input
     * @return array{0: array<string, string>, 1: array{catalog_no: string, title: string, type: string, available: int}}
     */
    public static function validate(array $input): array
    {
        $catalogNo = strtoupper(trim((string) ($input['catalog_no'] ?? '')));
        $title     = trim((string) ($input['title'] ?? ''));
        $type      = strtolower(trim((string) ($input['type'] ?? '')));
        $available = !empty($input['available']) ? 1 : 0;

        $errors = [];

        if ($catalogNo === '') {
            $errors['catalog_no'] = 'Укажите инвентарный номер (catalog_no).';
        } elseif (mb_strlen($catalogNo) > 30 || !preg_match('/^[A-Z0-9\-_]+$/', $catalogNo)) {
            $errors['catalog_no'] = 'Номер может содержать латиницу, цифры и дефис (до 30 символов).';
        }

        if ($title === '') {
            $errors['title'] = 'Укажите название позиции.';
        } elseif (mb_strlen($title) > 180) {
            $errors['title'] = 'Название не должно превышать 180 символов.';
        }

        if (!in_array($type, self::ALLOWED_TYPES, true)) {
            $errors['type'] = 'Выберите корректный тип медиа: ' . implode(', ', self::ALLOWED_TYPES) . '.';
        }

        $data = [
            'catalog_no' => $catalogNo,
            'title'      => $title,
            'type'       => $type,
            'available'  => $available,
        ];

        return [$errors, $data];
    }
}