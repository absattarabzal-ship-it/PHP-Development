<?php
declare(strict_types=1);

namespace Tests\Unit;

use App\Exception\ValidationException;
use App\Validation\ProductValidator;
use PHPUnit\Framework\TestCase;

final class ProductValidatorTest extends TestCase
{
    public function testAcceptsMinimumStock(): void
    {
        self::assertSame(1, ProductValidator::validateStock(1));
    }

    public function testAcceptsMaximumStock(): void
    {
        self::assertSame(1000, ProductValidator::validateStock(1000));
    }

    public function testAcceptsTypicalStock(): void
    {
        self::assertSame(500, ProductValidator::validateStock(500));
    }

    public function testRejectsBelowMinimumStock(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        ProductValidator::validateStock(0);
    }

    public function testRejectsAboveMaximumStock(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        ProductValidator::validateStock(1001);
    }

    public function testRejectsEmptyTitleOrBadSkuOnJsonBoundary(): void
    {
        $this->expectException(ValidationException::class);
        ProductValidator::validatePayload([
            'sku'   => 'x',
            'title' => '',
            'stock' => 10,
        ]);
    }

    public function testRejectsNonIntStockTypesOnJsonBoundary(): void
    {
        foreach (['50', null, [10]] as $badValue) {
            try {
                ProductValidator::validatePayload([
                    'sku'   => 'PRD-800',
                    'title' => 'Mechanical Keyboard',
                    'stock' => $badValue,
                ]);
                self::fail('Expected ValidationException');
            } catch (ValidationException $e) {
                self::assertArrayHasKey('stock', $e->errors);
            }
        }
    }
}