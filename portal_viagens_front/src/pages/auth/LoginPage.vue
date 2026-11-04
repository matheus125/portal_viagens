<template>
  <div class="login-page row items-center justify-center">
    <q-card class="login-card">
      <q-card-section>
        <div class="row items-center q-mb-lg">
          <q-avatar color="primary" text-color="white" icon="flight_takeoff" size="48px" />
          <div class="q-ml-md">
            <h1 class="text-h5 text-weight-bold q-my-none">Portal Viagens</h1>
            <p class="text-body2 text-grey-7 q-my-none">Acesso administrativo</p>
          </div>
        </div>

        <q-form class="q-gutter-md" @submit.prevent="submit">
          <q-input
            v-model="form.login"
            outlined
            label="E-mail ou login"
            autocomplete="username"
            :rules="[(value) => !!value || 'Informe seu e-mail ou login']"
          />

          <q-input
            v-model="form.password"
            outlined
            label="Senha"
            type="password"
            autocomplete="current-password"
            :rules="[(value) => !!value || 'Informe sua senha']"
          />

          <q-btn
            class="full-width"
            color="primary"
            size="lg"
            no-caps
            label="Entrar"
            type="submit"
            :loading="auth.loading"
          />
        </q-form>
      </q-card-section>
    </q-card>
  </div>
</template>

<script setup lang="ts">
import { reactive } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useQuasar } from 'quasar';
import { useAuthStore } from '@/stores/auth';

const $q = useQuasar();
const route = useRoute();
const router = useRouter();
const auth = useAuthStore();

const form = reactive({
  login: '',
  password: '',
});

async function submit() {
  try {
    await auth.login(form);
    const redirect = typeof route.query.redirect === 'string' ? route.query.redirect : '/';
    await router.push(redirect);
  } catch {
    $q.notify({ type: 'negative', message: 'Não foi possível autenticar com os dados informados.' });
  }
}
</script>
