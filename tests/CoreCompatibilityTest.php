<?php

declare(strict_types=1);

namespace GouveaTech\Charts\Tests;

use GouveaTech\Charts\ChartPoint;
use GouveaTech\Charts\ChartSeries;
use GouveaTech\Charts\SparklineRenderer;
use GouveaTech\Core\Application\Application;
use GouveaTech\Core\Config\ConfigRepository;
use GouveaTech\Core\Container\Container;
use GouveaTech\Core\Lifecycle\WorkUnitType;
use GouveaTech\Ui\Ui;
use PHPUnit\Framework\TestCase;

final class CoreCompatibilityTest extends TestCase
{
    public function testSvgComposesInsideUiDuringCoreCliWorkUnit(): void
    {
        $application = new Application(new ConfigRepository(['app' => ['name' => 'charts-test']]), new Container());
        $application->boot();

        try {
            $result = $application->run(WorkUnitType::CLI_COMMAND, static function (): string {
                $chart = (new SparklineRenderer())->render(
                    new ChartSeries('Pedidos', [new ChartPoint('Jan', 4), new ChartPoint('Fev', 7)]),
                    'Pedidos por mês',
                    'Dois valores sintéticos.'
                );

                return Ui::create()->scope()->render('card', ['title' => 'Relatório'], ['content' => $chart])->toString();
            });
        } finally {
            $application->shutdown();
        }
        if (!is_string($result)) {
            throw new \UnexpectedValueException('The Core work unit did not return rendered markup.');
        }

        self::assertStringContainsString('<svg ', $result);
        self::assertStringContainsString('Pedidos por mês', $result);
        self::assertStringContainsString('gt-ui-card', $result);
    }
}
