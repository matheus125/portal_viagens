# 17 - Riscos e Pendencias

## Riscos principais

| Risco | Severidade | Mitigacao |
|---|---|---|
| Credenciais expostas no repositorio | Critica | rotacionar, mover para `.env`, limpar historico se aplicavel |
| Schema real diferente do SQL analisado | Alta | comparar banco de homologacao/producao antes de migrar |
| Regras de negocio implícitas em tela legada | Alta | validar fluxos com usuarios e exemplos reais |
| API atual potencialmente publica | Alta | restringir acesso e monitorar logs |
| Exclusoes por GET no legado | Alta | cuidado operacional ate migrar |
| Senhas temporarias exibidas | Alta | substituir por reset seguro |
| Falta de testes | Alta | cobrir modulos criticos antes do corte |
| Tabelas sem uso aparente podem conter dados reais | Media | consultar banco real antes de descartar |
| Dependencia de CDNs | Media | empacotar frontend no Quasar |
| Regras financeiras incompletas | Media | homologar com usuarios financeiros |

## Pendencias de validacao humana

- Confirmar banco de producao e volumetria.
- Confirmar perfis e permissoes por modulo.
- Confirmar se `empresas` sao clientes, orgaos, agencias ou fornecedores.
- Confirmar se ha multiempresa/multitenancy.
- Confirmar uso de `reembolsos` e `anexos`.
- Confirmar se WhatsApp/Amadeus/SMTP devem ser implementados de fato.
- Confirmar regras de status de viagem.
- Confirmar politica de exclusao: hard delete, soft delete ou inativacao.
- Confirmar regras de emissao, ticket e localizador.
- Confirmar calculos de comissao, reembolso e lucro.
- Confirmar telas antigas ainda acessadas por usuarios.
