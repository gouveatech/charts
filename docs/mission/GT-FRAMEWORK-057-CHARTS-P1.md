# GT-FRAMEWORK-057-CHARTS-P1

> Retomada: P1 publicada em https://github.com/gouveatech/charts (`main` = `808457e`) e CI 51667524129 verde, 11/11 (GT-FRAMEWORK-057-CHARTS-P1-FINAL).
> Decisão: `ui` é a única dependência runtime; `assets` e Core não entram no runtime desta fase.
> Bloqueio: nenhum.
> Próximo passo: auditoria independente P2; sem tag, Release ou Packagist até lá.

## Veredito

**CHARTS P1 PUBLICADA E HOMOLOGADA NO GITHUB** (desbloqueio em GT-FRAMEWORK-057-CHARTS-P1-FINAL, seção "Desbloqueio GitHub e CI"). O código cobre o primeiro núcleo de renderização SVG previsto no roadmap. Não há release, tag ou cadastro Packagist nesta etapa.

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
| SHA do commit Charts | Funcional `3cbffb8925aa8f445bcfbfcb12b281e6250972ac`; documentais `7fd4986`, `808457e` e o desta atualização |
| Push e SHA remoto | `main` local = remoto = `808457ec51dd81a4a9fb4918c02fc0f4d377317e` no primeiro push, sem force push |
| CI pública | [51667524129](https://github.com/gouveatech/charts/actions/runs/51667524129), 11/11 aprovada |
| Release/Packagist | Não iniciadas, conforme limite P1 |

## Desbloqueio GitHub e CI (GT-FRAMEWORK-057-CHARTS-P1-FINAL)

Agente: Claudinho (Claude Code), 24/12/2026.

- **Repositório:** `https://github.com/gouveatech/charts` continuava respondendo 404 (`git ls-remote`). Como o GitHub CLI não está instalado nesta máquina, o repositório foi criado pela sessão GitHub do proprietário já aberta no navegador, que tem permissão na organização. Configuração: organização `gouveatech`, nome `charts`, visibilidade pública, descrição igual à do `composer.json`, sem README, licença ou `.gitignore` automáticos e hash SHA-1. Nenhum token ou credencial foi criado.
- **Push:** o `origin` já era o canônico. Um `git push -u origin main` normal publicou os três commits locais preservados, `3cbffb8`, `7fd4986` e `808457e`. `git ls-remote` confirmou `HEAD` e `refs/heads/main` = `808457ec51dd81a4a9fb4918c02fc0f4d377317e`, igual ao HEAD local.
- **Checagens locais antes do push (PHP 8.5, Windows):** `composer check` passou: validate strict, lint de 17 arquivos, 16 testes com 58 asserções, PHPStan máximo sem erros, audit sem advisories e exemplo renderizado. Code Audit `scan` e `git-meta` não encontraram nada.
- **CI pública:** a [run 51667524129](https://github.com/gouveatech/charts/actions/runs/51667524129), no commit `808457e`, passou em 11 de 11 jobs.
  - PHP 8.1, 8.2, 8.3, 8.4 e 8.5 em Ubuntu e Windows (10 jobs). Os logs conferidos (8.1 Ubuntu, 8.5 Ubuntu e 8.5 Windows) mostram 16 testes com 58 asserções, PHPStan "No errors" e audit sem advisories.
  - O job "Code Audit and Git metadata" teve 0 achados no scan e no git-meta.
- **Correções:** nenhuma foi necessária; a P1 passou como estava.
- **Escopo:** não houve tag, GitHub Release, Packagist nem alteração de produção.
