<?php

declare(strict_types=1);

namespace GouveaTech\Charts\Tests;

use GouveaTech\Charts\ChartPoint;
use GouveaTech\Charts\ChartSeries;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class ChartSeriesTest extends TestCase
{
    public function testSeriesKeepsOrderedTypedPoints(): void
    {
        $series = new ChartSeries('Pedidos', [new ChartPoint('Jan', 3), new ChartPoint('Fev', -1.5)]);

        self::assertCount(2, $series->points);
        self::assertSame('Fev', $series->points[1]->label);
        self::assertSame(-1.5, $series->points[1]->value);
    }

    public function testRejectsEmptySparseOrOversizedSeries(): void
    {
        foreach ([[], [1 => new ChartPoint('Jan', 1)], array_fill(0, 51, new ChartPoint('Jan', 1))] as $points) {
            try {
                new ChartSeries('Pedidos', $points);
                self::fail('Invalid series was accepted.');
            } catch (InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function testRejectsInvalidTextAndNonFiniteValues(): void
    {
        foreach ([static fn () => new ChartPoint("bad\x00label", 1), static fn () => new ChartPoint("\xFF", 1), static fn () => new ChartPoint('NaN', INF)] as $create) {
            try {
                $create();
                self::fail('Invalid chart point was accepted.');
            } catch (InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function testRejectsObjectsThatAreNotPoints(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new ChartSeries('Pedidos', [new \stdClass()]);
    }
}
