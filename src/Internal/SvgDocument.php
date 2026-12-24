<?php

declare(strict_types=1);

namespace GouveaTech\Charts\Internal;

use GouveaTech\Charts\ChartSize;
use GouveaTech\Ui\Html\Escaper;
use GouveaTech\Ui\Html\TrustedHtml;

/** @internal The only constructor of trusted chart SVG markup. */
final class SvgDocument
{
    /**
     * Callers limit their own description to 8000 bytes; renderers append the series label and up to 50
     * label/value pairs (at most about 7.6 KB), so the composed description may exceed the caller's limit.
     */
    public const MAX_COMPOSED_DESCRIPTION = 16384;

    private function __construct()
    {
    }

    public static function render(ChartSize $size, string $title, string $description, string $body): TrustedHtml
    {
        ChartText::assert($title, 'Chart title', 240);
        ChartText::assert($description, 'Chart description', self::MAX_COMPOSED_DESCRIPTION);

        return TrustedHtml::fromTrustedSource(
            '<svg xmlns="http://www.w3.org/2000/svg" class="gt-chart" role="img" focusable="false" width="'
            . $size->width . '" height="' . $size->height . '" viewBox="0 0 ' . $size->width . ' ' . $size->height . '">'
            . '<title>' . Escaper::text($title) . '</title>'
            . '<desc>' . Escaper::text($description) . '</desc>'
            . $body
            . '</svg>'
        );
    }
}
