import { api } from '@/boot/axios';
import type { ApiResponse, EntityRecord, PaginatedResponse } from '@/types/api';

export interface ListParams {
  search?: string;
  status?: string;
  page?: number;
  per_page?: number;
  [key: string]: string | number | undefined;
}

export function createResourceService(path: string) {
  return {
    async list(params: ListParams = {}) {
      const { data } = await api.get<PaginatedResponse<EntityRecord> | ApiResponse<EntityRecord[]>>(path, { params });
      return data;
    },

    async show(id: number) {
      const { data } = await api.get<ApiResponse<EntityRecord>>(`${path}/${id}`);
      return data;
    },

    async create(payload: Record<string, unknown>) {
      const { data } = await api.post<ApiResponse<EntityRecord>>(path, payload);
      return data;
    },

    async update(id: number, payload: Record<string, unknown>) {
      const { data } = await api.put<ApiResponse<EntityRecord>>(`${path}/${id}`, payload);
      return data;
    },

    async remove(id: number) {
      await api.delete(`${path}/${id}`);
    },
  };
}

export const empresasService = createResourceService('/empresas');
export const passageirosService = createResourceService('/passageiros');
export const orcamentosService = createResourceService('/orcamentos');
export const viagensService = {
  ...createResourceService('/viagens'),

  async action(id: number, action: 'analisar' | 'aprovar' | 'cancelar' | 'validar-financeiro' | 'emitir') {
    const { data } = await api.post<ApiResponse<EntityRecord>>(`/viagens/${id}/${action}`);
    return data;
  },
};
export const financeiroService = {
  ...createResourceService('/financeiro'),

  async action(id: number, action: 'pagar' | 'cancelar') {
    const { data } = await api.post<ApiResponse<EntityRecord>>(`/financeiro/${id}/${action}`);
    return data;
  },
};
