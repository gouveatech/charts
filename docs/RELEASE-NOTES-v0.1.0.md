# gouveatech/charts v0.1.0

First stable release of the GouveaTech Charts library for PHP 8.1–8.5 (MIT). It renders accessible SVG KPIs, sparklines and simple horizontal bar charts on the server, with no JavaScript, and returns them as `gouveatech/ui` `TrustedHtml`. The only runtime dependency is `gouveatech/ui ^0.1.1`.

## Highlights

- Immutable, validated `ChartPoint`, `ChartSeries`, `ChartSize` and `Kpi` data objects (1–50 points, finite values, bounded labels and dimensions).
- `KpiRenderer`, `SparklineRenderer` (signed values, one-point and constant series) and `BarChartRenderer` (non-negative values).
- Every chart is one image with `role="img"`, a `<title>` and a `<desc>` holding the full label/value pairs.
- Text and shapes use `currentColor`; output has no inline styles, scripts or caller-controlled attributes, so it works under a strict CSP.

## Guarantees and limits

- Labels, titles and descriptions are validated UTF-8, must contain a visible character and are escaped before the SVG is marked trusted.
- Bar labels and values sit in clipped columns that never overlap the bars. Label width is estimated, so an unusually wide font can cut a label at the column edge without an ellipsis.
- KPI values are never truncated; values close to the 80-byte limit are compressed horizontally.
- SVG width and height are fixed pixels; responsive sizing is consumer CSS (for example `.gt-chart { max-width: 100%; height: auto; }`).
- Bidirectional override characters inside visible text are accepted (escaped) and can reorder a label visually.
- Accessibility was checked by automated tests and contrast/layout measurements in Chrome; no screen-reader testing was done and no WCAG conformance is claimed.

## Verification

- Independent audit GT-FRAMEWORK-058 approved functional commit `dad2e8920800b56ec0bd678c67386dcc5d1affca` after fixing eight findings (text color in dark themes, labels over bars, clipped KPI values, truncated magnitudes, negative zero, documented description length, invisible accessible names, emoji segmentation on PCRE2 before 10.43).
- CI: PHP 8.1–8.5 on Ubuntu and Windows (28 tests, 234 assertions), PHPStan max, Composer strict and audit, the example, Code Audit and Git metadata.

## Requirements

`php >=8.1 <8.6` and `gouveatech/ui ^0.1.1`. `gouveatech/core` is suggested for composing fragments in work units.
