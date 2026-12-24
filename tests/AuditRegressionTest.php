<?php

declare(strict_types=1);

namespace GouveaTech\Charts\Tests;

use DOMDocument;
use DOMElement;
use DOMXPath;
use GouveaTech\Charts\BarChartRenderer;
use GouveaTech\Charts\ChartPoint;
use GouveaTech\Charts\ChartSeries;
use GouveaTech\Charts\Kpi;
use GouveaTech\Charts\KpiRenderer;
use GouveaTech\Charts\Internal\ChartText;
use GouveaTech\Charts\SparklineRenderer;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/** Regressions for the defects reproduced by the independent audit GT-FRAMEWORK-058. */
final class AuditRegressionTest extends TestCase
{
    /** A1: every text element follows the surrounding text colour, like the bars, so dark themes stay readable. */
    public function testEveryTextElementUsesCurrentColor(): void
    {
        $series = new ChartSeries('Pedidos', [new ChartPoint('Jan', 3), new ChartPoint('Fev', 5)]);
        foreach ([
            (new KpiRenderer())->render(new Kpi('Pedidos', '24', 'Contexto'))->toString(),
            (new BarChartRenderer())->render($series, 'Barras', 'Dados sintéticos')->toString(),
        ] as $markup) {
            $texts = $this->xpath($markup)->query('//svg:text');
            self::assertNotFalse($texts);
            self::assertGreaterThan(0, $texts->length);
            foreach ($texts as $text) {
                self::assertInstanceOf(DOMElement::class, $text);
                self::assertSame('currentColor', $text->getAttribute('fill'));
            }
        }
    }

    /** A2: label and number columns are clipped viewports that never intersect the bar area. */
    public function testBarTextColumnsAreClippedOutsideThePlot(): void
    {
        foreach ([320, 640, 1600] as $width) {
            $series = new ChartSeries('S', [
                new ChartPoint(str_repeat('W', 40), 10),
                new ChartPoint(str_repeat('東', 30), 1.2345678901234567e20),
                new ChartPoint(str_repeat('😀', 20), PHP_INT_MAX),
            ]);
            $xpath = $this->xpath((new BarChartRenderer($width))->render($series, 'Barras', 'D')->toString());
            $columns = $xpath->query('/svg:svg/svg:svg');
            $bars = $xpath->query('/svg:svg/svg:rect');
            self::assertNotFalse($columns);
            self::assertNotFalse($bars);
            self::assertSame(2, $columns->length);
            $labels = $columns->item(0);
            $numbers = $columns->item(1);
            self::assertInstanceOf(DOMElement::class, $labels);
            self::assertInstanceOf(DOMElement::class, $numbers);
            self::assertSame('hidden', $labels->getAttribute('overflow'));
            self::assertSame('hidden', $numbers->getAttribute('overflow'));
            $labelsEnd = (float) $labels->getAttribute('x') + (float) $labels->getAttribute('width');
            $numbersStart = (float) $numbers->getAttribute('x');
            self::assertSame($width, (int) ($numbersStart + (float) $numbers->getAttribute('width')));
            foreach ($bars as $bar) {
                self::assertInstanceOf(DOMElement::class, $bar);
                $start = (float) $bar->getAttribute('x');
                self::assertLessThan($start, $labelsEnd);
                self::assertLessThan($numbersStart, $start + (float) $bar->getAttribute('width'));
            }
            // Long labels are shortened with an ellipsis; the complete pairs stay in the description.
            foreach ($this->texts($xpath, '/svg:svg/svg:svg[1]/svg:text/text()') as $visible) {
                self::assertStringEndsWith('…', $visible);
            }
            $description = $this->text($xpath, '/svg:svg/svg:desc');
            self::assertStringContainsString(str_repeat('W', 40) . ': 10', $description);
        }
    }

    /** A3: a long KPI value is never cut; its font shrinks and, past 18 px, its glyphs are fitted to the width. */
    public function testLongKpiValuesAreFittedNotTruncated(): void
    {
        $short = $this->xpath((new KpiRenderer())->render(new Kpi('Pedidos', '24'))->toString());
        $value = $this->element($short, '//svg:text[2]');
        self::assertInstanceOf(DOMElement::class, $value);
        self::assertSame('32', $value->getAttribute('font-size'));
        self::assertFalse($value->hasAttribute('textLength'));

        $medium = $this->xpath((new KpiRenderer())->render(new Kpi('Receita', 'R$ 123.456.789.012,34'))->toString());
        $value = $this->element($medium, '//svg:text[2]');
        self::assertInstanceOf(DOMElement::class, $value);
        self::assertLessThan(32, (int) $value->getAttribute('font-size'));
        self::assertGreaterThanOrEqual(18, (int) $value->getAttribute('font-size'));
        self::assertSame('R$ 123.456.789.012,34', $value->textContent);

        $long = str_repeat('8', 80);
        $huge = $this->xpath((new KpiRenderer())->render(new Kpi(str_repeat('Rótulo longo ', 8), $long))->toString());
        $value = $this->element($huge, '//svg:text[2]');
        $label = $this->element($huge, '//svg:text[1]');
        self::assertInstanceOf(DOMElement::class, $value);
        self::assertInstanceOf(DOMElement::class, $label);
        self::assertSame('18', $value->getAttribute('font-size'));
        self::assertSame('296', $value->getAttribute('textLength'));
        self::assertSame('spacingAndGlyphs', $value->getAttribute('lengthAdjust'));
        self::assertSame($long, $value->textContent);
        self::assertStringEndsWith('…', $label->textContent);
        self::assertSame(str_repeat('Rótulo longo ', 8), $this->text($huge, '//svg:title'));
    }

    /** A4: the visible number keeps its order of magnitude instead of being cut to a misleading prefix. */
    public function testVisibleBarNumbersKeepTheirMagnitude(): void
    {
        $series = new ChartSeries('S', [
            new ChartPoint('a', 1.2345678901234567e20),
            new ChartPoint('b', PHP_INT_MAX),
            new ChartPoint('c', 1234567890),
            new ChartPoint('d', 0.1 + 0.2),
        ]);
        $xpath = $this->xpath((new BarChartRenderer())->render($series, 'Barras', 'D')->toString());
        self::assertSame(['1.235e+20', '9.223e+18', '1234567890', '0.3'], $this->texts($xpath, '/svg:svg/svg:svg[2]/svg:text/text()'));
        $description = $this->text($xpath, '/svg:svg/svg:desc');
        self::assertStringContainsString('b: 9223372036854775807', $description);
        self::assertStringContainsString('a: 1.2345678901234567e+20', $description);
    }

    /** A5: negative zero is printed as zero. */
    public function testNegativeZeroIsPrintedAsZero(): void
    {
        $markup = (new BarChartRenderer())->render(new ChartSeries('S', [new ChartPoint('a', -0.0), new ChartPoint('b', 2)]), 'T', 'D')->toString();
        self::assertStringNotContainsString('-0', $markup);
        self::assertStringContainsString('a: 0.0', $markup);
    }

    /** A6: a caller description within its documented 8000 bytes renders with a full 50-point series. */
    public function testMaximalDocumentedInputsRender(): void
    {
        $points = [];
        for ($i = 0; $i < ChartSeries::MAX_POINTS; $i++) {
            $points[] = new ChartPoint(str_repeat('a', 118) . sprintf('%02d', $i), -1.7976931348623157e308);
        }
        $series = new ChartSeries(str_repeat('s', 120), $points);
        $description = str_repeat('d', 8000);
        $sparkline = (new SparklineRenderer())->render($series, str_repeat('t', 240), $description)->toString();
        $bars = (new BarChartRenderer())->render(new ChartSeries($series->label, array_map(
            static fn (ChartPoint $p): ChartPoint => new ChartPoint($p->label, 1.7976931348623157e308),
            $points
        )), str_repeat('t', 240), $description)->toString();
        foreach ([$sparkline, $bars] as $markup) {
            $document = new DOMDocument();
            self::assertTrue($document->loadXML($markup, LIBXML_NONET));
            self::assertStringContainsString(str_repeat('a', 118) . '49', $markup);
        }

        $this->expectException(InvalidArgumentException::class);
        (new SparklineRenderer())->render($series, 'T', str_repeat('d', 8001));
    }

    /** @return iterable<string, array{string}> */
    public static function invisibleTexts(): iterable
    {
        yield 'zero width space' => ["\u{200B}"];
        yield 'no-break and ideographic spaces' => ["\u{00A0}\u{3000}"];
        yield 'byte order mark' => ["\u{FEFF}"];
        yield 'bidi controls' => ["\u{202E}\u{2066}"];
        yield 'combining marks only' => ["\u{0301}\u{0308}"];
    }

    /** A7: text that is only spaces, format characters or combining marks would give an empty accessible name. */
    #[DataProvider('invisibleTexts')]
    public function testInvisibleOnlyTextIsRejected(string $text): void
    {
        foreach ([
            static fn () => new ChartPoint($text, 1),
            static fn () => new ChartSeries($text, [new ChartPoint('a', 1)]),
            static fn () => new Kpi($text, '1'),
            static fn () => new Kpi('a', $text),
            static fn () => (new SparklineRenderer())->render(new ChartSeries('s', [new ChartPoint('a', 1)]), $text, 'd'),
            static fn () => (new SparklineRenderer())->render(new ChartSeries('s', [new ChartPoint('a', 1)]), 't', $text),
        ] as $factory) {
            try {
                $factory();
                self::fail('Invisible-only text was accepted.');
            } catch (InvalidArgumentException $e) {
                self::assertStringContainsString('visible character', $e->getMessage());
            }
        }
        self::assertSame('a' . $text, (new ChartPoint('a' . $text, 1))->label);
    }

    private function element(DOMXPath $xpath, string $expression): DOMElement
    {
        $nodes = $xpath->query($expression);
        self::assertNotFalse($nodes);
        $node = $nodes->item(0);
        self::assertInstanceOf(DOMElement::class, $node);

        return $node;
    }

    private function text(DOMXPath $xpath, string $expression): string
    {
        return $this->element($xpath, $expression)->textContent;
    }

    /** @return list<string> */
    private function texts(DOMXPath $xpath, string $expression): array
    {
        $nodes = $xpath->query($expression);
        self::assertNotFalse($nodes);
        $texts = [];
        foreach ($nodes as $node) {
            $texts[] = (string) $node->nodeValue;
        }

        return $texts;
    }

    private function xpath(string $markup): DOMXPath
    {
        $document = new DOMDocument();
        self::assertTrue($document->loadXML($markup, LIBXML_NONET));
        $xpath = new DOMXPath($document);
        $xpath->registerNamespace('svg', 'http://www.w3.org/2000/svg');

        return $xpath;
    }

    /** A8: width estimation segments emoji per pictograph on every PCRE2 version (PHP 8.1–8.3 merge them in \\X). */
    public function testTextWidthSegmentationIsPortable(): void
    {
        self::assertEqualsWithDelta(39.0, ChartText::estimatedWidth(str_repeat("\u{1F600}", 3), 10.0), 0.001);
        self::assertEqualsWithDelta(13.0, ChartText::estimatedWidth("\u{1F468}\u{200D}\u{1F469}\u{200D}\u{1F467}", 10.0), 0.001);
        self::assertEqualsWithDelta(13.0, ChartText::estimatedWidth("\u{1F44D}\u{1F3FD}", 10.0), 0.001);
        self::assertEqualsWithDelta(6.2, ChartText::estimatedWidth("e\u{301}", 10.0), 0.001);
        self::assertSame('e' . "\u{301}" . 'e' . "\u{301}" . '…', ChartText::fitLabel(str_repeat("e\u{301}", 10), 23.0, 10.0));
    }
}
