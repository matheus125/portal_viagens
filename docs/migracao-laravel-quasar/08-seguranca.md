# 08 - Seguranca

## Achados

| Severidade | Problema | Arquivo/trecho | Impacto | Exploracao possivel | Correcao recomendada |
|---|---|---|---|---|---|
| Critica | Credenciais de banco hardcoded | `vendor/API/php-classes/src/DB/Sql.php:8-11` e `mysql.cnf` | exposicao de acesso ao banco | leitura do repo/backup permite tentativa de conexao | mover para `.env`, rotacionar credenciais, remover do git |
| Alta | API pode ficar publica quando token nao configurado | `app/Controllers/ApiController.php:35-40` | exposicao de viagens/financeiro/dashboard | acessar `/api/v1/*` sem token se config vazia | exigir Sanctum/autenticacao sempre |
| Alta | Token de API aceito em query string | `ApiController.php:42` | vazamento em logs/historico/browser | URL compartilhada com token | aceitar apenas header Authorization |
| Alta | Recuperacao exibe senha temporaria | `AuthController.php:106-114` | exposao direta de credencial | qualquer pessoa com acesso ao e-mail visualiza/recebe senha no fluxo | enviar link tokenizado expiravel, nunca exibir senha |
| Alta | Exclusoes usando GET | `routes/empresas.php:63`, `routes/orcamentos.php:72`, `routes/passageiros.php:64`, `routes/usuarios.php:90` | CSRF/acidente via link | usuario autenticado clica em link malicioso | usar DELETE/POST com CSRF e confirmacao |
| Media | Debug Slim habilitado | `index.php:11` | exposicao de stacktrace/paths | erros em producao revelam detalhes | `debug=false` por ambiente |
| Media | Autorizacao inconsistente | varias rotas usam apenas `verifyLogin`; outras usam `AuthGuard::requireRole` | usuario admin booleano pode acessar modulos sem granularidade | permissao excessiva | Policies/Gates por acao |
| Media | Validacao backend limitada | models/routes de empresas/orcamentos/viagens/financeiro | dados invalidos/inconsistentes | enviar POST manual sem campos esperados | Form Requests e regras centralizadas |
| Media | Sem protecao de rate limit confirmada | login/API | brute force alem do contador proprio | ataques distribuidos | Laravel RateLimiter |
| Media | Dados sensiveis em configuracoes comuns | `views/admin/configuracoes.html` campos SMTP/WhatsApp/API | usuarios admin veem segredos em claro | vazamento na tela ou backup | secrets em ambiente e mascaramento |
| Media | Dependencias antigas | Slim 2, RainTPL 3, stack Hcode antigo | vulnerabilidades e incompatibilidade PHP | bugs conhecidos/sem manutencao | reconstruir em Laravel atual |
| Baixa | `logout` via GET | `routes/auth.php` | logout involuntario/CSRF | link externo encerra sessao | usar POST |
| Baixa | Auditoria com catch amplo | `AuditService.php` | falhas de auditoria invisiveis | eventos importantes podem nao ser registrados | fallback para log de arquivo/monitoramento |
| Informativa | Hash de senha usa `PASSWORD_DEFAULT` cost 12 | `User::getPasswordHash` | ponto positivo | n/a | manter rehash automatico no Laravel |

## SQL Injection

Confirmado uso frequente de prepared statements com parametros nomeados. Excecao observada: paginacao em `User::getPage` concatena `LIMIT $start, $itemsPerPage`; os valores sao calculados de parametros numericos, mas devem ser normalizados/castados na migracao.

## XSS

RainTPL parece escapar variaveis em muitos contextos, mas ha HTML/JS inline complexo no comprovante legado. Precisa validacao manual com payloads em campos como nomes, observacoes, empresa e destino.

## CSRF

Ha classe `Csrf` e varios formularios usam token. Problemas confirmados:

- Exclusoes por GET nao sao protegidas por CSRF.
- Algumas rotas JSON de orcamentos/passageiros aceitam `application/json` sem CSRF, mas exigem sessao.

## Recomendacoes para o novo projeto

- Laravel Sanctum para SPA.
- CSRF cookie para SPA same-site.
- Policies por model: UsuarioPolicy, EmpresaPolicy, PassageiroPolicy, OrcamentoPolicy, ViagemPolicy, FinanceiroPolicy, ConfiguracaoPolicy.
- Rate limiting em login, forgot e endpoints sensiveis.
- Logs estruturados com contexto e sem segredos.
- Validacao server-side obrigatoria com Form Requests.
- Uploads somente com storage privado, MIME allowlist e tamanho maximo.
- Secrets em `.env`/vault, nunca em tabela editavel.
