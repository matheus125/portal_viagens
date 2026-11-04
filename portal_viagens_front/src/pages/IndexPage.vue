<template>
  <q-page padding class="page-surface">
    <div class="page-heading">
      <div>
        <p class="text-overline text-primary q-my-none">Visão geral</p>
        <h1 class="text-h4 text-weight-bold q-my-none">Dashboard operacional</h1>
      </div>
      <q-btn color="primary" icon="refresh" label="Atualizar" no-caps :loading="loading" @click="load" />
    </div>

    <div class="row q-col-gutter-md q-mt-md">
      <div v-for="card in cards" :key="card.label" class="col-12 col-sm-6 col-lg-3">
        <q-card flat bordered class="metric-card">
          <q-card-section class="row items-center no-wrap">
            <q-avatar :color="card.color" text-color="white" :icon="card.icon" size="48px" />
            <div class="q-ml-md">
              <div class="text-caption text-grey-7">{{ card.label }}</div>
              <div class="text-h5 text-weight-bold">{{ card.value }}</div>
            </div>
          </q-card-section>
        </q-card>
      </div>
    </div>

    <q-card flat bordered class="q-mt-lg">
      <q-card-section>
        <div class="text-h6 text-weight-bold">Escopo inicial confirmado</div>
        <p class="text-body2 text-grey-7 q-mb-none">
          Esta SPA foi criada para consumir a API REST em Laravel, mantendo o sistema legado separado para consulta e migração controlada.
        </p>
      </q-card-section>
    </q-card>
  </q-page>
</template>

<script setup lang="ts">
import { computed, onMounted, ref } from 'vue';
import { useQuasar } from 'quasar';
import { getDashboardSummary } from '@/services/dashboardService';
import type { DashboardSummary } from '@/types/api';

const $q = useQuasar();
const loading = ref(false);
const summary = ref<DashboardSummary>({});

const cards = computed(() => [
  { label: 'Empresas ativas', value: summary.value.empresas_ativas ?? 0, icon: 'business', color: 'primary' },
  { label: 'Passageiros ativos', value: summary.value.passageiros_ativos ?? 0, icon: 'groups', color: 'secondary' },
  { label: 'Orçamentos abertos', value: summary.value.orcamentos_abertos ?? 0, icon: 'request_quote', color: 'info' },
  { label: 'Viagens em andamento', value: summary.value.viagens_em_andamento ?? 0, icon: 'flight', color: 'positive' },
]);

async function load() {
  loading.value = true;

  try {
    summary.value = await getDashboardSummary();
  } catch {
    $q.notify({ type: 'warning', message: 'Dashboard indisponível. Verifique se a API está ativa.' });
  } finally {
    loading.value = false;
  }
}

onMounted(load);
</script>
