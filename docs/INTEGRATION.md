# Integration contracts

| Package | P1 relationship | Boundary |
|---|---|---|
| `gouveatech/ui` | Required runtime dependency | Renderers return UI `TrustedHtml`; applications may pass that value to a UI slot. |
| `gouveatech/design-system` | Indirect through UI | Charts adds no token dependency; SVG uses `currentColor` and an optional fixed `gt-chart` class. |
| `gouveatech/assets` | Optional suggestion | The static SVG requires no asset pipeline. A later wrapper may register external JS through Assets/ImportMap. |
| `gouveatech/core` | No runtime dependency; dev-only compatibility test | The test composes UI and SVG output inside a Core CLI work unit; applications can use the same stateless renderer in any work unit. |
| `gouveatech/datalayer` and `gouveatech/datagrid` | No direct dependency | The application maps an authorized aggregate or summary to `ChartSeries`; Charts never receives a query or record source. |
| UI Live | Deferred | P1 adds no frame, controller or live state. |

The example uses synthetic data and composes SVG through a UI card. It does not connect to persistence or rely on browser JavaScript.
