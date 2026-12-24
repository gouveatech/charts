<?php

declare(strict_types=1);

namespace GouveaTech\Charts\Tests;

use DOMDocument;
use DOMElement;
use GouveaTech\Charts\ChartPoint;
use GouveaTech\Charts\ChartSeries;
use GouveaTech\Charts\ChartSize;
use GouveaTech\Charts\SparklineRenderer;
use GouveaTech\Ui\Html\TrustedHtml;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class SparklineRendererTest extends TestCase
{
    public function testRendersAccessibleSvgWithEscapedDataSummary(): void
    {
        $series = new ChartSeries('Receita & vendas', [new ChartPoint('Jan <um>', -5), new ChartPoint('Fev', 10), new ChartPoint('Mar', 10)]);
        $html = (new SparklineRenderer(new ChartSize(200, 64)))->render($series, 'Tendência <mensal>', 'Valores sintéticos.');

        self::assertInstanceOf(TrustedHtml::class, $html);
        self::assertStringContainsString('role="img"', $html->toString());
        self::assertStringContainsString('&lt;mensal&gt;', $html->toString());
        self::assertStringNotContainsString('<script', strtolower($html->toString()));
        $document = $this->parse($html);
        self::assertSame('svg', $document->documentElement?->localName);
        self::assertSame(1, $document->getElementsByTagName('polyline')->length);
        $description = $document->getElementsByTagName('desc')->item(0);
        $title = $document->getElementsByTagName('title')->item(0);
        self::assertNotNull($description);
        self::assertNotNull($title);
        self::assertStringContainsString('Jan <um>: -5', $description->textContent);
        self::assertStringContainsString('Tendência <mensal>', $title->textContent);
    }

    public function testOnePointAndFlatDataProduceFiniteCoordinates(): void
    {
        $one = (new SparklineRenderer())->render(new ChartSeries('Ponto', [new ChartPoint('Hoje', 7)]), 'Valor', 'Um ponto.');
        $flat = (new SparklineRenderer())->render(new ChartSeries('Plano', [new ChartPoint('A', 0), new ChartPoint('B', 0)]), 'Plano', 'Valores iguais.');

        self::assertStringContainsString('<circle', $one->toString());
        self::assertStringContainsString('points="4,24 156,24"', $flat->toString());
        self::assertStringNotContainsString('NaN', $one->toString());
        self::assertStringNotContainsString('INF', $flat->toString());
    }

    public function testRejectsEmptyDescription(): void
    {
        $this->expectException(InvalidArgumentException::class);
        (new SparklineRenderer())->render(new ChartSeries('Receita', [new ChartPoint('Jan', 1)]), 'Receita', ' ');
    }

    private function parse(TrustedHtml $html): DOMDocument
    {
        $document = new DOMDocument();
        self::assertTrue($document->loadXML($html->toString(), LIBXML_NONET));
        self::assertInstanceOf(DOMElement::class, $document->documentElement);
        return $document;
    }
}
