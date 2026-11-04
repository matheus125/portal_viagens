# 04 - Mapeamento de Rotas

## Resumo

Confirmadas 81 declaracoes de rota Slim. Muitas sao aliases com ou sem barra final. Endpoints canonicos sugeridos devem consolidar essas duplicidades.

## Rotas publicas

| Metodo | URI | Handler | Middleware | Resposta | Novo endpoint/tela |
|---|---|---|---|---|---|
| GET | `/admin/login`, `/admin/login/`, `/login`, `/login/` | `AuthController::loginForm` | nenhum | HTML login | `/login` SPA |
| POST | `/admin/login`, `/admin/login/`, `/login`, `/login/` | `AuthController::login` | CSRF | redirect | `POST /api/v1/auth/login` |
| GET | `/admin/forgot`, `/admin/forgot/`, `/forgot`, `/forgot/` | `AuthController::forgotForm` | nenhum | HTML forgot | `/forgot-password` SPA |
| POST | `/admin/forgot`, `/admin/forgot/`, `/forgot`, `/forgot/` | `AuthController::forgot` | CSRF | redirect | `POST /api/v1/auth/forgot-password` |

## Rotas autenticadas web

| Metodo | URI | Handler | Perfil | Tela | Regra/observacao | Novo endpoint/tela |
|---|---|---|---|---|---|---|
| GET | `/`, `/dashboard`, `/admin`, `/admin/index` | `DashboardController::index` | autenticado | dashboard | mostra login se nao autenticado | `GET /api/v1/dashboard` |
| GET | `/admin/logout`, `/logout` | `AuthController::logout` | autenticado | n/a | logout via GET | `POST /api/v1/auth/logout` |
| GET | `/admin/usuarios` | closure/User | autenticado/inadmin | users | lista usuarios | `GET /api/v1/usuarios` |
| GET | `/admin/usuarios/create` | closure/User | autenticado/inadmin | users-create | formulario | rota Vue `/usuarios/novo` |
| POST | `/admin/usuarios/create` | closure/User | autenticado/inadmin + CSRF | n/a | cria usuario e atualiza tipo/status | `POST /api/v1/usuarios` |
| GET | `/admin/usuarios/:iduser` | closure/User | autenticado/inadmin | users-update | detalhe para edicao | `GET /api/v1/usuarios/{id}` |
| POST | `/admin/usuarios/:iduser` | closure/User | autenticado/inadmin + CSRF | n/a | atualiza usuario | `PUT /api/v1/usuarios/{id}` |
| GET | `/admin/usuarios/:iduser/password` | closure/User | autenticado/inadmin | users-password | formulario senha | rota Vue dialog |
| POST | `/admin/usuarios/:iduser/password` | closure/User | autenticado/inadmin + CSRF | n/a | altera senha | `PUT /api/v1/usuarios/{id}/password` |
| GET | `/admin/usuarios/:iduser/delete` | closure/User | autenticado/inadmin | n/a | altera dados usando GET | `DELETE /api/v1/usuarios/{id}` |
| GET | `/admin/empresas` | closure/Colaboradores | autenticado | empresas | lista empresas | `GET /api/v1/empresas` |
| GET | `/admin/empresa/create` | closure/Colaboradores | autenticado | empresa-create | formulario | rota Vue `/empresas/nova` |
| POST | `/admin/empresa/create` | closure/Colaboradores | autenticado + CSRF | n/a | cria empresa | `POST /api/v1/empresas` |
| GET | `/admin/empresas/:id` | closure/Colaboradores | autenticado | empresa-create | edicao | `GET /api/v1/empresas/{id}` |
| POST | `/admin/empresas/:id` | closure/Colaboradores | autenticado + CSRF | n/a | atualiza empresa | `PUT /api/v1/empresas/{id}` |
| GET | `/admin/empresas/:id/delete` | closure/Colaboradores | autenticado | n/a | altera dados usando GET | `DELETE /api/v1/empresas/{id}` |
| GET | `/admin/passageiros` | closure/Passageiros | autenticado | passageiros | lista passageiros | `GET /api/v1/passageiros` |
| GET | `/admin/passageiros/create` | closure/Passageiros | autenticado | passageiros-create | formulario | rota Vue `/passageiros/novo` |
| POST | `/admin/passageiros/create` | closure/Passageiros | autenticado + CSRF ou JSON | n/a | cria passageiro | `POST /api/v1/passageiros` |
| GET | `/admin/passageiros/:id_passageiros` | closure/Passageiros | autenticado | passageiros-update | edicao | `GET /api/v1/passageiros/{id}` |
| POST | `/admin/passageiros/:id_passageiros` | closure/Passageiros | autenticado + CSRF | n/a | atualiza passageiro | `PUT /api/v1/passageiros/{id}` |
| GET | `/admin/passageiros/:id_passageiros/delete` | closure/Passageiros | autenticado | n/a | altera dados usando GET | `DELETE /api/v1/passageiros/{id}` |
| GET | `/admin/orcamentos` | closure/Orcamentos | autenticado | orcamentos | lista cotacoes | `GET /api/v1/orcamentos` |
| GET | `/admin/orcamentos/create` | closure/Orcamentos | autenticado | orcamentos-create | formulario | rota Vue `/orcamentos/novo` |
| POST | `/admin/orcamentos/salvar` | closure/Orcamentos | autenticado + CSRF ou JSON | n/a/JSON | cria orcamento | `POST /api/v1/orcamentos` |
| GET | `/admin/orcamentos/:id` | closure/Orcamentos | autenticado | orcamentos-update | edicao | `GET /api/v1/orcamentos/{id}` |
| POST | `/admin/orcamentos/:id` | closure/Orcamentos | autenticado + CSRF ou JSON | n/a/JSON | atualiza orcamento | `PUT /api/v1/orcamentos/{id}` |
| GET | `/admin/orcamentos/:id/delete` | closure/Orcamentos | autenticado | n/a | altera dados usando GET | `DELETE /api/v1/orcamentos/{id}` |
| GET | `/admin/viagens` | `ViagensController::index` | autenticado | viagens | lista | `GET /api/v1/viagens` |
| GET | `/admin/viagens/create` | `ViagensController::create` | autenticado | viagens-create | formulario | rota Vue `/viagens/nova` |
| POST | `/admin/viagens/create` | `ViagensController::store` | autenticado + CSRF | n/a | cria solicitacao | `POST /api/v1/viagens` |
| GET | `/admin/viagens/:id` | `ViagensController::show` | autenticado | viagens-detail | detalhe | `GET /api/v1/viagens/{id}` |
| POST | `/admin/viagens/:id/analisar` | `ViagensController::analyze` | autenticado + CSRF | n/a | status `Em analise` | `POST /api/v1/viagens/{id}/analisar` |
| POST | `/admin/viagens/:id/aprovar` | `ViagensController::approve` | autenticado + CSRF | n/a | status `Aprovada` | `POST /api/v1/viagens/{id}/aprovar` |
| POST | `/admin/viagens/:id/financeiro` | `ViagensController::finance` | autenticado + CSRF | n/a | cria receber se nao existe | `POST /api/v1/viagens/{id}/validar-financeiro` |
| POST | `/admin/viagens/:id/emitir` | `ViagensController::emit` | autenticado + CSRF | n/a | cria emissao/ticket/status | `POST /api/v1/viagens/{id}/emitir` |
| POST | `/admin/viagens/:id/cancelar` | `ViagensController::cancel` | autenticado + CSRF | n/a | status `Cancelada` | `POST /api/v1/viagens/{id}/cancelar` |
| GET | `/admin/viagens/:id/pdf` | `ViagensController::pdf` | autenticado | PDF | comprovante | `GET /api/v1/viagens/{id}/comprovante.pdf` |
| GET | `/admin/financeiro` | `FinanceiroController::index` | Admin/Financeiro/Supervisor | financeiro | lista e resumo | `GET /api/v1/financeiro` |
| POST | `/admin/financeiro/create` | `FinanceiroController::store` | Admin/Financeiro/Supervisor + CSRF | n/a | cria lancamento | `POST /api/v1/financeiro` |
| POST | `/admin/financeiro/:id/pagar` | `FinanceiroController::pay` | Admin/Financeiro/Supervisor + CSRF | n/a | marca pago | `POST /api/v1/financeiro/{id}/pagar` |
| POST | `/admin/financeiro/:id/cancelar` | `FinanceiroController::cancel` | Admin/Financeiro/Supervisor + CSRF | n/a | cancela | `POST /api/v1/financeiro/{id}/cancelar` |
| GET | `/admin/relatorios` | `RelatoriosController::index` | Admin/Financeiro/Supervisor/Consultor | relatorios | dashboards tabulares | `GET /api/v1/relatorios/*` |
| GET | `/admin/relatorios/:tipo/:formato` | `RelatoriosController::export` | Admin/Financeiro/Supervisor/Consultor | download | PDF/CSV/Excel | `GET /api/v1/relatorios/{tipo}.{formato}` |
| GET | `/admin/configuracoes` | `ConfiguracoesController::index` | Administrador | configuracoes | formulario | `GET /api/v1/configuracoes` |
| POST | `/admin/configuracoes` | `ConfiguracoesController::save` | Administrador + CSRF | n/a | upsert configs | `PUT /api/v1/configuracoes` |

## API atual

| Metodo | URI | Handler | Autenticacao | Resposta | Problema | Novo endpoint |
|---|---|---|---|---|---|---|
| GET | `/api/v1/dashboard` | `ApiController::dashboard` | token opcional em config | JSON | se `api.token` vazio fica publico | manter com Sanctum |
| GET | `/api/v1/viagens` | `ApiController::viagens` | token opcional em config | JSON | sem paginacao/filtro | `GET /api/v1/viagens` |
| GET | `/api/v1/financeiro` | `ApiController::financeiro` | token opcional em config | JSON | dados financeiros podem ficar publicos se token vazio | `GET /api/v1/financeiro` |

## Aliases e duplicidades

- Barras finais duplicadas em login, forgot, dashboard e modulos.
- `/admin/users*` redireciona para `/admin/usuarios*`.
- `/admin/cotacoes` redireciona para `/admin/orcamentos`.
- `/admin/viajantes` redireciona para `/admin/passageiros`.
- `/admin/empresa` redireciona para `/admin/viagens`, possivelmente legado/confuso.

## Rotas inseguras ou com erro potencial

- Exclusoes por GET: empresas, passageiros, orcamentos e usuarios.
- Logout por GET.
- API aceita token em query string.
- API fica sem autenticacao quando `api.token` nao existe ou esta vazio.
