<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use GouveaTech\Charts\BarChartRenderer;
use GouveaTech\Charts\ChartPoint;
use GouveaTech\Charts\ChartSeries;
use GouveaTech\Charts\Kpi;
use GouveaTech\Charts\KpiRenderer;
use GouveaTech\Charts\SparklineRenderer;
use GouveaTech\Ui\Html\TrustedHtml;
use GouveaTech\Ui\Ui;

$series = new ChartSeries('Pedidos por mês', [
    new ChartPoint('Jan', 18),
    new ChartPoint('Fev', 24),
    new ChartPoint('Mar', 21),
]);
$sparkline = (new SparklineRenderer())->render($series, 'Tendência de pedidos', 'Três meses de dados sintéticos.');
$bars = (new BarChartRenderer())->render($series, 'Pedidos por mês', 'Quantidade sintética por mês.');
$kpi = (new KpiRenderer())->render(new Kpi('Total de pedidos', '63', 'Total sintético dos três meses.'));
$page = Ui::create()->scope();

echo $page->render('card', ['title' => 'Pedidos'], [
    'content' => TrustedHtml::join($kpi, $sparkline, $bars),
]);
