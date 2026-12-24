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
        $maxValue = max(1.0, ...$values);
        $body = '';
        $summary = [];

        foreach ($series->points as $index => $point) {
            $baseline = 24 + ($index * $this->rowHeight);
            $barY = $baseline - 10;
            $barWidth = ($values[$index] / $maxValue) * $plotWidth;
            $short = ChartText::shortLabel($point->label, 14);
            $pointSummary = $point->label . ': ' . ChartText::value($point->value);
            $summary[] = $pointSummary;
            $body .= '<text x="8" y="' . $baseline . '" text-anchor="start"><title>' . Escaper::text($pointSummary)
                . '</title>' . Escaper::text($short) . '</text>';
            $body .= '<rect x="' . $plotStart . '" y="' . $barY . '" width="' . ChartText::coordinate($barWidth)
                . '" height="16" rx="4" fill="currentColor"><title>' . Escaper::text($pointSummary) . '</title></rect>';
            $body .= '<text x="' . ($this->width - 8) . '" y="' . $baseline . '" text-anchor="end"><title>'
                . Escaper::text($pointSummary) . '</title>' . Escaper::text(ChartText::shortLabel(ChartText::value($point->value), 14)) . '</text>';
        }

        $accessibleDescription = trim($description . ' ' . $series->label . ': ' . implode('; ', $summary));
        return SvgDocument::render($size, $title, $accessibleDescription, $body);
    }
}
