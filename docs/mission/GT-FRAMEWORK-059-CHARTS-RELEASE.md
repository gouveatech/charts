# GT-FRAMEWORK-059-CHARTS-RELEASE — Release e publicação Packagist do Charts 0.1.0

**Retomada**
- Feito e provado: `gouveatech/charts` v0.1.0 com tag anotada, GitHub Release, Packagist, hook único funcionando, consumidor público e regressão publicada; tudo verde.
- Decisões fechadas: a tag aponta para o commit documental `5503096`, sem diferença funcional em relação ao `dad2e89` auditado; a Release foi publicada pelo `release.yml` com `GITHUB_TOKEN`.
- Bloqueio atual: nenhum.
- Próximo passo: nenhum nesta frente. Mudança futura exige nova versão (0.1.1+), nunca mover a tag.

## 1. Identificação

| Item | Valor |
|---|---|
| Pacote | `gouveatech/charts` v0.1.0 (MIT, PHP `>=8.1 <8.6`) |
| Repositório | https://github.com/gouveatech/charts |
| SHA funcional auditado (P2, GT-FRAMEWORK-058) | `dad2e8920800b56ec0bd678c67386dcc5d1affca` (CI 51672148293, 11/11) |
| Commit de release, alvo da tag | `5503096e05a5451ace84454e6dccbe5cc8e3d554` (CI 51673161693, 11/11) |
| Objeto da tag anotada `v0.1.0` | `77e476ff628b5bc5e698ed037bbbd55cb2b1e764` (tagger Angelo Gouvea, identidade noreply oficial) |
| GitHub Release | https://github.com/gouveatech/charts/releases/tag/v0.1.0 (id 496646358, estável, não é rascunho nem pré-release, publicada em 2026-12-24T21:53:28Z) |
| Packagist | https://packagist.org/packages/gouveatech/charts |
| Agente | Claudinho (Claude Code) |

## 2. Verificação inicial

Antes de criar qualquer objeto:

- `git ls-remote --tags` estava vazio;
- a API de Releases devolvia `[]`;
- `repo.packagist.org/p2/gouveatech/charts.json` respondia 404.

Não havia publicação anterior.

## 3. Preparação P3

O commit `5503096` (`chore(release): prepare Charts 0.1.0`) mudou apenas documentação:

- `CHANGELOG.md` datado (`0.1.0 — 2026-12-24`);
- `README.md` com instalação, CSS responsivo e link para as notas;
- `SECURITY.md` com versões suportadas;
- novo `docs/RELEASE-NOTES-v0.1.0.md`, com as limitações da P2 e sem alegar conformidade WCAG.

Prova de que não há diferença funcional: `git diff dad2e89 5503096 -- composer.json composer.lock src examples tests scripts phpunit.xml.dist phpstan.neon.dist .gitattributes` está vazio. O mesmo teste roda dentro do `release.yml` antes de publicar. Entre os dois commits mudaram só `CHANGELOG.md`, `README.md`, `SECURITY.md`, `docs/RELEASE-NOTES-v0.1.0.md` e o relatório da P2.

O `composer.json` não mudou. A única dependência de runtime continua `gouveatech/ui ^0.1.1`.

## 4. Tag, Release e artefato

- A tag foi criada localmente sobre `5503096` e enviada só como `refs/tags/v0.1.0`. Nenhuma tag existente foi movida.
- O commit `794fd3c` adicionou `.github/workflows/release.yml`. Depois da CI 51673409518 (11/11), o workflow 51673514876:
  - conferiu que a tag é anotada, que aponta para `5503096` e que não há diferença funcional;
  - gerou o ZIP com `git archive`;
  - publicou a Release com o token do repositório.
- Uma execução posterior (51674254676) encontrou a Release existente e não alterou nada.

| Artefato | Bytes | SHA-256 |
|---|---|---|
| `gouveatech-charts-v0.1.0.zip` (Release) | 21.731 | `1b09b7067bfc72717a0250a9f06ba5984fad5fca64e36d5a4ff8f154c7044b2f` |
| `gouveatech-charts-v0.1.0.zip.sha256` | 95 | contém o hash acima; `sha256sum -c` OK |
| Dist do Packagist (zipball do GitHub de `5503096`) | 21.783 | `9dc52d31e96be261f7d96d9e6e1b133217b6c01dfbbe3e327b0d20d1adcf3ce5` |

**Integridade:** os 21 arquivos distribuídos são idênticos, por `diff -r`, ao `git archive v0.1.0` no ZIP da Release, no zipball do Packagist e no `vendor/gouveatech/charts` instalado. O conjunto é `ARCHITECTURE.md`, `CHANGELOG.md`, `LICENSE`, `README.md`, `SECURITY.md`, `THREAT-MODEL.md`, `composer.json`, `docs/` (sem `ai/` e `mission/`), `examples/` e `src/`. Testes, CI, scripts e o lock ficam fora por `export-ignore`.

## 5. As seis evidências P4 (procedimento GT-FRAMEWORK-055)

1. **Cadastro público:** submetido em https://packagist.org/packages/submit pela sessão já autorizada do proprietário, sem token novo. O nome resolvido foi `gouveatech/charts` e o repositório canônico é `https://github.com/gouveatech/charts`.
2. **Versão indexada e SHA correto:** em `p2/gouveatech/charts.json`, a `v0.1.0` tem source = dist = `5503096e05a5451ace84454e6dccbe5cc8e3d554`, dist `api.github.com/repos/gouveatech/charts/zipball/5503096…` e require `php >=8.1 <8.6`, `gouveatech/ui ^0.1.1`.
3. **Auto-updated:** a página do pacote mostra "This package is auto-updated." Isso só foi aceito junto com as evidências 4 e 5 abaixo.
4. **Webhook funcional:**
   - logo após o cadastro, a página mostrava "not auto updated";
   - o GitHub Hook Sync (`/trigger-github-sync/`) criou um **único** hook, `729460890`, para `https://packagist.org/api/github` (eventos push e repository_advisory);
   - entregas registradas: ping `5afbc4bc-ffe4-11f1-9669-4ba877697b31` (18:52:47) e push `08e5d022-ffe5-11f1-848d-57aa56f2cc0c` (18:57:39), ambas com sucesso;
   - o push de `1a98023` atualizou `dev-main` do Packagist para `1a98023179aff263110661eea4421f1072229e6d`, igual ao `main` do GitHub, em segundos.
5. **Instalação pública pelo Composer:** veja a seção 6.
6. **Integridade da distribuição:** veja a seção 4.

## 6. Homologação Composer

**Consumidor limpo, sem repositórios path ou VCS, aliases ou versões dev, com cache limpo:**

- comando: `composer require gouveatech/charts:0.1.0 gouveatech/core:^0.1`;
- resolveu `gouveatech/charts v0.1.0`, `gouveatech/ui v0.1.1`, `gouveatech/design-system v0.1.0`, `gouveatech/core v0.1.0` e `psr/container 2.0.2`, todos estáveis por dist ZIP, com source = dist em cada pacote;
- `composer validate --strict` OK; `composer audit --locked` sem advisories;
- smoke dentro de um work unit CLI do Core: KPI (362 bytes), sparkline (417) e barras (1320) com XML válido e `role="img"`, compostos num card da UI pública;
- o smoke passou com autoload PSR-4 padrão e com `--classmap-authoritative`;
- o `examples/basic.php` distribuído também rodou;
- Assets, DataLayer e DataGrid não foram instalados nem exigidos.

**Regressão da suíte da tag contra o pacote distribuído:**

- os 28 testes de `5503096` rodaram contra o `vendor` do Packagist e passaram (234 asserções), localmente e na matriz pública;
- workflow `published.yml`, adicionado em `1a98023`, run 51674145328: **10/10** jobs, PHP 8.1–8.5 em Ubuntu e Windows;
- cada job confere tag anotada → `5503096`, `composer.lock` com `v0.1.0` e source = dist = `5503096`, e `diff -r` do `vendor` contra o `git archive`;
- cada job roda a suíte com autoload padrão e autoritativo e com `--fail-on-skipped`.

## 7. CI e qualidade

| Commit | Conteúdo | Runs |
|---|---|---|
| `5503096` | preparação documental (alvo da tag) | CI 51673161693, 11/11 |
| `794fd3c` | `release.yml` | CI 51673409518, 11/11; Stable release 51673514876, sucesso (publicou) |
| `1a98023` | `published.yml` | CI 51674145286, 11/11; regressão publicada 51674145328, 10/10; Stable release 51674254676, sucesso (sem republicar) |

Code Audit (`gtaudit scan`) deu 0 achados em cada arquivo alterado, e `git-meta origin/main..HEAD` não teve achados antes de cada push. Todos os commits e a tag usam apenas a identidade oficial, sem coautoria.

## 8. Limitações

Vêm da P2, sem defeito pendente, e estão registradas nas notas da release:

- a largura do texto é estimada; um rótulo pode ser cortado na borda da coluna, sem sobrepor a barra;
- valor de KPI perto de 80 bytes é comprimido horizontalmente;
- a responsividade depende de CSS do consumidor (sem `style` inline, para CSP estrita);
- caracteres bidi dentro de texto visível são aceitos;
- não houve teste com leitor de tela e não há declaração de conformidade WCAG.

O proprietário NTFS dos artefatos locais não foi verificado individualmente; o processo rodou como `User`.

## 9. Veredito

**CHARTS v0.1.0 PUBLICADO E HOMOLOGADO NO PACKAGIST.**
