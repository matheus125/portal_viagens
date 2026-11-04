import type { RouteRecordRaw } from 'vue-router';

const routes: RouteRecordRaw[] = [
  {
    path: '/login',
    name: 'login',
    component: () => import('@/pages/auth/LoginPage.vue'),
    meta: { public: true },
  },
  {
    path: '/',
    component: () => import('@/layouts/MainLayout.vue'),
    meta: { requiresAuth: true },
    children: [
      { path: '', name: 'dashboard', component: () => import('@/pages/IndexPage.vue'), meta: { title: 'Dashboard' } },
      { path: 'empresas', name: 'empresas', component: () => import('@/pages/ResourceListPage.vue'), meta: { title: 'Empresas', resource: 'empresas' } },
      { path: 'passageiros', name: 'passageiros', component: () => import('@/pages/ResourceListPage.vue'), meta: { title: 'Passageiros', resource: 'passageiros' } },
      { path: 'orcamentos', name: 'orcamentos', component: () => import('@/pages/ResourceListPage.vue'), meta: { title: 'Orçamentos', resource: 'orcamentos' } },
      { path: 'viagens', name: 'viagens', component: () => import('@/pages/ResourceListPage.vue'), meta: { title: 'Viagens', resource: 'viagens' } },
      { path: 'financeiro', name: 'financeiro', component: () => import('@/pages/ResourceListPage.vue'), meta: { title: 'Financeiro', resource: 'financeiro' } },
      { path: 'relatorios', name: 'relatorios', component: () => import('@/pages/PlaceholderPage.vue'), meta: { title: 'Relatórios' } },
      { path: 'configuracoes', name: 'configuracoes', component: () => import('@/pages/PlaceholderPage.vue'), meta: { title: 'Configurações' } },
    ],
  },

  // Always leave this as last one,
  // but you can also remove it
  {
    path: '/:catchAll(.*)*',
    component: () => import('@/pages/ErrorNotFound.vue'),
  },
];

export default routes;
