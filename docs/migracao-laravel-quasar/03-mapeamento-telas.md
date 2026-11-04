# 03 - Mapeamento de Telas

## Inventario de telas ativas ou candidatas

| Tela | URL/rota | Menu | Perfil | Campos/acoes | Arquivos | Chamadas AJAX/API | Problemas | Correspondencia Quasar |
|---|---|---|---|---|---|---|---|---|
| Login | `/admin/login`, `/login` | Publica | publico | login CPF/e-mail, senha, lembrar-me visual, link forgot | `views/admin/login.html` | nenhuma | "Criar nova conta" sem rota confirmada | `pages/auth/LoginPage.vue` |
| Recuperar senha | `/admin/forgot`, `/forgot` | Login | publico | e-mail, gerar senha temporaria | `views/admin/forgot.html` | nenhuma | senha temporaria exibida na tela | `pages/auth/ForgotPasswordPage.vue` |
| Dashboard executivo | `/`, `/dashboard`, `/admin/index` | Home/Dashboard | autenticado | cards de totais, operacao, alertas, grafico | `views/admin/index.html`, `DashboardService` | ApexCharts inline | sem filtros; dados agregados diretos | `pages/dashboard/DashboardPage.vue` |
| Usuarios | `/admin/usuarios` | Cadastros > Usuarios | autenticado/admin | tabela nome/login/e-mail/tipo/status; editar, senha, excluir | `views/admin/users.html` | nenhuma | exclusao via GET; sem paginacao | `pages/usuarios/UsuariosListPage.vue` |
| Criar usuario | `/admin/usuarios/create` | Usuarios | autenticado/admin | nome, telefone, email, login, senha, tipo, status, inadmin | `views/admin/users-create.html` | validacao Bootstrap | validacao backend limitada; sem confirmacao senha | `pages/usuarios/UsuarioFormPage.vue` |
| Editar usuario | `/admin/usuarios/:iduser` | Usuarios | autenticado/admin | nome, login, telefone, email, tipo, status, inadmin | `views/admin/users-update.html` | nenhuma | template antigo com classes mistas | `pages/usuarios/UsuarioFormPage.vue` |
| Alterar senha usuario | `/admin/usuarios/:iduser/password` | Usuarios | autenticado/admin | nova senha, confirmacao | `views/admin/users-password.html` | nenhuma | sem policy granular; forca nao validada | `components/usuarios/PasswordDialog.vue` |
| Empresas e orgaos | `/admin/empresas` | Cadastros > Empresa | autenticado | tabela empresa, contrato/OS, contato, status; novo, editar, excluir | `views/admin/empresas.html` | nenhuma | exclusao via GET; sem paginacao/filtros | `pages/empresas/EmpresasListPage.vue` |
| Criar/editar empresa | `/admin/empresa/create`, `/admin/empresas/:id` | Empresas | autenticado | razao social, codigo, orgao, contrato, UF, OS, consultor, contato, local servico | `views/admin/empresa-create.html` | validacao Bootstrap | alguns campos do banco nao aparecem sempre | `pages/empresas/EmpresaFormPage.vue` |
| Passageiros | `/admin/passageiros` | Cadastros > Passageiros | autenticado | tabela nome/cpf/empresa/status; editar/excluir | `views/admin/passageiros.html` | nenhuma | exclusao via GET; sem busca/paginacao | `pages/passageiros/PassageirosListPage.vue` |
| Criar passageiro | `/admin/passageiros/create` | Passageiros | autenticado | nome, CPF, RG, nascimento, sexo, telefone, e-mail, empresa, cargo, status | `views/admin/passageiros-create.html` | nenhuma | CPF nao validado no backend; e-mail obrigatorio | `pages/passageiros/PassageiroFormPage.vue` |
| Editar passageiro | `/admin/passageiros/:id` | Passageiros | autenticado | mesmos campos de criacao | `views/admin/passageiros-update.html` | nenhuma | sexo vira input texto no update | `pages/passageiros/PassageiroFormPage.vue` |
| Orcamentos | `/admin/orcamentos` | Cadastros > Orcamentos | autenticado | tabela localizador, origem/destino, status, total; editar/excluir | `views/admin/orcamentos.html` | nenhuma | exclusao via GET; sem filtros | `pages/orcamentos/OrcamentosListPage.vue` |
| Criar orcamento | `/admin/orcamentos/create` | Orcamentos | autenticado | empresa, localizador, status, data, origem, destino, duracao, escalas, bagagem, classe, tarifa, taxa, embarque | `views/admin/orcamentos-create.html` | `fetch` JSON para salvar | mistura submit JSON com formulario; usa jQuery/inputmask via CDN | `pages/orcamentos/OrcamentoFormPage.vue` |
| Editar orcamento | `/admin/orcamentos/:id` | Orcamentos | autenticado | mesmos campos | `views/admin/orcamentos-update.html` | `fetch` JSON para atualizar | titulo incorreto "EDITAR PASSAGEIRO"; data formatada no template | `pages/orcamentos/OrcamentoFormPage.vue` |
| Viagens | `/admin/viagens` | Cadastros > Viagens | autenticado | tabela fluxo operacional; nova, detalhe, PDF | `views/admin/viagens.html` | nenhuma | sem filtros/paginacao | `pages/viagens/ViagensListPage.vue` |
| Criar viagem | `/admin/viagens/create` | Viagens | autenticado | empresa, orcamento, origem, destino, datas, companhia, classe, bagagem, escalas, localizador, valor, observacoes, passageiros checkbox | `views/admin/viagens-create.html` | nenhuma | sem validacao backend explicita de campos obrigatorios alem do banco | `pages/viagens/ViagemFormPage.vue` |
| Detalhe da viagem | `/admin/viagens/:id` | Viagens | autenticado | resumo, passageiros, timeline, financeiro, emissoes; analisar, aprovar, financeiro, emitir, cancelar, PDF | `views/admin/viagens-detail.html` | nenhuma | todas as acoes visiveis independentemente do status | `pages/viagens/ViagemDetailPage.vue` |
| Financeiro | `/admin/financeiro` | nao aparece no trecho do menu principal analisado | Admin/Financeiro/Supervisor | resumo, novo lancamento, tabela, pagar, cancelar | `views/admin/financeiro.html` | nenhuma | sem filtros; sem edicao/exclusao formal | `pages/financeiro/FinanceiroPage.vue` |
| Relatorios | `/admin/relatorios` | nao aparece no trecho do menu principal analisado | Admin/Financeiro/Supervisor/Consultor | botoes exportar PDF/CSV/Excel; tabelas viagens/financeiro/destinos | `views/admin/relatorios.html` | downloads GET | Excel e CSV usam mesmo gerador CSV | `pages/relatorios/RelatoriosPage.vue` |
| Configuracoes | `/admin/configuracoes` | nao aparece no trecho do menu principal analisado | Administrador | nome sistema, razao, CNPJ, assinatura PDF, logo, SMTP, WhatsApp token, API aerea, API REST token, tema | `views/admin/configuracoes.html` | nenhuma | campos sensiveis em input comum; sem mascaramento | `pages/configuracoes/ConfiguracoesPage.vue` |
| Empresa/Comprovante legado | sem rota ativa confirmada; arquivo existe | nao confirmado | nao confirmado | modal de relatorio, selecao de passageiros/destinos, PDF browser | `views/admin/empresa.html`, `front_atual.html` | jsPDF local no browser | 1232 linhas, regras no frontend, dados estaticos/dinamicos mistos | migrar apenas regras confirmadas para componentes separados |

## Rotas sem telas proprias

- Variacoes publicas `/usuarios`, `/empresas`, `/orcamentos`, `/financeiro`, `/relatorios`, `/viagens`, `/configuracoes` redirecionam ou chamam a mesma tela admin.
- Aliases `/admin/users*`, `/admin/cotacoes`, `/admin/viajantes` redirecionam para rotas atuais.
- `/api/v1/*` retorna JSON e nao tem tela propria.

## Telas sem rota confirmada

- `views/admin/empresa.html`
- `views/admin/front_atual.html`
- `views/admin/empresa-update.html` parece template de usuario com nome incorreto.
- `res/admin/index.html` e `res/admin/login-v2.html` sao templates AdminLTE estaticos.

## Componentes reutilizaveis para Quasar

- Layout administrativo com sidebar/topbar.
- Tabelas paginadas com busca e acoes.
- Formulario de empresa.
- Formulario de passageiro.
- Formulario de orcamento.
- Formulario de viagem com selecao de passageiros.
- Dialog de confirmacao de exclusao/cancelamento.
- Dialog de senha.
- Card de metricas.
- ExportButton para PDF/CSV.
