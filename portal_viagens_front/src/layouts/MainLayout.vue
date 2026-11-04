<template>
  <q-layout view="lHh Lpr lFf" class="app-shell">
    <q-header class="bg-white text-dark app-header">
      <q-toolbar>
        <q-btn flat dense round icon="menu" aria-label="Abrir menu" @click="leftDrawerOpen = !leftDrawerOpen" />

        <q-toolbar-title class="row items-center no-wrap">
          <q-avatar color="primary" text-color="white" icon="flight_takeoff" size="38px" />
          <div class="q-ml-sm">
            <div class="text-subtitle1 text-weight-bold">Portal Viagens</div>
            <div class="text-caption text-grey-7">Gestão operacional da agência</div>
          </div>
        </q-toolbar-title>

        <q-btn-dropdown flat no-caps :label="auth.userName" icon="account_circle">
          <q-list style="min-width: 190px">
            <q-item clickable v-close-popup to="/configuracoes">
              <q-item-section avatar><q-icon name="settings" /></q-item-section>
              <q-item-section>Configurações</q-item-section>
            </q-item>
            <q-separator />
            <q-item clickable v-close-popup @click="handleLogout">
              <q-item-section avatar><q-icon name="logout" /></q-item-section>
              <q-item-section>Sair</q-item-section>
            </q-item>
          </q-list>
        </q-btn-dropdown>
      </q-toolbar>
    </q-header>

    <q-drawer v-model="leftDrawerOpen" show-if-above bordered :width="270" class="bg-primary text-white">
      <div class="drawer-brand q-pa-lg">
        <div class="text-h6 text-weight-bold">Portal Viagens</div>
        <div class="text-caption">Nova estrutura Laravel + Quasar</div>
      </div>

      <q-list padding>
        <q-item
          v-for="item in menuItems"
          :key="item.to"
          v-ripple
          clickable
          :to="item.to"
          active-class="drawer-active"
        >
          <q-item-section avatar>
            <q-icon :name="item.icon" />
          </q-item-section>
          <q-item-section>{{ item.label }}</q-item-section>
        </q-item>
      </q-list>
    </q-drawer>

    <q-page-container>
      <router-view />
    </q-page-container>
  </q-layout>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useQuasar } from 'quasar';
import { useAuthStore } from '@/stores/auth';

const $q = useQuasar();
const router = useRouter();
const auth = useAuthStore();
const leftDrawerOpen = ref(false);

const menuItems = [
  { label: 'Dashboard', icon: 'dashboard', to: '/' },
  { label: 'Empresas', icon: 'business', to: '/empresas' },
  { label: 'Passageiros', icon: 'groups', to: '/passageiros' },
  { label: 'Orçamentos', icon: 'request_quote', to: '/orcamentos' },
  { label: 'Viagens', icon: 'flight', to: '/viagens' },
  { label: 'Financeiro', icon: 'account_balance_wallet', to: '/financeiro' },
  { label: 'Relatórios', icon: 'analytics', to: '/relatorios' },
  { label: 'Configurações', icon: 'settings', to: '/configuracoes' },
];

async function handleLogout() {
  await auth.logout();
  $q.notify({ type: 'positive', message: 'Sessão encerrada com segurança.' });
  await router.push({ name: 'login' });
}
</script>
