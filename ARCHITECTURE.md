# Architecture

## P1 pipeline

```text
application measurements
  -> ChartPoint / ChartSeries (typed data and bounds)
  -> SparklineRenderer, BarChartRenderer or KpiRenderer (presentation and geometry)
  -> SvgDocument (fixed SVG shell, escaped title and description)
  -> UI TrustedHtml (safe composition in a page)
```

Data objects contain labels and numeric values only. Renderers own layout and produce deterministic markup; they do not fetch, format or authorize records. `SvgDocument` is the single internal boundary that declares the generated SVG trusted.

## Public contracts

- `ChartPoint(string $label, int|float $value)` validates printable UTF-8 and finite numbers.
- `ChartSeries(string $label, array $points)` accepts a dense ordered list of 1–50 `ChartPoint` values.
- `ChartSize(int $width, int $height)` bounds custom sparkline dimensions.
- `SparklineRenderer(?ChartSize $size = null)::render(ChartSeries, string $title, string $description): TrustedHtml` supports negative and constant values.
- `BarChartRenderer(int $width = 640, int $rowHeight = 28)::render(ChartSeries, string $title, string $description): TrustedHtml` supports non-negative values and displays categories and values in input order.
- `Kpi(string $label, string $value, ?string $context = null)` holds a display-ready value; `KpiRenderer::render(Kpi): TrustedHtml` emits a compact SVG image.

P1 intentionally has no global registry, mutable state, database coupling or client-side renderer. One chart object owns one render call.

## Deferred contracts

The roadmap's optional interactive wrapper can be added in a later phase through `gouveatech/assets` ImportMap support. UI Live frames, DataLayer aggregation, DataGrid summaries and `Money` adapters remain application-level integrations until separately scoped. The package does not introduce a generic multi-series grammar, chart plugin system, calendar or dashboard API in P1.
