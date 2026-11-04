# 06 - Regras de Negocio

## Regras confirmadas

| Regra | Descricao | Origem | Entidades | Condicoes/calculos | Nova API |
|---|---|---|---|---|---|
| Login por tres identificadores | Usuario autentica com login, e-mail ou CPF | `User::login`, `AuthController::findUser` | `tb_users`, `tb_persons` | busca por `login OR email OR cpf`; senha via `password_verify` | `AuthService::login` |
| Bloqueio por tentativas | Apos 5 falhas, bloqueia por 15 minutos | `AuthController::registerFailedAttempt` | `tb_users` | incrementa `failed_attempts`; seta `locked_until` | RateLimiter + campos de bloqueio |
| Status ativo obrigatorio | Usuario com status diferente de `Ativo` nao passa em `checkLogin` | `User::checkLogin` | `tb_users` | verifica sessao e status | middleware `active_user` |
| Sessao expira por inatividade | Timeout de 1800s | `AuthGuard::ensureSession` | sessao | compara `last_activity` | Sanctum + expirar sessao/token |
| Perfil administrativo legado | `inadmin = 1` habilita acesso admin | `User::checkLogin` | `tb_users` | booleano `inadmin` | migrar para roles/policies |
| Perfis nomeados | Financeiro/config/relatorios usam `tipo_usuario` | `AuthGuard::requireRole` | `tb_users` | Administrador sempre passa | Policies/Gates por modulo |
| Empresa ativa default | Criacao de empresa assume `Ativa` | `Colaboradores::salvar_contato_empresa` | `empresas` | status default se vazio | FormRequest default |
| Limite/valores em moeda BR | Strings BRL viram float | `money()` em modelos | empresas/orcamentos/financeiro/viagens | remove `R$`, pontos, troca virgula por ponto | Cast Money/decimal padronizado |
| Passageiro precisa de e-mail valido | Backend rejeita e-mail invalido | `Passageiros::salvar_orcamentos` | `passageiros` | `filter_var` | `PassageiroRequest` |
| Duplicidade passageiro | Erro SQL 23000 vira mensagem de CPF/e-mail duplicado | `Passageiros::salvar_orcamentos` | `passageiros` | unique CPF no banco; email apenas index no SQL atual | validar unique conforme regra aprovada |
| Orcamento tem total gerado | `total = tarifa + taxa + tx_embarque` | SQL `orcamentos.total` | `orcamentos` | coluna generated stored | manter generated ou calcular em accessor/service |
| Orcamento default pendente | Status default `Pendente` | SQL/model | `orcamentos` | se vazio, usa `Pendente` | enum `OrcamentoStatus` |
| Viagem criada como solicitacao | Nova viagem inicia em `Solicitacao` | `Viagem::create` | `viagens` | insert fixa status | enum `ViagemStatus` |
| Viagem com passageiros | Criacao insere pivot para passageiros marcados | `Viagem::create` | `viagens`, `viagem_passageiros` | transacao; valor do pivot recebe valor_total | action `CreateViagem` transacional |
| Status de viagem permitido | Status limitado a 6 valores | `Viagem::changeStatus` | `viagens` | `Solicitacao`, `Em analise`, `Aprovada`, `Emitida`, `Cancelada`, `Finalizada` | enum e transition policy |
| Validacao financeira | Cria lancamento `Receber` apenas se nao existir para viagem | `Viagem::validateFinance` | `financeiro`, `viagens` | descricao `Viagem origem x destino`; vencimento hoje | action `ValidarFinanceiroViagem` |
| Emissao idempotente parcial | Se nao existir emissao, cria; sempre marca viagem como emitida | `Viagem::emit` | `emissoes`, `viagens`, `viagem_passageiros` | localizador default `CNF{id}`; ticket `TKT{ymd}{id}` | action `EmitirViagem` com lock |
| Financeiro pagar | Marca lancamento como `Pago` e `data_pagamento = CURDATE()` | `Financeiro::markPaid` | `financeiro` | nao valida status atual | endpoint `pagar` com regras |
| Financeiro cancelar | Marca lancamento como `Cancelado` | `Financeiro::cancel` | `financeiro` | nao valida status atual | endpoint `cancelar` |
| Lucro pago | Recebidos pagos menos pagar/reembolso/comissao pagos | `Financeiro::summary` | `financeiro` | soma condicional | `FinanceiroService::summary` |
| Relatorios | Exporta datasets por tipo | `RelatoriosController::dataset` | viagens/financeiro | default para viagens se tipo desconhecido | validar tipo e formato |
| Auditoria nao bloqueante | Falha ao logar auditoria e ignorada | `AuditService::log` | `logs` | catch amplo | usar logging robusto sem derrubar fluxo |

## Possiveis inconsistencias

- Recuperacao de senha exibe senha temporaria na propria tela, o que e inseguro.
- Status de viagem pode mudar livremente para analisar/aprovar/cancelar sem validar transicoes.
- Acao emitir nao exige status `Aprovada`.
- `validateFinance` nao altera status da viagem nem vincula parcela; cria apenas um lancamento `Receber`.
- A regra de duplicidade menciona CPF ou e-mail, mas o SQL principal garante unique para CPF e index para e-mail em `passageiros`.
- `financeiro.status = Vencido` existe no enum, mas nao ha rotina confirmada para marcar vencidos.
- `reembolsos` existe, mas nao ha regra operacional implementada.

## Precisa validar manualmente

- Se e-mail de passageiro deve ser obrigatorio em todos os casos.
- Se passageiros podem repetir e-mail.
- Se viagens podem ser emitidas sem aprovacao.
- Se valor por passageiro deve ser o total da viagem ou rateio.
- Como devem funcionar comissoes e reembolsos.
- Se empresas representam clientes, fornecedores, orgaos ou agencias.
