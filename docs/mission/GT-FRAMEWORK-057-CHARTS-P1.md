# GT-FRAMEWORK-057-CHARTS-P1

> Retomada: P1 implementada localmente com KPI, sparkline e barras SVG; Core/UI smoke e Composer checks passaram.
> Decisão: `ui` é a única dependência runtime; `assets` e Core não entram no runtime desta fase.
> Bloqueio: o repositório GitHub `gouveatech/charts` não existe; não foi possível publicar o commit nem disparar a CI.
> Próximo passo: disponibilizar o remoto vazio, integrar o commit local, executar push e confirmar a matriz de CI.

## Veredito

**P1 IMPLEMENTADA E HOMOLOGADA LOCALMENTE; PUSH E CI BLOQUEADOS PELO REMOTO AUSENTE.** O código cobre o primeiro núcleo de renderização SVG previsto no roadmap. Não há release, tag ou cadastro Packagist nesta etapa.

## Base canônica e escopo decidido

O [roadmap oficial](../../../docs/framework/ROADMAP.md) define um motor híbrido: SVG gerado em PHP para KPIs, sparklines e barras simples, com wrapper JavaScript progressivo opcional para gráficos interativos avançados. A [sequência técnica](../../../docs/framework/SEQUENCIA-TECNICA.md) coloca UI e Assets como dependências da frente completa, com UI Live, DataLayer e Money como integrações posteriores.

A P1 estabelece o contrato PHP/SVG sem implementar wrapper, dashboard, calendário, consulta de banco ou plugin de terceiros. UI é a única dependência de runtime porque Charts retorna `GouveaTech\Ui\Html\TrustedHtml`. Assets não é necessário para markup SVG autossuficiente; Core permanece dev-only para uma regressão de compatibilidade de work unit. O consumidor transforma dados de DataLayer/DataGrid em séries na camada de aplicação; Charts não acopla os pacotes estáveis nem assume escopo de tenant.

## API e comportamento implementados

- `ChartPoint`: rótulo UTF-8 e valor inteiro/float finito.
- `ChartSeries`: lista ordenada de 1–50 pontos, com limite de 120 bytes por rótulo.
- `ChartSize`: dimensões SVG inteiras limitadas.
- `Kpi` e `KpiRenderer`: valor já formatado pela aplicação; sem regras de moeda no pacote.
- `SparklineRenderer`: valores assinados, séries constantes e série de um ponto.
- `BarChartRenderer`: barras horizontais não negativas; categorias e valores visíveis, com descrições completas.
- Todos os SVGs têm `role="img"`, `<title>` e `<desc>`. Valores e labels são escapados via UI; markup, atributos, classes e geometria não são controlados pelo consumidor.

## Arquivos e integrações

Foram criados `composer.json`, lockfile, CI, licença MIT, segurança, threat model, arquitetura, documentação de acessibilidade e integração, contexto `docs/ai`, exemplo e testes automatizados. Os componentes novos ficam em `src/` e os utilitários de SVG/validação em `src/Internal/`.

O exemplo usa Core UI para compor KPI, sparkline e barra dentro de um card. O teste de compatibilidade executa a composição em `Application::run(WorkUnitType::CLI_COMMAND)`. Não houve mudança em Core, UI, Design System, DataLayer, DataGrid, Assets ou Notifications.

## Qualidade local

Ambiente observado: PHP 8.5.13 no Windows, Composer 2.9.5.

- `composer validate --strict`: aprovado.
- `composer check`: aprovado; lint PHP, PHPUnit, PHPStan máximo sem baseline, Composer audit online e exemplo.
- PHPUnit: 16 testes, 58 asserções, incluindo integração Core/UI.
- `composer dump-autoload --classmap-authoritative --strict-psr`: aprovado; classes Composer otimizadas.
- Integração real com UI `v0.1.1`, Design System `v0.1.0` e Core `v0.1.0` do Packagist; sem path repositories.
- Code Audit: scan de conteúdo sem achados.
- A matriz PHP 8.1–8.5 Ubuntu/Windows está configurada em `.github/workflows/ci.yml`, mas ainda não executou por falta do repositório remoto.

Os testes validam XML SVG, geometria plana, dados de um ponto, pontos/valores inválidos, injeção textual, limites de entrada, KPI e composição Core/UI. Não foram executados leitores de tela, avaliação visual manual, navegadores ou tecnologias assistivas.

## GitHub, catálogo e publicação

A pasta `charts` não existia no workspace. Foi inicializado um repositório local `main` com `origin` configurado para `https://github.com/gouveatech/charts.git`. A consulta GitHub respondeu 404 e a busca por repositório não encontrou resultado. Assim, não há remoto para integrar nem workflow público a consultar.

Commit funcional local: `3cbffb8925aa8f445bcfbfcb12b281e6250972ac`. A consulta ao endpoint do repositório foi repetida em 24/12/2026 pela integração GitHub e retornou HTTP 404. O push e a CI pública continuam bloqueados até existir o repositório remoto.

A seção 30 do [catálogo ADM](../../../docs/inventario/CATALOGO-APLICATIVOS-GOUVEATECH.md) registra a P1 e o bloqueio de transporte. Não se criou tag, release ou versão Packagist.

O catálogo foi commitado e enviado ao ADM no commit `d7af5be95e317fd43593fd08e14bc14476773552`; uma nova consulta confirmou `HEAD == origin/main`. A consulta à API de Actions do ADM para esse SHA retornou zero execuções. Isso não representa nem substitui a CI do Charts, que não pôde ser disparada sem o remoto do pacote.

## Limites desta fase e P2

- Não há gráfico de linhas completo, barras negativas, multi-séries, escalas configuráveis, eixos temporais ou extensões de plugin.
- O wrapper JS opcional via ImportMap/Assets, integrações de agregação com DataLayer/Money, frames UI Live e composições de dashboard ficam para escopo posterior.
- Clientes de e-mail e exportadores PDF variam no suporte a SVG; aplicações que precisem inspeção de dados devem fornecer tabela/texto adjacente.
- A saída tem testes estruturais e de segurança, sem prova manual com leitores de tela.

## Histórico de encerramento

| Evidência | Resultado |
|---|---|
| SHA do commit Charts | Pendente; depende da finalização do primeiro commit local |
| Push e SHA remoto | Bloqueados: `gouveatech/charts` retorna 404 |
| CI pública | Não disparada; workflow preparado localmente |
| Release/Packagist | Não iniciadas, conforme limite P1 |
