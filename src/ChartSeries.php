<?php

declare(strict_types=1);

namespace GouveaTech\Charts;

use GouveaTech\Charts\Internal\ChartText;
use InvalidArgumentException;

final class ChartSeries
{
    public const MAX_POINTS = 50;

    /** @var list<ChartPoint> */
    public readonly array $points;

    /** @param array<array-key, mixed> $points */
    public function __construct(public readonly string $label, array $points)
    {
        ChartText::assert($label, 'Series label', 120);
        if (!array_is_list($points) || $points === [] || count($points) > self::MAX_POINTS) {
            throw new InvalidArgumentException('A chart series must contain between 1 and 50 ordered points.');
        }
        foreach ($points as $point) {
            if (!$point instanceof ChartPoint) {
                throw new InvalidArgumentException('Every chart series item must be a ChartPoint.');
            }
        }

        /** @var list<ChartPoint> $points */
        $this->points = $points;
    }
}
