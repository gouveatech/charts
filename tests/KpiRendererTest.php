<?php

declare(strict_types=1);

namespace GouveaTech\Charts\Tests;

use DOMDocument;
use GouveaTech\Charts\Kpi;
use GouveaTech\Charts\KpiRenderer;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class KpiRendererTest extends TestCase
{
    public function testRendersEscapedAccessibleKpiSvg(): void
    {
        $html = (new KpiRenderer())->render(new Kpi('Receita <mês>', 'R$ 1.250,00', 'Valor sintético do período.'));
        $markup = $html->toString();

        self::assertStringContainsString('viewBox="0 0 320 96"', $markup);
        self::assertStringContainsString('&lt;mês&gt;', $markup);
        self::assertStringNotContainsString('<script', strtolower($markup));
        $document = new DOMDocument();
        self::assertTrue($document->loadXML($markup, LIBXML_NONET));
        $description = $document->getElementsByTagName('desc')->item(0);
        self::assertNotNull($description);
        self::assertStringContainsString('R$ 1.250,00. Valor sintético', $description->textContent);
    }

    public function testRejectsBlankKpiValues(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Kpi('Receita', ' ');
    }
}
