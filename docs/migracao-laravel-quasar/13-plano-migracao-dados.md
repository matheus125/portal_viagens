# 13 - Plano de Migracao de Dados

## Principios

- Nao resetar nem perder dados atuais.
- Executar em ambiente de homologacao primeiro.
- Gerar backup completo de banco e arquivos antes de qualquer carga.
- Preservar IDs quando necessario para rastreabilidade.
- Rodar migracao em etapas repetiveis e auditaveis.

## Mapeamento inicial

| Atual | Novo Laravel | Observacao |
|---|---|---|
| `tb_persons` + `tb_users` | `users` + perfil ou `people` | decidir se unifica pessoa em user |
| `empresas` | `empresas` | manter entidade |
| `passageiros` | `passageiros` | avaliar renomear PK para `id` mantendo campo legado |
| `orcamentos` | `orcamentos` | manter total calculado |
| `viagens` | `viagens` | preservar status |
| `viagem_passageiros` | `passageiro_viagem` | pivot Laravel |
| `emissoes` | `emissoes` | manter localizador/ticket |
| `financeiro` | `lancamentos_financeiros` ou `financeiro` | escolher convencao |
| `logs` | `activity_logs` ou `audit_logs` | migrar auditoria |
| `configuracoes` | `settings` ou `configuracoes` | nao migrar segredos para tela comum |
| `alertas_operacionais` | `alertas_operacionais` | validar uso |
| `anexos` | `anexos` | migrar se houver arquivos |
| `reembolsos` | `reembolsos` | migrar se houver dados/uso |

## Senhas

- Hashes atuais usam `password_hash`/bcrypt compatível.
- Migrar hashes sem descriptografar.
- Ativar `Hash::needsRehash` no login para atualizar algoritmo/custo gradualmente.
- Invalidar ou revisar senhas temporarias geradas pelo fluxo antigo.

## Conversoes

- Datas: padronizar timezone e tipos `date/datetime`.
- Moedas: converter para decimal(12,2), nunca float em memoria para calculos criticos.
- Status: mapear enums exatamente; tratar acentos e valores legados.
- CPF/CNPJ/telefone: manter valor original e criar normalizado se necessario.
- `id_passageiros`: preservar como `legacy_id` se PK nova for `id`.

## Validacao dos dados migrados

- Contagem por tabela antes/depois.
- Soma de valores financeiros por tipo/status antes/depois.
- Soma de orcamentos por total antes/depois.
- Amostragem de viagens com passageiros, emissoes e financeiro.
- Verificacao de usuarios ativos/inativos/bloqueados.
- Relatorios antigos vs novos para o mesmo periodo.

## Rollback

- Backup SQL completo.
- Snapshot de arquivos/anexos.
- Scripts idempotentes de migracao.
- Tabelas de staging para transformacoes.
- Manter sistema legado em modo somente leitura durante corte final.

## Pendencias

- Confirmar banco real de producao.
- Confirmar se existem arquivos de anexos fora do repo.
- Confirmar volumetria.
- Confirmar dados em `backup-final.sql` devem ser ignorados.
