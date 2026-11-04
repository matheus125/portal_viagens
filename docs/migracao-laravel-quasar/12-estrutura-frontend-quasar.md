# 12 - Estrutura Frontend Quasar

## Stack

- Quasar Framework
- Vue.js 3
- Composition API
- `<script setup>`
- Pinia
- Vue Router
- Axios

## Estrutura sugerida

```txt
src/
├── assets/
├── boot/
│   ├── axios.ts
│   └── permissions.ts
├── components/
│   ├── common/
│   ├── dashboard/
│   ├── forms/
│   └── tables/
├── composables/
├── css/
├── layouts/
│   ├── AuthLayout.vue
│   └── MainLayout.vue
├── pages/
│   ├── auth/
│   ├── dashboard/
│   ├── empresas/
│   ├── passageiros/
│   ├── orcamentos/
│   ├── viagens/
│   ├── financeiro/
│   ├── relatorios/
│   └── configuracoes/
├── router/
├── services/
├── stores/
├── utils/
└── App.vue
```

## Layout principal

- `MainLayout.vue`: menu lateral, header, usuario logado, breadcrumbs, notificacoes.
- `AuthLayout.vue`: login e recuperacao.
- Menu baseado em permissoes retornadas por `/api/v1/auth/me`.

## Stores Pinia

- `authStore`: user, token/session, roles, permissions.
- `empresasStore`: filtros e cache leve de empresas.
- `passageirosStore`: filtros e selecoes.
- `orcamentosStore`: filtros/status.
- `viagensStore`: detalhe, passageiros vinculados, acoes de status.
- `financeiroStore`: summary e filtros.
- `uiStore`: loading global, dialogs, breadcrumbs.

## Services Axios

- `authService`
- `usuariosService`
- `empresasService`
- `passageirosService`
- `orcamentosService`
- `viagensService`
- `financeiroService`
- `relatoriosService`
- `configuracoesService`

## Componentes reutilizaveis

- `DataTableServer.vue` com paginacao/filtros.
- `MoneyInput.vue`.
- `DateTimeInput.vue`.
- `StatusBadge.vue`.
- `ConfirmDialog.vue`.
- `FormSection.vue`.
- `AuditTimeline.vue`.
- `MetricCard.vue`.
- `ExportActions.vue`.
- `PassengerSelector.vue`.
- `EmpresaSelect.vue`.
- `OrcamentoSelect.vue`.

## Guards de rota

- Requer autenticacao para todas as paginas internas.
- Bloquear por permissao: `meta.permission`.
- Redirecionar usuario logado para dashboard ao acessar login.
- Interceptor Axios trata 401/403/422/500.

## Validacao

- Validacao visual no Quasar para UX.
- Fonte de verdade no backend via Form Requests.
- Mensagens 422 exibidas por campo.

## Responsividade

- Sidebar colapsavel em mobile.
- QTable com colunas prioritarias e modo grid em telas pequenas.
- Forms em `q-card`/sections com grid responsivo.
- Acoes destrutivas sempre em dialog.

## Correspondencia de paginas

- Login -> `pages/auth/LoginPage.vue`
- Forgot -> `pages/auth/ForgotPasswordPage.vue`
- Dashboard -> `pages/dashboard/DashboardPage.vue`
- Usuarios -> `pages/usuarios/*`
- Empresas -> `pages/empresas/*`
- Passageiros -> `pages/passageiros/*`
- Orcamentos -> `pages/orcamentos/*`
- Viagens -> `pages/viagens/*`
- Financeiro -> `pages/financeiro/FinanceiroPage.vue`
- Relatorios -> `pages/relatorios/RelatoriosPage.vue`
- Configuracoes -> `pages/configuracoes/ConfiguracoesPage.vue`
