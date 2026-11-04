# 05 - Modelo de Banco Atual

## Fonte principal

Arquivo confirmado: `sql/001_professional_travel_schema.sql`.

Banco identificado: `crud_passagens`.

## Tabelas confirmadas

| Tabela | Finalidade | PK | Campos principais | FKs/relacionamentos | Situacao |
|---|---|---|---|---|---|
| `tb_persons` | Dados pessoais de usuarios | `idperson` | person, email, nrphone, cpf | referenciada por `tb_users` | Funcional |
| `tb_users` | Credenciais e perfil | `iduser` | idperson, login, password, inadmin, tipo_usuario, status, failed_attempts, locked_until, last_login | `idperson -> tb_persons` | Funcional |
| `tb_userspasswordsrecoveries` | Recuperacao de senha legado | `idrecovery` | iduser, desip, dtrecovery | `iduser -> tb_users` | Parcial/legado |
| `logs` | Auditoria | `id` | iduser, modulo, acao, payload, ip, user_agent | `iduser` indexado, sem FK no SQL atual | Funcional |
| `empresas` | Empresas/orgaos/clientes corporativos | `id` | razao_social, cnpj, orgao, contrato, responsavel, telefone, email, OS, centro_custo, limite_orcamento, status | referenciada por passageiros/orcamentos/viagens/financeiro | Funcional |
| `passageiros` | Passageiros/viajantes | `id_passageiros` | empresa_id, orcamento_id, nome, CPF, RG, nascimento, contato, cargo, assento, valor, status | `empresa_id -> empresas`; `orcamento_id` sem FK confirmada | Funcional |
| `orcamentos` | Cotacoes/orcamentos de trechos | `id` | empresa_id, localizador, status, datas, origem, destino, tarifa, taxa, tx_embarque, total gerado | `empresa_id -> empresas` | Funcional |
| `viagens` | Solicitacoes e viagens operacionais | `id` | empresa_id, orcamento_id, consultor_id, origem, destino, datas, status, valor_total | `empresa_id -> empresas`, `orcamento_id -> orcamentos`, `consultor_id -> tb_users` | Funcional |
| `viagem_passageiros` | Pivot viagem-passageiro | composta `viagem_id, passageiro_id` | assento, ticket, valor | `viagem_id -> viagens`, `passageiro_id -> passageiros` | Funcional |
| `emissoes` | Emissoes/tickets | `id` | viagem_id, localizador, ticket, qr_code, pdf_path, data_emissao, emitido_por | `viagem_id -> viagens`, `emitido_por -> tb_users` | Funcional |
| `financeiro` | Lancamentos financeiros | `id` | empresa_id, viagem_id, tipo, centro_custo, descricao, valor_total, vencimento, pagamento, status | `empresa_id -> empresas`, `viagem_id -> viagens` | Funcional |
| `reembolsos` | Reembolsos | `id` | viagem_id, passageiro_id, valor, motivo, status | `viagem_id -> viagens`, `passageiro_id -> passageiros` | Sem uso aparente |
| `anexos` | Arquivos anexados | `id` | entidade, entidade_id, nome_original, path, mime_type, uploaded_by | `uploaded_by -> tb_users` | Sem uso aparente |
| `configuracoes` | Parametros do sistema | `id` | chave, valor, tipo | chave unica | Funcional |
| `alertas_operacionais` | Alertas do dashboard | `id` | titulo, tipo, data_referencia, resolvido | sem FK | Parcial |

## Views e procedures

Confirmado:

- View `users`: consolida `tb_users` e `tb_persons`.
- View `tb_passageiros`: alias de `passageiros`.
- Procedures: `sp_users_save`, `sp_usersupdate_save`, `sp_users_delete`, `sp_userspasswordsrecoveries_create`, `sp_consulta_contatos_empresa`, `sp_salvar_contato_empresa`, `sp_listar_passageiros`, `sp_salvar_passageiro`, `sp_listar_orcamentos`, `sp_salvar_orcamento`.

## Relacionamentos confirmados

- Pessoa possui um ou mais usuarios via `tb_users.idperson`.
- Empresa possui muitos passageiros via `passageiros.empresa_id`.
- Empresa possui muitos orcamentos via `orcamentos.empresa_id`.
- Empresa possui muitas viagens via `viagens.empresa_id`.
- Empresa possui muitos lancamentos financeiros via `financeiro.empresa_id`.
- Orcamento pode estar associado a muitas viagens via `viagens.orcamento_id`.
- Viagem pertence opcionalmente a um consultor usuario via `viagens.consultor_id`.
- Viagem possui muitos passageiros por `viagem_passageiros`.
- Passageiro pertence a muitas viagens por `viagem_passageiros`.
- Viagem possui muitas emissoes.
- Emissao pode pertencer a um usuario emissor.
- Viagem possui muitos lancamentos financeiros.
- Viagem pode possuir reembolsos.
- Passageiro pode possuir reembolsos.
- Usuario pode enviar anexos.

## Inconsistencias

- `passageiros.orcamento_id` existe, mas nao tem FK no schema.
- Nomenclatura mistura portugues e ingles: `tb_users`, `tb_persons`, `empresas`, `passageiros`, `financeiro`.
- PK de passageiros usa `id_passageiros`, diferente do padrao `id`.
- `views-cache` versiona cache gerado.
- `backup-final.sql` possui schema antigo de e-commerce, nao alinhado ao dominio atual.
- Algumas tabelas existem sem CRUD confirmado: `reembolsos`, `anexos`.

## Campos de auditoria

- Varios cadastros usam `created_at` e alguns `updated_at`.
- `tb_users` usa `dtregister`, nao `created_at`.
- `logs` registra usuario, modulo, acao, payload, IP e user-agent.
- Nao ha soft delete confirmado.
