# Charts P1 — agent context

- PHP `>=8.1 <8.6`; no Node.js or JavaScript dependency.
- P1 public types: `ChartPoint`, `ChartSeries`, `ChartSize`, `Kpi`, `KpiRenderer`, `SparklineRenderer` and `BarChartRenderer`.
- Runtime dependency: `gouveatech/ui:^0.1.1 || ^0.2.0` for the public `TrustedHtml` contract.
- Render only structured, bounded data. Never pass unescaped strings to `TrustedHtml::fromTrustedSource()`.
- Static SVG supports sparklines and non-negative simple bars. Negative bars, interactive charts, data fetching and dashboard/calendar composition are outside P1.
- P2 audit (GT-FRAMEWORK-058): text uses `currentColor`; bar text lives in clipped columns; visible text must contain a visible character; see `docs/mission/GT-FRAMEWORK-058-CHARTS-AUDIT.md`.
- Run `composer check` and `php examples/basic.php` before review. The mission report is `docs/mission/GT-FRAMEWORK-057-CHARTS-P1.md`.
