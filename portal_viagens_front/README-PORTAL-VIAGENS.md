# Portal Viagens Frontend

Nova SPA administrativa criada em Quasar Framework, Vue.js 3, Composition API, Pinia, Vue Router e Axios.

## Requisitos

- Node.js 22.12, 24 ou 26
- npm

## Como executar localmente

```bash
cd portal_viagens_front
cp .env.example .env
npm install
npm run dev
```

Por padrão, o frontend consome:

```env
VITE_API_BASE_URL=http://127.0.0.1:8000/api/v1
```

## Estrutura inicial

- `src/boot/axios.ts`: cliente HTTP e token bearer.
- `src/stores/auth.ts`: autenticação com Pinia.
- `src/router/routes.ts`: rotas protegidas e públicas.
- `src/layouts/MainLayout.vue`: layout administrativo responsivo.
- `src/pages/auth/LoginPage.vue`: login.
- `src/pages/IndexPage.vue`: dashboard.
- `src/pages/ResourceListPage.vue`: listagem inicial dos módulos principais.

## Módulos mapeados na primeira fase

- Dashboard
- Empresas
- Passageiros
- Orçamentos
- Viagens
- Financeiro
- Relatórios
- Configurações

Relatórios e configurações possuem rotas reservadas, mas ainda aguardam implementação detalhada conforme a próxima fase da reconstrução.
