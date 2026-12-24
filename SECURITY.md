# Security policy

## Reporting

Report vulnerabilities privately through GitHub's “Report a vulnerability” feature at <https://github.com/gouveatech/charts/security/advisories/new>. Do not open a public issue.

## Supported versions

| Version | Supported |
|---|---|
| 0.1.x | Yes |

## Scope and guarantees

- Labels, titles and descriptions must be printable UTF-8 and are escaped for SVG text before markup is marked trusted.
- Numeric observations must be finite. The series is limited to 50 points; text and SVG dimensions are bounded.
- Bars accept non-negative observations. User input never controls element names, attributes, classes, SVG URLs, scripts, styles or CSS selectors.
- The renderers return trusted markup only after constructing the complete SVG from fixed templates and escaped text.
- This library emits no JavaScript and performs no database access, authorization or tenant lookup.

`TrustedHtml::fromTrustedSource()` is not a sanitizer. The application must not pass unrelated markup to that UI API. Charts accepts structured data only and escapes the textual fields it renders.
