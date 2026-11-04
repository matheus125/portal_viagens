# Portal Viagens API

Nova API REST em Laravel criada separadamente do sistema legado `portal_viagens`.

## Requisitos

- PHP 8.3 ou superior
- Composer 2
- MySQL 8 ou SQLite para desenvolvimento local

## Como executar localmente

```bash
cd portal_viagens_api
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8000
```

## Acesso local inicial

O seeder cria um usuário apenas para desenvolvimento:

- Login: `admin`
- E-mail: `admin@portalviagens.local`
- Senha: `password`

Troque essa senha antes de qualquer ambiente compartilhado.

## Endpoints principais

Todos os endpoints versionados ficam em `/api/v1`.

- `POST /auth/login`
- `POST /auth/logout`
- `GET /auth/me`
- `GET /dashboard`
- `apiResource /empresas`
- `apiResource /passageiros`
- `apiResource /orcamentos`
- `GET|POST /viagens`
- `POST /viagens/{id}/analisar`
- `POST /viagens/{id}/aprovar`
- `POST /viagens/{id}/cancelar`
- `POST /viagens/{id}/validar-financeiro`
- `POST /viagens/{id}/emitir`
- `GET /financeiro/summary`
- `GET|POST /financeiro`
- `POST /financeiro/{id}/pagar`
- `POST /financeiro/{id}/cancelar`

## Observação de migração

A estrutura atual é a primeira fundação técnica baseada no levantamento em `portal_viagens/docs/migracao-laravel-quasar`. A migração de dados reais deve acontecer em etapa própria, com cópia validada do banco legado e plano de rollback.
