# 10 - Arquitetura Proposta

## Backend Laravel

Recomendacao:

- Laravel 12 ou versao LTS/estavel disponivel no ambiente alvo.
- PHP 8.3+.
- MySQL 8+ ou MariaDB compativel, validando recursos como generated columns.
- Laravel Sanctum para SPA.
- API REST versionada em `/api/v1`.
- Redis opcional para cache, fila e rate limit.

## Estrutura backend sugerida

```txt
app/
├── Actions/
├── Enums/
├── Exceptions/
├── Http/
│   ├── Controllers/Api/V1/
│   ├── Requests/
│   └── Resources/
├── Models/
├── Policies/
├── Services/
├── Jobs/
├── Notifications/
└── Observers/
```

## Models iniciais

- User
- Person/Profile ou dados pessoais incorporados em User
- Empresa
- Passageiro
- Orcamento
- Viagem
- Emissao
- LancamentoFinanceiro
- Reembolso, apenas se validado
- Anexo, apenas se validado
- Configuracao
- AuditLog
- AlertaOperacional

## Padroes

- Controllers enxutos.
- Form Requests para validacao.
- API Resources para resposta.
- Services/Actions para regras: `CreateViagem`, `EmitirViagem`, `ValidarFinanceiroViagem`, `GerarComprovantePdf`.
- Enums para status e tipos financeiros.
- Policies para autorizacao.
- Events/Listeners para auditoria, emissao e financeiro.
- Jobs para PDFs, e-mails e integracoes externas quando necessarias.
- Repositories apenas se houver fonte de dados externa real ou consultas muito especializadas.

## Respostas JSON

Sucesso:

```json
{
  "success": true,
  "message": "Operacao realizada com sucesso.",
  "data": {}
}
```

Erro de validacao:

```json
{
  "success": false,
  "message": "Os dados informados sao invalidos.",
  "errors": {
    "email": ["O campo e-mail e obrigatorio."]
  }
}
```

## API

- Prefixo: `/api/v1`.
- Autenticacao: Sanctum.
- Paginacao: `per_page`, `page`.
- Filtros: `filter[nome]`, `filter[status]`, `filter[empresa_id]`.
- Ordenacao: `sort=created_at` ou `sort=-created_at`.
- Erros: handler central com 400, 401, 403, 404, 409, 422, 429, 500.
- Uploads: storage privado, antivirus/validacao se necessario.
- Auditoria: middleware/observer para acoes sensiveis.

## Autorizacao

Perfis confirmados no banco:

- Administrador
- Financeiro
- Consultor
- Operador
- Supervisor

Proposta:

- `Administrador`: acesso total.
- `Supervisor`: viagens, relatorios e financeiro operacional.
- `Financeiro`: financeiro e relatorios financeiros.
- `Consultor`: viagens, passageiros, orcamentos e relatorios permitidos.
- `Operador`: cadastros operacionais basicos, conforme validacao.

## Multitenancy

Nao foi confirmado suporte multiempresa/multitenancy. O codigo parece trabalhar com uma unica instalacao que cadastra varias `empresas` como clientes/orgaos. Recomenda-se nao implementar multitenancy sem validacao humana.

## Frontend

Ver `12-estrutura-frontend-quasar.md`.
