<?php

declare(strict_types=1);

namespace GouveaTech\Charts;

use GouveaTech\Charts\Internal\ChartText;
use GouveaTech\Charts\Internal\SvgDocument;
use GouveaTech\Ui\Html\TrustedHtml;

/** Render one bounded, zero-JavaScript SVG sparkline. */
final class SparklineRenderer
{
    private readonly ChartSize $size;

    public function __construct(?ChartSize $size = null)
    {
        $this->size = $size ?? new ChartSize(160, 48);
    }

    public function render(ChartSeries $series, string $title, string $description): TrustedHtml
    {
        ChartText::assert($description, 'Chart description', 8000);
        $width = $this->size->width;
        $height = $this->size->height;
        $left = 4.0;
        $top = 4.0;
        $plotWidth = $width - 8.0;
        $plotHeight = $height - 8.0;
        $values = array_map(static fn (ChartPoint $point): float => (float) $point->value, $series->points);
        if ($values === []) {
            throw new \LogicException('A validated chart series cannot be empty.');
        }
        $scale = max(1.0, ...array_map(static fn (float $value): float => abs($value), $values));
        $normalized = array_map(static fn (float $value): float => $value / $scale, $values);
        $min = min($normalized);
        $max = max($normalized);
        $span = $max - $min;
        $coordinates = [];
        $count = count($normalized);

        foreach ($normalized as $index => $value) {
            $x = $count === 1 ? $left + ($plotWidth / 2) : $left + ($index * $plotWidth / ($count - 1));
            $y = $span === 0.0 ? $top + ($plotHeight / 2) : $top + (($max - $value) / $span * $plotHeight);
            $coordinates[] = [ChartText::coordinate($x), ChartText::coordinate($y)];
        }

        if ($count === 1) {
            [$x, $y] = $coordinates[0];
            $body = '<circle cx="' . $x . '" cy="' . $y . '" r="3" fill="currentColor" />';
        } else {
            $points = implode(' ', array_map(static fn (array $coordinate): string => $coordinate[0] . ',' . $coordinate[1], $coordinates));
            $body = '<polyline points="' . $points . '" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke" />';
        }

        $valuesText = implode('; ', array_map(
            static fn (ChartPoint $point): string => $point->label . ': ' . ChartText::value($point->value),
            $series->points
        ));
        $accessibleDescription = trim($description . ' ' . $series->label . ': ' . $valuesText);
        return SvgDocument::render($this->size, $title, $accessibleDescription, $body);
    }
}
