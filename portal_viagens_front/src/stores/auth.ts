import { defineStore } from 'pinia';
import { api } from '@/boot/axios';
import type { ApiResponse, AuthPayload, User } from '@/types/api';

interface AuthState {
  token: string | null;
  user: User | null;
  loading: boolean;
}

export const useAuthStore = defineStore('auth', {
  state: (): AuthState => ({
    token: window.localStorage.getItem('portal_viagens_token'),
    user: null,
    loading: false,
  }),

  getters: {
    isAuthenticated: (state) => Boolean(state.token),
    userName: (state) => state.user?.name || 'Usuário',
  },

  actions: {
    async login(credentials: { login: string; password: string }) {
      this.loading = true;

      try {
        const { data } = await api.post<ApiResponse<AuthPayload>>('/auth/login', credentials);
        this.token = data.data.token;
        this.user = data.data.user;
        window.localStorage.setItem('portal_viagens_token', this.token);

        return data;
      } finally {
        this.loading = false;
      }
    },

    async fetchMe() {
      if (!this.token || this.user) {
        return this.user;
      }

      const { data } = await api.get<ApiResponse<User>>('/auth/me');
      this.user = data.data;

      return this.user;
    },

    async logout() {
      try {
        if (this.token) {
          await api.post('/auth/logout');
        }
      } finally {
        this.token = null;
        this.user = null;
        window.localStorage.removeItem('portal_viagens_token');
      }
    },
  },
});
