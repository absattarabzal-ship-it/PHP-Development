<?php
declare(strict_types=1);

namespace App\Repository;

use App\Exception\ConflictException;
use App\Model\Product;
use PDO;
use PDOException;

final class PdoProductRepository
{
    public function __construct(private readonly PDO $pdo) {}

    public function list(int $limit = 20, int $offset = 0): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, sku, title, stock FROM products WHERE stock > 0 ORDER BY created_at DESC LIMIT :limit OFFSET :offset'
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return array_map([Product::class, 'normalizeRow'], $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, sku, title, stock FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? Product::normalizeRow($row) : null;
    }

    public function create(array $data): int
    {
        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO products (sku, title, stock) VALUES (:sku, :title, :stock)'
            );
            $stmt->execute([
                ':sku'   => $data['sku'],
                ':title' => $data['title'],
                ':stock' => $data['stock'],
            ]);
            return (int)$this->pdo->lastInsertId();
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new ConflictException('Product with this SKU already exists');
            }
            throw $e;
        }
    }

    public function update(int $id, array $data): bool
    {
        if ($this->findById($id) === null) {
            return false;
        }

        try {
            $stmt = $this->pdo->prepare(
                'UPDATE products SET sku = :sku, title = :title, stock = :stock WHERE id = :id'
            );
            $stmt->execute([
                ':id'    => $id,
                ':sku'   => $data['sku'],
                ':title' => $data['title'],
                ':stock' => $data['stock'],
            ]);
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new ConflictException('Product with this SKU already exists');
            }
            throw $e;
        }
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }
}