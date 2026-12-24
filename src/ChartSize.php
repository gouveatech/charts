<?php

declare(strict_types=1);

namespace GouveaTech\Charts;

use InvalidArgumentException;

/** Bounded integer SVG dimensions in CSS pixels. */
final class ChartSize
{
    public function __construct(public readonly int $width, public readonly int $height)
    {
        if ($width < 120 || $width > 1600 || $height < 40 || $height > 4096) {
            throw new InvalidArgumentException('SVG dimensions must be between 120×40 and 1600×4096 pixels.');
        }
    }
}
