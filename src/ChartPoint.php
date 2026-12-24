<?php

declare(strict_types=1);

namespace GouveaTech\Charts;

use GouveaTech\Charts\Internal\ChartText;
use InvalidArgumentException;

/** One named numeric observation. Values are approximate chart data, not money arithmetic. */
final class ChartPoint
{
    public readonly string $label;

    public readonly int|float $value;

    public function __construct(string $label, int|float $value)
    {
        ChartText::assert($label, 'Point label', 120);
        if (!is_finite((float) $value)) {
            throw new InvalidArgumentException('Chart values must be finite numbers.');
        }

        $this->label = $label;
        $this->value = $value;
    }
}
