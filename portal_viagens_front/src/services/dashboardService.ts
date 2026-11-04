import { api } from '@/boot/axios';
import type { ApiResponse, DashboardSummary } from '@/types/api';

export async function getDashboardSummary() {
  const { data } = await api.get<ApiResponse<DashboardSummary>>('/dashboard');
  return data.data;
}
