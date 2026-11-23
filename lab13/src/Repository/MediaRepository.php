<?php
declare(strict_types=1);

namespace App\Repository;

use App\Validation\MediaValidator;
use PDO;

final readonly class MediaRepository
{
    public function __construct(private PDO $pdo) {}

    /**
     * @return list<array<string, mixed>>
     */
    public function all(?string $type = null): array
    {
        $normalizedType = $type !== null ? strtolower(trim($type)) : '';

        if ($normalizedType !== '' && in_array($normalizedType, MediaValidator::ALLOWED_TYPES, true)) {
            $stmt = $this->pdo->prepare(
                'SELECT id, catalog_no, title, type, available, created_at, updated_at
                 FROM media
                 WHERE type = :type
                 ORDER BY id DESC'
            );
            $stmt->execute(['type' => $normalizedType]);
            return $stmt->fetchAll();
        }

        $stmt = $this->pdo->query(
            'SELECT id, catalog_no, title, type, available, created_at, updated_at
             FROM media
             ORDER BY id DESC'
        );

        return $stmt->fetchAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, catalog_no, title, type, available, created_at, updated_at
             FROM media
             WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    /**
     * @param array{catalog_no: string, title: string, type: string, available: int} $data
     */
    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO media (catalog_no, title, type, available)
             VALUES (:catalog_no, :title, :type, :available)'
        );
        $stmt->execute([
            'catalog_no' => $data['catalog_no'],
            'title'      => $data['title'],
            'type'       => $data['type'],
            'available'  => $data['available'],
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * @param array{catalog_no: string, title: string, type: string, available: int} $data
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE media
             SET catalog_no = :catalog_no,
                 title = :title,
                 type = :type,
                 available = :available
             WHERE id = :id'
        );
        $stmt->execute([
            'id'         => $id,
            'catalog_no' => $data['catalog_no'],
            'title'      => $data['title'],
            'type'       => $data['type'],
            'available'  => $data['available'],
        ]);

        return $stmt->rowCount() > 0 || $this->find($id) !== null;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM media WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}