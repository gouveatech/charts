<?php

declare(strict_types=1);

namespace GouveaTech\Charts;

use GouveaTech\Charts\Internal\ChartText;
use GouveaTech\Charts\Internal\SvgDocument;
use GouveaTech\Ui\Html\Escaper;
use GouveaTech\Ui\Html\TrustedHtml;

/** Render a display-ready KPI as a small server-generated SVG image. */
final class KpiRenderer
{
    public function render(Kpi $kpi): TrustedHtml
    {
        $size = new ChartSize(320, 96);
        $available = (float) ($size->width - 24);
        // The label is also the accessible title, so a long visible label is shortened. The value is never
        // shortened: its font shrinks to 18 px and, past that, the glyphs are compressed to the available width.
        $label = ChartText::fitLabel($kpi->label, $available, 14.0);
        $fontSize = 32;
        $estimated = ChartText::estimatedWidth($kpi->value, (float) $fontSize, 0.6);
        if ($estimated > $available) {
            $fontSize = max(18, (int) floor($fontSize * $available / $estimated));
        }
        $fit = ChartText::estimatedWidth($kpi->value, (float) $fontSize, 0.6) > $available
            ? ' textLength="' . (int) $available . '" lengthAdjust="spacingAndGlyphs"'
            : '';
        $body = '<text x="12" y="24" font-size="14" fill="currentColor">' . Escaper::text($label) . '</text>'
            . '<text x="12" y="68" font-size="' . $fontSize . '" font-weight="700" fill="currentColor"' . $fit . '>'
            . Escaper::text($kpi->value) . '</text>';
        $description = $kpi->value . ($kpi->context === null ? '' : '. ' . $kpi->context);

        return SvgDocument::render($size, $kpi->label, $description, $body);
    }
}
