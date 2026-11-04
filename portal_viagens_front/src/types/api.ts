export interface ApiResponse<T> {
  success: boolean;
  message: string;
  data: T;
  meta?: Record<string, unknown>;
}

export interface PaginatedResponse<T> {
  data: T[];
  links?: Record<string, string | null>;
  meta?: {
    current_page?: number;
    from?: number;
    last_page?: number;
    per_page?: number;
    to?: number;
    total?: number;
  };
}

export interface User {
  id: number;
  name: string;
  email: string;
  login?: string | null;
  role?: string | null;
  status?: string | null;
  is_admin?: boolean;
}

export interface AuthPayload {
  user: User;
  token: string;
}

export interface DashboardSummary {
  empresas_ativas?: number;
  passageiros_ativos?: number;
  orcamentos_abertos?: number;
  viagens_em_andamento?: number;
  financeiro_pendente?: number;
  alertas_abertos?: number;
  [key: string]: number | undefined;
}

export interface EntityRecord {
  id: number;
  nome?: string;
  name?: string;
  razao_social?: string | null;
  email?: string | null;
  telefone?: string | null;
  status?: string | null;
  created_at?: string | null;
  [key: string]: unknown;
}
