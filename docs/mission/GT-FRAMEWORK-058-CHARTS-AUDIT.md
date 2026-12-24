# GT-FRAMEWORK-058-CHARTS-AUDIT — Auditoria independente P2 do Charts

**Retomada**
- Feito e provado: 8 defeitos (D1–D8) reproduzidos e corrigidos em `63be58c` + `dad2e89`, com regressões; CI 51672148293 11/11 no SHA funcional `dad2e89`.
- Decisões fechadas: contratos públicos preservados; responsividade fica com CSS do consumidor (CSP estrita); nenhuma alegação de conformidade WCAG.
- Bloqueio atual: nenhum.
- Próximo passo: missão P3/P4 (tag `v0.1.0`, GitHub Release, Packagist) sobre o SHA funcional aprovado.

## 1. Identificação

| Item | Valor |
|---|---|
| Repositório | https://github.com/gouveatech/charts |
| Pacote | `gouveatech/charts` 0.1.0 (candidato) |
| Implementação P1 (Capivara) | `3cbffb8925aa8f445bcfbfcb12b281e6250972ac` (CI 51667524129, 11/11) |
| Auditor | Claudinho (Claude Code), independente da P1 |
| SHA funcional aprovado | `dad2e8920800b56ec0bd678c67386dcc5d1affca` (correções em `63be58c` + `dad2e89`) |
| Data | 24/12/2026 |

## 2. Escopo auditado

- **Arquitetura:** conformidade com o roadmap (SVG servidor para KPIs, sparklines e barras simples; wrapper JS adiado), contratos públicos (`ChartPoint`, `ChartSeries`, `ChartSize`, `Kpi`, três renderizadores), dependência única de runtime `gouveatech/ui ^0.1.1`, separação dados/renderização (`Internal/ChartText`, `Internal/SvgDocument` como único construtor de `TrustedHtml`), PHP 8.1–8.5.
- **Segurança adversarial:** injeção SVG/HTML em título, descrição e rótulos; atributos; UTF-8 inválido, surrogates, controles, não-caracteres, bidi; NaN/INF, ±1.79e308, `PHP_INT_MIN/MAX`, `-0.0`; 0, 1, 50 e 51 pontos; listas não sequenciais; limites de dimensão; XML de saída.
- **Acessibilidade:** `role="img"`, `<title>`, `<desc>`, nome acessível, representação textual, contraste medido no Chrome em tema claro e escuro, larguras de 320 a 1600 px.
- **Funcionalidade:** KPI, sparkline (um ponto, constante, negativos, zero), barras (zero, limites, precisão).
- **Integração:** consumidor Composer descartável com Core e UI públicos do Packagist.

## 3. Achados e correções

Todos são defeitos reais e corrigíveis (D1–D7 encontrados na auditoria, D8 pela matriz da CI); todos foram corrigidos (Política de Correção Integral). Nenhum contrato público mudou.

| ID | Severidade | Defeito reproduzido | Causa | Correção | Regressão |
|---|---|---|---|---|---|
| D1 | Alta (acessibilidade) | Em tema escuro, rótulos e números ficavam pretos sobre `#111` (Chrome: `fill rgb(0,0,0)`, contraste ≈1,1:1), enquanto as barras seguiam a cor do texto | `<text>` sem `fill`; o padrão SVG é preto | `fill="currentColor"` em todo texto | `testEveryTextElementUsesCurrentColor` |
| D2 | Alta (visual/integridade) | Rótulos invadiam as barras: em 320 px o rótulo ia até x=121 com a barra começando em 114; CJK até 169; em 640 px, 214/232 contra 192 | Recorte por contagem de bytes/caracteres, sem considerar largura renderizada, e texto sem área de recorte | Colunas de rótulo e número em `<svg overflow="hidden">` aninhados, disjuntos da área das barras; reticência por largura estimada por grafema | `testBarTextColumnsAreClippedOutsideThePlot` |
| D3 | Média | `R$ 1.234.567.890,00` no KPI alcançava 316 de 320 px (fora da margem de 12 px); valores maiores eram cortados silenciosamente | Fonte fixa de 32 px | Fonte reduz proporcionalmente até 18 px; se ainda exceder, `textLength`+`lengthAdjust`; o valor nunca é truncado | `testLongKpiValuesAreFittedNotTruncated` |
| D4 | Alta (dado enganoso) | Barra de `1.2345678901234567e20` exibia `1.23456789012…` e `PHP_INT_MAX` exibia `9223372036854…`, sem expoente: magnitude falsa | Truncamento da string JSON | `compactValue()`: até 10 caracteres exatos; acima, 4 algarismos significativos com expoente (`1.235e+20`, `9.223e+18`); valor exato preservado em `<desc>` | `testVisibleBarNumbersKeepTheirMagnitude` |
| D5 | Baixa | `-0.0` aparecia como `-0.0` | `json_encode` preserva o sinal do zero | Normalização do zero antes da formatação | `testNegativeZeroIsPrintedAsZero` |
| D6 | Média (contrato documentado) | Descrição de 7999 bytes (limite documentado: 8000), ou de ~1530 bytes com 50 rótulos de 120 bytes, era recusada | O texto composto (descrição + resumo da série) era validado contra 8000 | `SvgDocument::MAX_COMPOSED_DESCRIPTION = 16384`; a descrição do chamador continua limitada a 8000 | `testMaximalDocumentedInputsRender` |
| D7 | Média (acessibilidade) | Texto só com ZWSP, NBSP, espaço ideográfico, BOM, controles bidi ou marcas combinantes era aceito, gerando nome acessível vazio | A validação aceitava qualquer caractere imprimível | Exige ao menos um caractere visível (`[^\p{Z}\p{Cf}\p{M}\s]`) | `testInvisibleOnlyTextIsRejected` (provedor com 5 casos × 6 campos) |
| D8 | Média (portabilidade) | Encontrado pela CI de `63be58c`: em Windows com PHP 8.1, 8.2 e 8.3, um rótulo de 20 emojis não recebia reticência (`Failed asserting that '😀…😀' ends with "…"`). Reproduzido localmente: PHP 8.3 (PCRE2 10.42) conta `😀😀😀` como **1** grafema `\X`; PHP 8.5 conta 3 | O PCRE2 anterior à 10.43 junta pictogramas consecutivos num só `\X`, e a estimativa caía de 312 px para 15,6 px | Segmentação própria e portável: código-base + marcas, seletores de variação, modificadores de tom e sequências ZWJ | `testTextWidthSegmentationIsPortable` |

### Verificado sem defeito

- NaN, INF, caracteres de controle, UTF-8 inválido e surrogates recusados.
- Rótulos hostis (`<script>`, `"><a href=javascript:…>`, `]]>`, entidades) escapados; XML válido; 0 `script`, 0 `a`.
- 51 pontos, arrays não sequenciais e dimensões fora dos limites recusados.
- Geometria da sparkline correta com ±1.79e308 e `PHP_INT_MIN`; XML válido.
- Não-caracteres U+FDD0/U+1FFFE aceitos e válidos em XML.
- Saída sem `style`, `script`, `href` ou atributos controlados pelo usuário.

## 4. Prova das regressões

- `src/` original de `3cbffb8` com a suíte nova: **10 falhas e 1 erro**, cobrindo os 7 testes de auditoria D1–D7.
- D8: `63be58c` falhou na CI em Windows com PHP 8.1, 8.2 e 8.3 (run 51671686976). A causa foi reproduzida localmente no PHP 8.3.
- `src/` final: **28 testes, 234 asserções, todos aprovados** no PHP 8.5.13 e também nos PHP 8.1.25, 8.2 e 8.3 locais (PCRE2 10.39, 10.40 e 10.42).

## 5. Qualidade local (PHP 8.5.13, Windows)

`composer check` aprovado com:

- `composer validate --strict`;
- lint de 18 arquivos;
- PHPUnit 28/234;
- PHPStan no nível máximo, sem erros, ignores ou baseline;
- `composer audit` sem advisories;
- `examples/basic.php` executado.

Code Audit (`gtaudit scan`): 0 achados. `git-meta origin/main..HEAD`: sem achados de autoria.

## 6. Homologação no Chrome

Página sintética servida localmente (`php -S 127.0.0.1`, encerrado ao final), com 13 SVG: KPIs, sparklines e barras em 320, 390, 768, 1024, 1280 e 1600 px, rótulos longos, CJK, emoji e `W` maiúsculos.

| Medida | Antes (3cbffb8) | Depois |
|---|---|---|
| Cor do texto em tema escuro | `rgb(0,0,0)` sobre `#111` | `rgb(238,238,238)`, contraste 16,3:1 |
| Contraste mínimo do texto, tema claro | — | 17,4:1 |
| Sobreposição coluna × barra | presente (ex.: 7 px em 320, 22–40 px em 640) | 0 em todas as larguras |
| Texto fora da própria coluna (tema claro) | — | 0 |

Após a primeira medição, um rótulo de 22 `W` excedia a estimativa em 7,9–30,8 px e era cortado pelo recorte, sem reticência e sem sobreposição. A estimativa passou a contar W, M, @, %, Œ e Æ como 1 em e as demais maiúsculas como 0,8 em; na medição final, nenhum texto excede a coluna.

## 7. Integração (consumidor descartável)

Consumidor Composer limpo, com Charts pelo repositório local e dependências públicas do Packagist:

- `gouveatech/core v0.1.0`, `gouveatech/ui v0.1.1`, `gouveatech/design-system v0.1.0`, `psr/container 2.0.2`;
- 3 SVG gerados com XML válido, com autoload padrão e com `--classmap-authoritative`;
- `examples/basic.php` executado no consumidor;
- `composer audit` sem advisories;
- `gouveatech/assets`, `gouveatech/datalayer` e `gouveatech/datagrid` ausentes: nenhum é exigido.

## 8. CI

| Commit | Run | Resultado |
|---|---|---|
| `63be58c` | 51671686976 | **falha** 8/11: Windows com PHP 8.1, 8.2 e 8.3 (D8) |
| `dad2e89` (**funcional aprovado**) | 51672148293 | **sucesso 11/11**: PHP 8.1–8.5 em Ubuntu e Windows, mais Code Audit e git-meta |

Cada job de PHP executa `composer check`: validate --strict, lint, PHPUnit com `--fail-on-skipped`, PHPStan no nível máximo, `composer audit` e o exemplo.

## 9. Limitações materiais

São limitações comprovadas, não defeitos pendentes.

- **Largura estimada:** a largura do texto é estimada, sem métricas da fonte do consumidor. Uma fonte muito larga pode cortar um rótulo na borda da coluna sem reticência. A sobreposição continua impossível por construção.
- **KPI no limite:** um valor próximo de 80 bytes é comprimido horizontalmente por `textLength`, o que reduz a legibilidade. O texto integral fica no `<desc>`.
- **Responsividade:** largura e altura são atributos fixos em pixels. Sem `style` inline (CSP estrita), cabe ao consumidor aplicar `.gt-chart { max-width: 100%; height: auto; }`, como documentado em `docs/INTEGRATION.md`. Sem esse CSS, um SVG de 1600 px gera rolagem horizontal em viewport menor.
- **Bidi dentro de texto visível:** é aceito e escapado, mas pode reordenar visualmente um rótulo (spoofing). Isso está registrado no `THREAT-MODEL.md`.
- **Tecnologias assistivas:** não houve teste com NVDA, JAWS, VoiceOver ou TalkBack. Contraste e layout foram medidos automaticamente no Chrome. **Não se declara conformidade WCAG.**
- **NTFS:** os arquivos foram criados pelo processo do usuário `User`. O proprietário NTFS dos artefatos não foi verificado individualmente.

## 10. Veredito

**CHARTS P2 — APROVADO PARA RELEASE**, sobre o SHA funcional `dad2e8920800b56ec0bd678c67386dcc5d1affca`.

- Oito defeitos foram corrigidos, cada um com regressão.
- Os contratos públicos foram preservados e nenhuma dependência nova foi introduzida.
- A CI está verde em 11/11.
- As limitações materiais estão documentadas.

Nenhuma tag, GitHub Release ou cadastro no Packagist foi criado nesta missão. Isso fica para a P3/P4.
