# 15 - Estrategia de Testes

## Backend

- Unitarios para services/actions de negocio.
- Feature/API para CRUDs, auth, permissoes e validacoes.
- Testes de migracao com banco staging.
- Testes de regressao para totais financeiros e relatorios.
- Testes de PDF verificando status HTTP, conteudo minimo e permissao.

## Frontend

- Componentes: formularios, tabelas, status badges, dialogs.
- Stores Pinia: auth, filtros e fluxos.
- Composables: formatacao monetaria/data, permissoes.
- Navegacao: guards e redirecionamentos.
- E2E: login, CRUD empresa/passageiro/orcamento, criar viagem, aprovar, emitir, financeiro.

## Funcionalidades criticas obrigatorias

- Login, bloqueio e logout.
- Recuperacao de senha segura.
- Controle de permissao por perfil.
- Cadastro/edicao/exclusao segura de usuarios.
- Cadastro de empresa.
- Cadastro de passageiro com validacao.
- Orcamento com total correto.
- Criacao de viagem transacional.
- Mudanca de status de viagem.
- Emissao de passagem.
- Validacao financeira.
- Pagamento/cancelamento financeiro.
- Relatorios PDF/CSV.
- Migracao de usuarios/senhas e valores financeiros.

## Dados de teste

- Usuario Administrador, Financeiro, Consultor, Operador, Supervisor.
- Empresa ativa/inativa.
- Passageiro com e-mail valido e duplicidade de CPF.
- Orcamento com tarifa/taxa/embarque.
- Viagem sem passageiros, com passageiro, aprovada, emitida e cancelada.
- Lancamentos Receber/Pagar/Reembolso/Comissao em status Aberto/Pago/Cancelado.
