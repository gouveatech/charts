# GouveaTech Charts

Accessible server-rendered SVG charts for PHP 8.1–8.5. Version 0.1.0 implements bounded KPIs, sparklines and simple horizontal bars with no JavaScript runtime requirement.

The canonical framework roadmap describes a hybrid engine: PHP-generated SVG for small charts, KPIs and sparklines, followed by an optional progressive JavaScript wrapper for advanced interactive charts. This phase establishes the server SVG contract. The interactive wrapper, calendars and dashboard composition are later work.

## P1 scope

- Immutable, validated `ChartPoint` and `ChartSeries` data objects.
- `SparklineRenderer` for signed finite values, including constant and one-point series.
- `BarChartRenderer` for non-negative values with bounded dimensions and data count.
- `KpiRenderer` for a display-ready KPI value with app-owned formatting.
- SVG output through `gouveatech/ui`'s `TrustedHtml`, with escaped text, an accessible title and a value summary.
- A Core CLI work-unit integration regression, with Core present only in development dependencies.
- No React, Vue, Tailwind, Node.js, database driver or browser code.

## Installation

```sh
composer require gouveatech/charts:^0.2
```

The only runtime dependency is `gouveatech/ui:^0.1.1 || ^0.2.0`. Assets, DataLayer and DataGrid are not required.

## Development setup

```sh
composer install
composer check
```

## Usage

```php
use GouveaTech\Charts\BarChartRenderer;
use GouveaTech\Charts\ChartPoint;
use GouveaTech\Charts\ChartSeries;
use GouveaTech\Charts\Kpi;
use GouveaTech\Charts\KpiRenderer;
use GouveaTech\Charts\SparklineRenderer;

$series = new ChartSeries('Orders', [
    new ChartPoint('Jan', 18),
    new ChartPoint('Feb', 24),
    new ChartPoint('Mar', 21),
]);

$sparkline = (new SparklineRenderer())->render($series, 'Order trend', 'Three monthly totals.');
$bars = (new BarChartRenderer())->render($series, 'Orders by month', 'Monthly totals.');
$kpi = (new KpiRenderer())->render(new Kpi('Orders this month', '24', 'Synthetic monthly total.'));
echo $sparkline->toString();
echo $bars->toString();
echo $kpi->toString();
```

Values are chart measurements, not financial arithmetic. Format money in the application before creating presentation text; the renderers do not convert `Money` values or query a database. For responsive layouts add consumer CSS such as `.gt-chart { max-width: 100%; height: auto; }`; Charts emits no inline styles. Release notes and known limits: [v0.1.0](docs/RELEASE-NOTES-v0.1.0.md). See [integration contracts](docs/INTEGRATION.md), [accessibility](docs/ACCESSIBILITY.md), [architecture](ARCHITECTURE.md) and [security](SECURITY.md).

## License

Starting with `v0.2.0`, this package is source-available under the MIT License, Commons Clause 1.0 and
GouveaTech Commercial Integration and Attribution Addendum 1.0. It permits free use, modification and
integration into commercial software and SaaS, and restricts selling or hosting the package itself or a
substantially equivalent derivative. Earlier releases (`v0.1.0`) remain under their original MIT terms. This is not an
OSI-approved open source license. See [LICENSE](LICENSE).
