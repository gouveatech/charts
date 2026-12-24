<?php

declare(strict_types=1);

namespace GouveaTech\Charts;

use GouveaTech\Charts\Internal\ChartText;

/** A presentation-ready KPI; applications own locale, currency and business formatting. */
final class Kpi
{
    public function __construct(
        public readonly string $label,
        public readonly string $value,
        public readonly ?string $context = null
    ) {
        ChartText::assert($label, 'KPI label', 120);
        ChartText::assert($value, 'KPI value', 80);
        if ($context !== null) {
            ChartText::assert($context, 'KPI context', 240);
        }
    }
}
