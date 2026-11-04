# 18 - Resumo Executivo

## O que o sistema faz

O sistema atual e um portal administrativo para gestao de viagens corporativas/operacionais. Ele permite autenticar usuarios, cadastrar empresas/orgaos, passageiros, orcamentos/cotacoes, criar viagens, alterar status, emitir comprovantes PDF, criar lancamentos financeiros, consultar dashboard e exportar relatorios.

## Tecnologias atuais

- PHP custom legado.
- Slim 2 para rotas.
- RainTPL para templates.
- MySQL.
- AdminLTE/Bootstrap no frontend server-side.
- TCPDF para PDFs backend.
- jsPDF em tela legada.

## Quantidades

- Modulos principais confirmados: 9.
- Telas ativas/candidatas mapeadas: 20.
- Declaracoes de rotas Slim: 81.
- Tabelas no schema principal: 15.
- API REST atual: 3 endpoints GET.

## Principais regras de negocio

- Login por login/e-mail/CPF.
- Bloqueio de usuario apos 5 falhas por 15 minutos.
- Perfis: Administrador, Financeiro, Consultor, Operador e Supervisor.
- Orcamento totaliza tarifa + taxa + taxa de embarque.
- Viagem nasce como `Solicitacao`.
- Status de viagem permitido: `Solicitacao`, `Em analise`, `Aprovada`, `Emitida`, `Cancelada`, `Finalizada`.
- Emissao gera localizador/ticket quando inexistentes e marca viagem como `Emitida`.
- Financeiro calcula receber, pagar, reembolsos, comissoes e lucro pago.

## Principais integracoes

- MySQL.
- TCPDF.
- CDNs de UI.
- SMTP legado configurado no codigo, com uso atual nao confirmado.
- Amadeus e WhatsApp aparecem como dependencia/campo de configuracao, mas sem uso operacional confirmado.

## Principais problemas

- Credenciais expostas no repositorio.
- API pode ficar publica se token nao estiver configurado.
- Exclusoes por GET.
- Recuperacao de senha insegura.
- Debug habilitado.
- Codigo de aplicacao dentro de `vendor`.
- Regras de negocio em rotas, models estaticos e views.
- Falta de testes, Docker real e documentacao atualizada.

## Arquitetura recomendada

- Backend Laravel API REST com Sanctum, Form Requests, Resources, Services/Actions, Policies, Enums, Jobs e logs estruturados.
- Frontend Quasar/Vue 3 com Composition API, Pinia, Vue Router, Axios e guards por permissao.
- Banco MySQL preservando dados e migrando com scripts auditaveis.
- Projetos novos separados do legado.

## Ordem de reconstrução

1. Base Laravel/API/auth/permissoes.
2. Cadastros: empresas, passageiros, orcamentos.
3. Viagens e emissao.
4. Financeiro.
5. Relatorios/PDF.
6. Frontend Quasar completo.
7. Migracao de dados, homologacao e corte.

## Complexidade por modulo

| Modulo | Complexidade | Motivo |
|---|---|---|
| Auth/usuarios/permissoes | Alta | migracao segura de senhas e permissoes |
| Dashboard | Media | agregacoes e graficos |
| Empresas | Media | cadastro simples, mas com dados corporativos |
| Passageiros | Media | validacoes documentais a confirmar |
| Orcamentos | Media | calculos e JSON parcial |
| Viagens | Muito alta | fluxo operacional, status, passageiros, emissao, PDF |
| Financeiro | Alta | calculos, status e integridade |
| Relatorios | Alta | exportacoes e conciliacao com legado |
| Configuracoes | Media | separar segredos de parametros |
| Migracao de dados | Muito alta | exige banco real, validacao e rollback |

## Pendencias

Nao ha dados suficientes para estimar prazo com confianca. Antes disso, e necessario validar volumetria, regras financeiras, uso das telas legadas, integracoes desejadas e banco real.
