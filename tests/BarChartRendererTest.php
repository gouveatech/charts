<?php

declare(strict_types=1);

namespace GouveaTech\Charts\Tests;

use DOMDocument;
use GouveaTech\Charts\BarChartRenderer;
use GouveaTech\Charts\ChartPoint;
use GouveaTech\Charts\ChartSeries;
use GouveaTech\Ui\Html\TrustedHtml;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class BarChartRendererTest extends TestCase
{
    public function testRendersBoundedBarsAndAccessibleValues(): void
    {
        $series = new ChartSeries('Volume', [new ChartPoint('Aguardando', 0), new ChartPoint('Concluído', 8)]);
        $html = (new BarChartRenderer(500, 30))->render($series, 'Pedidos', 'Volume por status.');

        self::assertInstanceOf(TrustedHtml::class, $html);
        self::assertStringContainsString('viewBox="0 0 500 100"', $html->toString());
        self::assertStringContainsString('width="0"', $html->toString());
        self::assertStringContainsString('fill="currentColor"', $html->toString());
        self::assertStringContainsString('text-anchor="end"', $html->toString());
        self::assertStringNotContainsString('onclick=', strtolower($html->toString()));
        $document = new DOMDocument();
        self::assertTrue($document->loadXML($html->toString(), LIBXML_NONET));
        self::assertSame(2, $document->getElementsByTagName('rect')->length);
        $description = $document->getElementsByTagName('desc')->item(0);
        self::assertNotNull($description);
        self::assertStringContainsString('Concluído: 8', $description->textContent);
    }

    public function testEscapesHostileSeriesAndPointLabels(): void
    {
        $series = new ChartSeries('Fila <img src=x onerror=alert(1)>', [new ChartPoint('A&B <svg>', 2)]);
        $html = (new BarChartRenderer())->render($series, 'Resumo', 'Só dados sintéticos.');
        $markup = $html->toString();

        self::assertStringNotContainsString('<img', $markup);
        self::assertStringNotContainsString('<svg>', $markup);
        self::assertStringContainsString('&lt;img', $markup);
        self::assertStringContainsString('onerror=alert(1)', $markup); // inert escaped text, never an attribute
        $document = new DOMDocument();
        self::assertTrue($document->loadXML($markup, LIBXML_NONET));
    }

    public function testRejectsNegativeBarsAndInvalidConfiguration(): void
    {
        try {
            (new BarChartRenderer())->render(new ChartSeries('Saldo', [new ChartPoint('Jan', -1)]), 'Saldo', 'Saldo negativo.');
            self::fail('Negative bar value was accepted.');
        } catch (InvalidArgumentException) {
            $this->addToAssertionCount(1);
        }

        $this->expectException(InvalidArgumentException::class);
        new BarChartRenderer(200, 20);
    }

    public function testCapsTheOutputHeightBySeriesAndRowBounds(): void
    {
        $points = array_map(static fn (int $i): ChartPoint => new ChartPoint('Item ' . $i, $i), range(1, ChartSeries::MAX_POINTS));
        $html = (new BarChartRenderer(1600, 36))->render(new ChartSeries('Série', $points), 'Lista', 'Lista sintética.');

        self::assertStringContainsString('height="1840"', $html->toString());
    }
}
