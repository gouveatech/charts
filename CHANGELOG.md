# Changelog

## 0.2.0 — 2026-12-28

- The license is now source-available under MIT + Commons Clause 1.0 + GouveaTech Commercial Integration and
  Attribution Addendum 1.0. Earlier releases (`v0.1.0`) remain under their original MIT terms.
- Composer requirements now accept the source-available releases of: `gouveatech/ui` ^0.1.1 || ^0.2.0.
- PHP code, APIs and behavior are unchanged.

## 0.1.0 — 2026-12-24

First stable release. Implementation GT-FRAMEWORK-057; independent audit GT-FRAMEWORK-058 approved functional commit `dad2e89`. See [docs/RELEASE-NOTES-v0.1.0.md](docs/RELEASE-NOTES-v0.1.0.md).

- Added validated chart series, server-generated SVG sparklines and horizontal bars, and a display-ready KPI image.
- Returned generated output as `GouveaTech\Ui\Html\TrustedHtml` with escaped labels and accessible descriptions.
- Added P1 tests, a synthetic usage example and integration/security documentation.

### Fixed — GT-FRAMEWORK-058 P2 audit

- SVG text now uses `fill="currentColor"`, so labels and values follow the host text color in dark themes instead of defaulting to black.
- Bar labels and values are drawn in clipped columns outside the plot area and can no longer overlap the bars; labels are shortened by estimated rendered width with an ellipsis.
- Long KPI values are shrunk (down to 18 px) and, if still too wide, compressed with `textLength` instead of being clipped.
- Visible bar numbers longer than 10 characters use four significant digits with their exponent (for example `1.235e+20`) instead of a truncated digit string; the exact value stays in `<desc>`.
- Negative zero is printed as `0`.
- Text width estimation uses its own code-point clustering, because PCRE2 before 10.43 (PHP 8.1–8.3 builds) merges consecutive emoji into one `\X` grapheme and underestimated their width.
- A caller description up to the documented 8000 bytes is accepted with a maximal series; the composed SVG description limit is 16384 bytes.
- Text containing only invisible characters (spaces, format controls, combining marks) is rejected, so every chart has a perceivable accessible name.
