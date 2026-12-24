# Threat model

## Assets and boundaries

The primary asset is the integrity of SVG markup embedded in an application page or exported document. Applications pass untrusted labels, descriptions and numeric measurements to the package; the package returns `TrustedHtml` to the UI renderer.

| Threat | Mitigation | Regression evidence |
|---|---|---|
| Markup injection through a title, description, series or point label | Printable UTF-8 validation and `gouveatech/ui` escaping in SVG text nodes | `SparklineRendererTest`, `BarChartRendererTest` |
| Attribute or element injection | Fixed SVG templates; values are emitted only into bounded numeric attributes; no caller-defined attributes | Renderer DOM/XML tests and hostile-label tests |
| Non-finite values corrupt SVG coordinates | Reject NaN and infinity; normalized sparkline geometry; finite-coordinate guard | `ChartSeriesTest`, renderer tests |
| Resource exhaustion by extreme input | At most 50 points, 120-byte labels, 240-byte titles, bounded descriptions and dimensions | `ChartSeriesTest`, configuration tests |
| Negative values misrepresented by simple bars | Bar renderer rejects negative values explicitly | `BarChartRendererTest` |
| Empty accessible name through invisible-only text | Every text field must contain a visible character | `AuditRegressionTest` |
| Overlapping or misleading visible text (labels over bars, truncated magnitudes) | Clipped text columns, width-based ellipsis, exponent-preserving compact numbers | `AuditRegressionTest` |

## Residual risks

- `TrustedHtml` is a trust declaration, not a sanitizer; applications must preserve the UI package's documented boundary.
- SVG support and accessibility announcements vary across email clients, PDF exporters and assistive technologies. The package's automated XML checks do not replace manual screen-reader testing.
- Bidirectional override characters inside otherwise visible text are accepted and rendered escaped; they can reorder the visible label (spoofing). Applications that display untrusted labels should normalize or reject them.
- The application owns the correctness, privacy and tenant scope of the measurements supplied to a renderer.
