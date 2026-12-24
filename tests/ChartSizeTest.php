<?php

declare(strict_types=1);

namespace GouveaTech\Charts\Tests;

use GouveaTech\Charts\ChartSize;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class ChartSizeTest extends TestCase
{
    public function testAcceptsMinimumAndMaximumBounds(): void
    {
        self::assertSame(120, (new ChartSize(120, 40))->width);
        self::assertSame(4096, (new ChartSize(1600, 4096))->height);
    }

    public function testRejectsDimensionsOutsideBounds(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new ChartSize(119, 40);
    }
}
