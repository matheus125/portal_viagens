# 01 - Visao Geral do Projeto Atual

## Escopo da auditoria

Projeto analisado: `/home/matheus-mota/Desenvolvimento/portal_viagens`.

Esta etapa foi somente de leitura e documentacao. Nenhum arquivo funcional do sistema legado foi alterado, removido ou substituido.

## Confirmado no codigo

- Aplicacao PHP legada com roteamento Slim 2.
- Renderizacao server-side com RainTPL.
- Layout administrativo baseado em AdminLTE, Bootstrap, Bootstrap Icons, Font Awesome, ApexCharts e OverlayScrollbars.
- Banco MySQL identificado pelo schema `crud_passagens` em `sql/001_professional_travel_schema.sql` e pela classe `vendor/API/php-classes/src/DB/Sql.php`.
- Entrada principal em `index.php`, com `session_start()`, autoload Composer e inclusao manual de arquivos em `routes/`.
- Modulos ativos: autenticacao, dashboard, usuarios, empresas, passageiros, orcamentos/cotacoes, viagens, financeiro, relatorios, configuracoes e API REST simples.
- Geracao de PDF com `tecnickcom/tcpdf` no backend e `jsPDF`/`jspdf-autotable` em tela legada.
- Dependencia `amadeus4dev/amadeus-php` instalada, mas sem uso confirmado no codigo proprio analisado.
- Nao foi encontrado `package.json`, Docker Compose, migrations Laravel, PHPUnit, CI/CD ou scheduler/queue.

## Tecnologias e dependencias

Dependencias PHP confirmadas em `composer.json`/`composer.lock`:

- `slim/slim` 2.0.0
- `rain/raintpl` 3.0.0
- `amadeus4dev/amadeus-php` 0.3.0
- `tecnickcom/tcpdf` 6.10.0

Dependencias frontend confirmadas via templates:

- AdminLTE 4
- Bootstrap 5.3.3
- Bootstrap Icons 1.11.3
- Font Awesome
- OverlayScrollbars
- ApexCharts
- jQuery 3.7.1
- Inputmask 5.0.8
- jsPDF 2.5.1
- jspdf-autotable 3.5.28

## Arquitetura atual

- `index.php`: bootstrap HTTP, carrega Slim e todas as rotas.
- `routes/*.php`: define rotas Slim; algumas usam controllers, outras closures com regras embutidas.
- `app/Controllers`: controllers novos/organizados para auth, dashboard, viagens, financeiro, relatorios, configuracoes e API.
- `app/Models`: modelos estaticos para configuracoes, financeiro, relatorios e viagens.
- `vendor/API/php-classes/src`: biblioteca propria/Hcode contendo `Sql`, `Page`, `PageAdmin`, `Model`, `User`, `Colaboradores`, `Passageiros`, `Orcamentos`, `Mailer`.
- `views/admin`: templates RainTPL.
- `views-cache`: cache gerado pelo RainTPL.
- `sql`: schema profissional atual e backup antigo de e-commerce.

## Configuracoes

Confirmado:

- `.htaccess` reescreve todas as requisicoes para `index.php` quando arquivo/diretorio nao existe.
- `index.php` esta com debug Slim habilitado: `$app->config('debug', true)`.
- Banco e credenciais estao hardcoded em `vendor/API/php-classes/src/DB/Sql.php`.
- Existe `mysql.cnf` com credencial/configuracao sensivel. Valores nao foram reproduzidos nesta documentacao.
- Nao ha `.env.example` nem mecanismo padrao de variaveis de ambiente.

## Documentacao existente

O `README.md` aparenta ter sido herdado de um curso/e-commerce Hcode e nao descreve o portal de viagens atual.

## Inferido

- O sistema evoluiu a partir de um projeto de e-commerce/curso PHP e foi adaptado para agencia/gestao de viagens.
- A pasta `vendor/API/php-classes/src` contem codigo de aplicacao, apesar de estar dentro de `vendor`.
- Ha convivencia de codigo antigo com uma camada mais recente em `app/`.

## Precisa ser validado manualmente

- Se `crud_passagens` local corresponde ao banco de producao.
- Se `sql/001_professional_travel_schema.sql` e o schema efetivamente aplicado em producao.
- Se a tela grande `views/admin/empresa.html` ainda e usada por alguma rota externa ou apenas arquivo legado.
- Se dados reais usam as tabelas `reembolsos` e `anexos`, pois existem no SQL, mas nao ha CRUD ativo confirmado.

## Incompleto ou sem uso aparente

- `app/Repositories`, `app/Validators`, `app/Helpers` e varias subpastas de `views/` contem apenas `.gitkeep`.
- `SimplePageController` nao teve rota direta encontrada.
- `Mailer` referencia PHPMailer, mas essa dependencia nao aparece no `composer.json` raiz.
- `amadeus4dev/amadeus-php` esta instalado, mas sem chamada confirmada.
- `sql/backup-final.sql` contem tabelas de e-commerce antigas e parece obsoleto para o dominio atual.
