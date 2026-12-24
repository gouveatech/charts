<?php

declare(strict_types=1);

namespace GouveaTech\Charts;

use GouveaTech\Charts\Internal\ChartText;
use GouveaTech\Charts\Internal\SvgDocument;
use GouveaTech\Ui\Html\Escaper;
use GouveaTech\Ui\Html\TrustedHtml;
use InvalidArgumentException;

/** Render non-negative observations as a horizontal SVG bar chart. */
final class BarChartRenderer
{
    private readonly int $width;

    private readonly int $rowHeight;

    public function __construct(int $width = 640, int $rowHeight = 28)
    {
        if ($width < 320 || $width > 1600 || $rowHeight < 24 || $rowHeight > 36) {
            throw new InvalidArgumentException('Bar chart width must be 320–1600 and row height 24–36 pixels.');
        }

        $this->width = $width;
        $this->rowHeight = $rowHeight;
    }

    public function render(ChartSeries $series, string $title, string $description): TrustedHtml
    {
        ChartText::assert($description, 'Chart description', 8000);
        $values = [];
        foreach ($series->points as $point) {
            if ($point->value < 0) {
                throw new InvalidArgumentException('Bar charts accept only non-negative values.');
            }
            $values[] = (float) $point->value;
        }

        $height = 40 + (count($series->points) * $this->rowHeight);
        $size = new ChartSize($this->width, $height);
        $labelColumn = min(180, (int) floor($this->width * 0.32));
        $plotStart = $labelColumn + 12;
        $plotWidth = $this->width - $plotStart - 100;
        $valueStart = $plotStart + $plotWidth + 4;
        $valueWidth = $this->width - $valueStart;
        $maxValue = max(1.0, ...$values);
        $labels = '';
        $bars = '';
        $numbers = '';
        $summary = [];

        foreach ($series->points as $index => $point) {
            $baseline = 24 + ($index * $this->rowHeight);
            $barY = $baseline - 10;
            $barWidth = ($values[$index] / $maxValue) * $plotWidth;
            $short = ChartText::fitLabel($point->label, (float) ($labelColumn - 4), 12.0);
            $pointSummary = $point->label . ': ' . ChartText::value($point->value);
            $summary[] = $pointSummary;
            $labels .= '<text x="8" y="' . $baseline . '" text-anchor="start" font-size="12" fill="currentColor"><title>'
                . Escaper::text($pointSummary) . '</title>' . Escaper::text($short) . '</text>';
            $bars .= '<rect x="' . $plotStart . '" y="' . $barY . '" width="' . ChartText::coordinate($barWidth)
                . '" height="16" rx="4" fill="currentColor"><title>' . Escaper::text($pointSummary) . '</title></rect>';
            $numbers .= '<text x="' . ($valueWidth - 8) . '" y="' . $baseline . '" text-anchor="end" font-size="12" fill="currentColor"><title>'
                . Escaper::text($pointSummary) . '</title>' . Escaper::text(ChartText::compactValue($point->value)) . '</text>';
        }

        // Nested viewports clip each text column, so no label or number can be drawn over the bars.
        $body = '<svg x="0" y="0" width="' . ($plotStart - 4) . '" height="' . $height . '" overflow="hidden">' . $labels . '</svg>'
            . $bars
            . '<svg x="' . $valueStart . '" y="0" width="' . $valueWidth . '" height="' . $height . '" overflow="hidden">' . $numbers . '</svg>';

        $accessibleDescription = trim($description . ' ' . $series->label . ': ' . implode('; ', $summary));
        return SvgDocument::render($size, $title, $accessibleDescription, $body);
    }
}
