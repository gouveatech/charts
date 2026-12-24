<?php

declare(strict_types=1);

namespace GouveaTech\Charts;

use GouveaTech\Charts\Internal\SvgDocument;
use GouveaTech\Ui\Html\Escaper;
use GouveaTech\Ui\Html\TrustedHtml;

/** Render a display-ready KPI as a small server-generated SVG image. */
final class KpiRenderer
{
    public function render(Kpi $kpi): TrustedHtml
    {
        $size = new ChartSize(320, 96);
        $body = '<text x="12" y="24" font-size="14">' . Escaper::text($kpi->label) . '</text>'
            . '<text x="12" y="68" font-size="32" font-weight="700">' . Escaper::text($kpi->value) . '</text>';
        $description = $kpi->value . ($kpi->context === null ? '' : '. ' . $kpi->context);

        return SvgDocument::render($size, $kpi->label, $description, $body);
    }
}
