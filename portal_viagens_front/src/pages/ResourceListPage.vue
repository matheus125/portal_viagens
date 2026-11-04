<template>
  <q-page padding class="page-surface">
    <div class="page-heading">
      <div>
        <p class="text-overline text-primary q-my-none">Módulo</p>
        <h1 class="text-h4 text-weight-bold q-my-none">{{ config.title }}</h1>
      </div>
      <q-btn
        color="primary"
        icon="add"
        :label="`Novo ${config.singular}`"
        no-caps
        :disable="!config.canCreate"
        @click="openCreateDialog"
      />
    </div>

    <q-card flat bordered class="q-mt-md">
      <q-card-section class="row q-col-gutter-md items-end">
        <div class="col-12 col-md-7">
          <q-input v-model="filters.search" outlined dense clearable label="Buscar" debounce="400" @update:model-value="load">
            <template #prepend>
              <q-icon name="search" />
            </template>
          </q-input>
        </div>

        <div class="col-12 col-md-3">
          <q-select
            v-model="filters.status"
            outlined
            dense
            clearable
            emit-value
            map-options
            label="Status"
            :options="config.statusOptions"
            @update:model-value="load"
          />
        </div>

        <div class="col-12 col-md-2">
          <q-btn class="full-width" color="primary" outline icon="refresh" label="Atualizar" no-caps :loading="loading" @click="load" />
        </div>
      </q-card-section>

      <q-separator />

      <q-table
        flat
        :rows="rows"
        :columns="config.columns"
        row-key="id"
        :loading="loading"
        :pagination="{ rowsPerPage: 10 }"
        no-data-label="Nenhum registro encontrado"
      >
        <template #body-cell-status="props">
          <q-td :props="props">
            <q-badge outline color="primary" :label="props.value || 'Sem status'" />
          </q-td>
        </template>

        <template #body-cell-actions="props">
          <q-td :props="props" auto-width>
            <template v-if="config.canUpdate">
              <q-btn dense flat round icon="edit" color="primary" :aria-label="`Editar registro ${props.row.id}`" @click="openEditDialog(props.row)" />
            </template>

            <template v-for="action in config.actions" :key="action.name">
              <q-btn
                v-if="!action.visible || action.visible(props.row)"
                dense
                flat
                round
                :icon="action.icon"
                :color="action.color || 'primary'"
                :aria-label="`${action.label} registro ${props.row.id}`"
                @click="runRowAction(action, props.row)"
              >
                <q-tooltip>{{ action.label }}</q-tooltip>
              </q-btn>
            </template>

            <template v-if="config.canDelete">
              <q-btn dense flat round icon="delete" color="negative" :aria-label="`Excluir registro ${props.row.id}`" @click="confirmRemove(props.row)" />
            </template>
          </q-td>
        </template>
      </q-table>
    </q-card>

    <q-dialog v-model="dialogOpen" persistent>
      <q-card class="resource-dialog">
        <q-card-section class="row items-center justify-between">
          <div>
            <div class="text-h6 text-weight-bold">{{ dialogTitle }}</div>
            <div class="text-caption text-grey-7">{{ config.description }}</div>
          </div>
          <q-btn flat round dense icon="close" aria-label="Fechar" @click="dialogOpen = false" />
        </q-card-section>

        <q-separator />

        <q-form @submit.prevent="save">
          <q-card-section class="row q-col-gutter-md">
            <div v-for="field in config.fields" :key="field.name" :class="field.className || 'col-12 col-md-6'">
              <q-select
                v-if="field.type === 'select'"
                v-model="form[field.name]"
                outlined
                emit-value
                map-options
                :label="field.label"
                :options="field.options || []"
                :rules="field.required ? [requiredRule] : []"
              />
              <q-input
                v-else
                v-model="form[field.name]"
                outlined
                :type="field.type || 'text'"
                :label="field.label"
                :prefix="field.prefix"
                :rules="field.required ? [requiredRule] : []"
              />
            </div>
          </q-card-section>

          <q-card-section v-if="validationMessages.length" class="q-pt-none">
            <q-banner rounded class="bg-red-1 text-negative">
              <div v-for="message in validationMessages" :key="message">{{ message }}</div>
            </q-banner>
          </q-card-section>

          <q-card-actions align="right" class="q-pa-md">
            <q-btn flat label="Cancelar" no-caps @click="dialogOpen = false" />
            <q-btn color="primary" label="Salvar" no-caps type="submit" :loading="saving" />
          </q-card-actions>
        </q-form>
      </q-card>
    </q-dialog>
  </q-page>
</template>

<script setup lang="ts">
import { computed, onMounted, reactive, ref, watch } from 'vue';
import { useRoute } from 'vue-router';
import { useQuasar, type QTableColumn } from 'quasar';
import type { AxiosError } from 'axios';
import {
  empresasService,
  financeiroService,
  orcamentosService,
  passageirosService,
  viagensService,
  type ListParams,
} from '@/services/resourceService';
import type { EntityRecord, PaginatedResponse } from '@/types/api';

type ResourceKey = 'empresas' | 'passageiros' | 'orcamentos' | 'viagens' | 'financeiro';
type FieldType = 'text' | 'email' | 'number' | 'date' | 'textarea' | 'select';

interface Option {
  label: string;
  value: string;
}

interface FieldConfig {
  name: string;
  label: string;
  type?: FieldType;
  required?: boolean;
  prefix?: string;
  options?: Option[];
  className?: string;
}

interface RowAction {
  name: string;
  label: string;
  icon: string;
  color?: string;
  confirm?: string;
  visible?: (row: EntityRecord) => boolean;
}

interface ResourceConfig {
  title: string;
  singular: string;
  description: string;
  canCreate: boolean;
  canUpdate: boolean;
  canDelete: boolean;
  statusOptions: Option[];
  columns: QTableColumn<EntityRecord>[];
  fields: FieldConfig[];
  actions: RowAction[];
}

const route = useRoute();
const $q = useQuasar();
const loading = ref(false);
const saving = ref(false);
const dialogOpen = ref(false);
const editingId = ref<number | null>(null);
const rows = ref<EntityRecord[]>([]);
const validationMessages = ref<string[]>([]);
const filters = reactive<ListParams>({
  search: '',
  status: '',
});
const form = reactive<Record<string, string | number | null>>({});

const services = {
  empresas: empresasService,
  passageiros: passageirosService,
  orcamentos: orcamentosService,
  viagens: viagensService,
  financeiro: financeiroService,
};

const statusOptions = {
  empresas: ['Ativa', 'Inativa', 'Suspensa'].map(toOption),
  passageiros: ['Ativo', 'Inativo'].map(toOption),
  orcamentos: ['Pendente', 'Aprovado', 'Reprovado', 'Convertido', 'Vencido'].map(toOption),
  viagens: ['Solicitacao', 'Em analise', 'Aprovada', 'Emitida', 'Cancelada', 'Finalizada'].map(toOption),
  financeiro: ['Aberto', 'Pago', 'Vencido', 'Cancelado'].map(toOption),
};

const baseColumns: QTableColumn<EntityRecord>[] = [
  { name: 'id', label: 'ID', field: 'id', align: 'left', sortable: true },
  { name: 'status', label: 'Status', field: 'status', align: 'left' },
  { name: 'actions', label: 'Ações', field: 'id', align: 'right' },
];

const configs: Record<ResourceKey, ResourceConfig> = {
  empresas: {
    title: 'Empresas',
    singular: 'empresa',
    description: 'Cadastro principal de empresas, órgãos, contratos e centro de custo.',
    canCreate: true,
    canUpdate: true,
    canDelete: true,
    statusOptions: statusOptions.empresas,
    columns: [
      baseColumns[0] as QTableColumn<EntityRecord>,
      { name: 'razao_social', label: 'Razão social', field: 'razao_social', align: 'left', sortable: true },
      { name: 'responsavel', label: 'Responsável', field: 'responsavel', align: 'left' },
      { name: 'email', label: 'E-mail', field: 'email', align: 'left' },
      { name: 'telefone', label: 'Telefone', field: 'telefone', align: 'left' },
      baseColumns[1] as QTableColumn<EntityRecord>,
      baseColumns[2] as QTableColumn<EntityRecord>,
    ],
    fields: [
      { name: 'razao_social', label: 'Razão social', required: true, className: 'col-12' },
      { name: 'nome_fantasia', label: 'Nome fantasia' },
      { name: 'cnpj', label: 'CNPJ' },
      { name: 'codigo_empresa', label: 'Código da empresa' },
      { name: 'orgao', label: 'Órgão' },
      { name: 'contrato', label: 'Contrato' },
      { name: 'responsavel', label: 'Responsável' },
      { name: 'telefone', label: 'Telefone' },
      { name: 'email', label: 'E-mail', type: 'email' },
      { name: 'cidade', label: 'Cidade' },
      { name: 'uf', label: 'UF' },
      { name: 'centro_custo', label: 'Centro de custo' },
      { name: 'limite_orcamento', label: 'Limite de orçamento', type: 'number', prefix: 'R$' },
      { name: 'status', label: 'Status', type: 'select', options: statusOptions.empresas },
    ],
    actions: [],
  },
  passageiros: {
    title: 'Passageiros',
    singular: 'passageiro',
    description: 'Cadastro de passageiros vinculados a empresas e orçamentos.',
    canCreate: true,
    canUpdate: true,
    canDelete: true,
    statusOptions: statusOptions.passageiros,
    columns: [
      baseColumns[0] as QTableColumn<EntityRecord>,
      { name: 'nome_passageiros', label: 'Nome', field: 'nome_passageiros', align: 'left', sortable: true },
      { name: 'cpf', label: 'CPF', field: 'cpf', align: 'left' },
      { name: 'email', label: 'E-mail', field: 'email', align: 'left' },
      { name: 'telefone', label: 'Telefone', field: 'telefone', align: 'left' },
      baseColumns[1] as QTableColumn<EntityRecord>,
      baseColumns[2] as QTableColumn<EntityRecord>,
    ],
    fields: [
      { name: 'nome_passageiros', label: 'Nome do passageiro', required: true, className: 'col-12' },
      { name: 'email', label: 'E-mail', type: 'email', required: true },
      { name: 'telefone', label: 'Telefone' },
      { name: 'cpf', label: 'CPF' },
      { name: 'rg', label: 'RG' },
      { name: 'data_nascimento', label: 'Data de nascimento', type: 'date' },
      { name: 'sexo', label: 'Sexo' },
      { name: 'cargo', label: 'Cargo' },
      { name: 'assento', label: 'Assento' },
      { name: 'valor', label: 'Valor', type: 'number', prefix: 'R$' },
      { name: 'status', label: 'Status', type: 'select', options: statusOptions.passageiros },
    ],
    actions: [],
  },
  orcamentos: {
    title: 'Orçamentos',
    singular: 'orçamento',
    description: 'Orçamentos com cálculo automático de tarifa, taxa e taxa de embarque.',
    canCreate: true,
    canUpdate: true,
    canDelete: true,
    statusOptions: statusOptions.orcamentos,
    columns: [
      baseColumns[0] as QTableColumn<EntityRecord>,
      { name: 'origem', label: 'Origem', field: 'origem', align: 'left', sortable: true },
      { name: 'destino', label: 'Destino', field: 'destino', align: 'left', sortable: true },
      { name: 'companhia', label: 'Companhia', field: 'companhia', align: 'left' },
      { name: 'total', label: 'Total', field: (row) => formatCurrency(row.total), align: 'right' },
      baseColumns[1] as QTableColumn<EntityRecord>,
      baseColumns[2] as QTableColumn<EntityRecord>,
    ],
    fields: [
      { name: 'origem', label: 'Origem', required: true },
      { name: 'destino', label: 'Destino', required: true },
      { name: 'localizador', label: 'Localizador' },
      { name: 'companhia', label: 'Companhia' },
      { name: 'classe', label: 'Classe' },
      { name: 'duracao', label: 'Duração' },
      { name: 'escalas', label: 'Escalas' },
      { name: 'bagagem', label: 'Bagagem' },
      { name: 'familia', label: 'Família tarifária' },
      { name: 'data_emissao', label: 'Data de emissão', type: 'date' },
      { name: 'validade', label: 'Validade', type: 'date' },
      { name: 'tarifa', label: 'Tarifa', type: 'number', prefix: 'R$', required: true },
      { name: 'taxa', label: 'Taxa', type: 'number', prefix: 'R$', required: true },
      { name: 'tx_embarque', label: 'Taxa de embarque', type: 'number', prefix: 'R$', required: true },
      { name: 'status', label: 'Status', type: 'select', options: statusOptions.orcamentos },
    ],
    actions: [],
  },
  viagens: {
    title: 'Viagens',
    singular: 'viagem',
    description: 'Fluxo operacional de solicitação, análise, aprovação, financeiro e emissão.',
    canCreate: true,
    canUpdate: false,
    canDelete: false,
    statusOptions: statusOptions.viagens,
    columns: [
      baseColumns[0] as QTableColumn<EntityRecord>,
      { name: 'origem', label: 'Origem', field: 'origem', align: 'left' },
      { name: 'destino', label: 'Destino', field: 'destino', align: 'left' },
      { name: 'localizador', label: 'Localizador', field: 'localizador', align: 'left' },
      { name: 'valor_total', label: 'Valor', field: (row) => formatCurrency(row.valor_total), align: 'right' },
      baseColumns[1] as QTableColumn<EntityRecord>,
      baseColumns[2] as QTableColumn<EntityRecord>,
    ],
    fields: [
      { name: 'empresa_id', label: 'ID da empresa', type: 'number' },
      { name: 'orcamento_id', label: 'ID do orçamento', type: 'number' },
      { name: 'origem', label: 'Origem', required: true },
      { name: 'destino', label: 'Destino', required: true },
      { name: 'data_ida', label: 'Data de ida', type: 'date' },
      { name: 'data_volta', label: 'Data de volta', type: 'date' },
      { name: 'companhia', label: 'Companhia' },
      { name: 'classe', label: 'Classe' },
      { name: 'escalas', label: 'Escalas' },
      { name: 'bagagem', label: 'Bagagem' },
      { name: 'localizador', label: 'Localizador' },
      { name: 'valor_total', label: 'Valor total', type: 'number', prefix: 'R$' },
      { name: 'observacoes', label: 'Observações', type: 'textarea', className: 'col-12' },
    ],
    actions: [
      { name: 'analisar', label: 'Enviar para análise', icon: 'manage_search', visible: (row) => row.status === 'Solicitacao' },
      { name: 'aprovar', label: 'Aprovar', icon: 'task_alt', color: 'positive', visible: (row) => ['Solicitacao', 'Em analise'].includes(String(row.status)) },
      { name: 'validar-financeiro', label: 'Validar financeiro', icon: 'price_check', color: 'secondary', visible: (row) => row.status === 'Aprovada' },
      { name: 'emitir', label: 'Emitir', icon: 'confirmation_number', color: 'accent', visible: (row) => ['Aprovada', 'Emitida'].includes(String(row.status)) },
      { name: 'cancelar', label: 'Cancelar', icon: 'cancel', color: 'negative', confirm: 'Deseja cancelar esta viagem?', visible: (row) => !['Cancelada', 'Finalizada'].includes(String(row.status)) },
    ],
  },
  financeiro: {
    title: 'Financeiro',
    singular: 'lançamento',
    description: 'Lançamentos a pagar, a receber, reembolsos e comissões.',
    canCreate: true,
    canUpdate: false,
    canDelete: false,
    statusOptions: statusOptions.financeiro,
    columns: [
      baseColumns[0] as QTableColumn<EntityRecord>,
      { name: 'descricao', label: 'Descrição', field: 'descricao', align: 'left' },
      { name: 'tipo', label: 'Tipo', field: 'tipo', align: 'left' },
      { name: 'valor_total', label: 'Valor', field: (row) => formatCurrency(row.valor_total), align: 'right' },
      { name: 'data_vencimento', label: 'Vencimento', field: 'data_vencimento', align: 'left' },
      baseColumns[1] as QTableColumn<EntityRecord>,
      baseColumns[2] as QTableColumn<EntityRecord>,
    ],
    fields: [
      { name: 'empresa_id', label: 'ID da empresa', type: 'number' },
      { name: 'viagem_id', label: 'ID da viagem', type: 'number' },
      { name: 'tipo', label: 'Tipo', type: 'select', required: true, options: ['Receber', 'Pagar', 'Reembolso', 'Comissao'].map(toOption) },
      { name: 'descricao', label: 'Descrição', required: true, className: 'col-12' },
      { name: 'centro_custo', label: 'Centro de custo' },
      { name: 'valor_total', label: 'Valor total', type: 'number', prefix: 'R$', required: true },
      { name: 'data_vencimento', label: 'Data de vencimento', type: 'date' },
      { name: 'status', label: 'Status', type: 'select', options: statusOptions.financeiro },
    ],
    actions: [
      { name: 'pagar', label: 'Marcar como pago', icon: 'paid', color: 'positive', visible: (row) => row.status !== 'Pago' && row.status !== 'Cancelado' },
      { name: 'cancelar', label: 'Cancelar lançamento', icon: 'cancel', color: 'negative', confirm: 'Deseja cancelar este lançamento?', visible: (row) => row.status !== 'Cancelado' },
    ],
  },
};

const resource = computed(() => String(route.meta.resource || 'empresas') as ResourceKey);
const config = computed(() => configs[resource.value]);
const dialogTitle = computed(() => `${editingId.value ? 'Editar' : 'Novo'} ${config.value.singular}`);

function toOption(value: string): Option {
  return { label: value, value };
}

function requiredRule(value: unknown): true | string {
  return value !== null && value !== undefined && value !== '' ? true : 'Campo obrigatório';
}

function formatCurrency(value: unknown): string {
  const amount = Number(value || 0);
  return amount.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
}

function resetForm(record?: EntityRecord) {
  validationMessages.value = [];
  config.value.fields.forEach((field) => {
    const value = record?.[field.name];
    form[field.name] = typeof value === 'number' || typeof value === 'string' ? value : null;
  });
}

function openCreateDialog() {
  editingId.value = null;
  resetForm();
  dialogOpen.value = true;
}

function openEditDialog(record: EntityRecord) {
  editingId.value = record.id;
  resetForm(record);
  dialogOpen.value = true;
}

function cleanPayload() {
  const payload: Record<string, unknown> = {};

  config.value.fields.forEach((field) => {
    const value = form[field.name];
    if (field.type === 'number') {
      payload[field.name] = value === '' || value === null ? null : Number(value);
      return;
    }

    payload[field.name] = value === '' ? null : value;
  });

  return payload;
}

function extractValidationMessages(error: unknown): string[] {
  const axiosError = error as AxiosError<{ message?: string; errors?: Record<string, string[]> }>;
  const errors = axiosError.response?.data?.errors;

  if (errors) {
    return Object.values(errors).flat();
  }

  return [axiosError.response?.data?.message || 'Não foi possível salvar o registro.'];
}

async function load() {
  loading.value = true;

  try {
    const response = await services[resource.value].list(filters);
    rows.value = Array.isArray((response as PaginatedResponse<EntityRecord>).data)
      ? (response as PaginatedResponse<EntityRecord>).data
      : [];
  } catch {
    rows.value = [];
    $q.notify({ type: 'warning', message: `Não foi possível carregar ${config.value.title.toLowerCase()}.` });
  } finally {
    loading.value = false;
  }
}

async function save() {
  saving.value = true;
  validationMessages.value = [];

  try {
    if (editingId.value) {
      if (!config.value.canUpdate) {
        throw new Error('Atualização indisponível para este módulo.');
      }

      await services[resource.value].update(editingId.value, cleanPayload());
      $q.notify({ type: 'positive', message: `${config.value.singular} atualizado com sucesso.` });
    } else {
      await services[resource.value].create(cleanPayload());
      $q.notify({ type: 'positive', message: `${config.value.singular} cadastrado com sucesso.` });
    }

    dialogOpen.value = false;
    await load();
  } catch (error) {
    validationMessages.value = extractValidationMessages(error);
  } finally {
    saving.value = false;
  }
}

function runRowAction(action: RowAction, record: EntityRecord) {
  if (action.confirm) {
    $q.dialog({
      title: action.label,
      message: action.confirm,
      cancel: true,
      persistent: true,
    }).onOk(() => {
      void executeRowAction(action, record);
    });

    return;
  }

  void executeRowAction(action, record);
}

async function executeRowAction(action: RowAction, record: EntityRecord) {
  try {
    if (resource.value === 'viagens') {
      await viagensService.action(record.id, action.name as 'analisar' | 'aprovar' | 'cancelar' | 'validar-financeiro' | 'emitir');
    } else if (resource.value === 'financeiro') {
      await financeiroService.action(record.id, action.name as 'pagar' | 'cancelar');
    }

    $q.notify({ type: 'positive', message: `${action.label} realizado com sucesso.` });
    await load();
  } catch {
    $q.notify({ type: 'negative', message: `Não foi possível executar: ${action.label.toLowerCase()}.` });
  }
}

function confirmRemove(record: EntityRecord) {
  $q.dialog({
    title: 'Confirmar exclusão',
    message: `Deseja excluir o registro ${record.id}?`,
    cancel: true,
    persistent: true,
  }).onOk(() => {
    void remove(record);
  });
}

async function remove(record: EntityRecord) {
  try {
    await services[resource.value].remove(record.id);
    $q.notify({ type: 'positive', message: 'Registro excluído com sucesso.' });
    await load();
  } catch {
    $q.notify({ type: 'negative', message: 'Não foi possível excluir o registro.' });
  }
}

watch(resource, () => {
  rows.value = [];
  filters.search = '';
  filters.status = '';
  void load();
});

onMounted(load);
</script>
