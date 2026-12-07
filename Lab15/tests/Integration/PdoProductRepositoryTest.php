<?php
declare(strict_types=1);

namespace Tests\Integration;

use App\Exception\ConflictException;
use App\Repository\PdoProductRepository;
use PDO;
use PHPUnit\Framework\TestCase;

final class PdoProductRepositoryTest extends TestCase
{
    private PDO $pdo;
    private PdoProductRepository $repository;

    protected function setUp(): void
    {
        $this->pdo = TestConnection::create();
        $this->pdo->beginTransaction();
        $this->repository = new PdoProductRepository($this->pdo);
    }

    protected function tearDown(): void
    {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
    }

    public function testI1CreateAndReadNormalizesTypes(): void
    {
        $id = $this->repository->create([
            'sku'   => 'INT-801',
            'title' => 'SSD 1TB NVMe',
            'stock' => 75,
        ]);

        $item = $this->repository->findById($id);
        self::assertNotNull($item);
        self::assertSame($id, $item['id']);
        self::assertSame('INT-801', $item['sku']);
        self::assertSame('SSD 1TB NVMe', $item['title']);
        self::assertSame(75, $item['stock']);
    }

    public function testI2DuplicateSkuThrowsConflict(): void
    {
        $this->repository->create([
            'sku'   => 'INT-DUP',
            'title' => 'Webcam HD',
            'stock' => 20,
        ]);

        $this->expectException(ConflictException::class);
        try {
            $this->repository->create([
                'sku'   => 'INT-DUP',
                'title' => 'Webcam 4K',
                'stock' => 30,
            ]);
        } finally {
            $count = (int)$this->pdo->query("SELECT COUNT(*) FROM products WHERE sku = 'INT-DUP'")->fetchColumn();
            self::assertSame(1, $count);
        }
    }

    public function testI3UpdateWithSameValuesDoesNotFail(): void
    {
        $id = $this->repository->create([
            'sku'   => 'INT-SAME',
            'title' => 'Router Wi-Fi 6',
            'stock' => 15,
        ]);

        self::assertTrue($this->repository->update($id, [
            'sku'   => 'INT-SAME',
            'title' => 'Router Wi-Fi 6',
            'stock' => 15,
        ]));
    }
}