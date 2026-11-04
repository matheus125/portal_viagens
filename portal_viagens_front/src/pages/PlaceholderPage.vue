<template>
  <q-page padding class="page-surface">
    <div class="page-heading">
      <div>
        <p class="text-overline text-primary q-my-none">Planejado</p>
        <h1 class="text-h4 text-weight-bold q-my-none">{{ title }}</h1>
      </div>
    </div>

    <q-card flat bordered class="q-mt-md">
      <q-card-section class="row items-center">
        <q-avatar color="primary" text-color="white" icon="construction" size="52px" />
        <div class="q-ml-md">
          <div class="text-h6 text-weight-bold">Módulo reservado para a próxima fase</div>
          <p class="text-body2 text-grey-7 q-mb-none">
            A rota já existe no frontend para preservar o mapa de navegação aprovado, mas a implementação completa depende da continuação da reconstrução.
          </p>
        </div>
      </q-card-section>
    </q-card>
  </q-page>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();
const title = computed(() => String(route.meta.title || 'Módulo'));
</script>
