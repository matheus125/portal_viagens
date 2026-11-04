# 14 - Plano de Implementacao

## Fase 1 - Auditoria e arquitetura

Escopo: validar este levantamento com usuarios-chave, fechar escopo, escolher convencoes e ambiente.

Entregaveis: modelo de dados aprovado, backlog, matriz de permissoes, plano de migracao.

Criterios de aceite: escopo confirmado e sem funcionalidades presumidas.

## Fase 2 - Base Laravel API

Escopo: projeto Laravel separado, Docker, MySQL, Sanctum, padrao JSON, logs, usuarios/perfis.

Dependencias: decisao sobre versao PHP/Laravel e banco.

Riscos: migrar auth sem quebrar senhas.

Criterios: login/logout/me funcionando, seeds de roles, tests de auth.

## Fase 3 - Cadastros principais

Escopo: empresas, passageiros, orcamentos.

Dependencias: permissions e migrations.

Riscos: dados duplicados CPF/CNPJ/e-mail.

Criterios: CRUDs com validacao, filtros, paginacao e auditoria.

## Fase 4 - Viagens e fluxo operacional

Escopo: criacao de viagem, vinculo de passageiros, detalhe, status, emissao.

Dependencias: cadastros principais.

Riscos: transicoes de status hoje pouco controladas.

Criterios: regras confirmadas implementadas e testadas.

## Fase 5 - Financeiro e relatorios

Escopo: lancamentos, pagar/cancelar, resumo, relatorios PDF/CSV.

Dependencias: viagens.

Riscos: calculo financeiro precisa validacao com dados reais.

Criterios: totais batem com legado em amostra.

## Fase 6 - Frontend Quasar

Escopo: login, dashboard, layout, tabelas, formularios, dialogs, permissao visual.

Dependencias: API estavel.

Riscos: telas legadas tinham logica no cliente que precisa ser separada.

Criterios: fluxos principais navegaveis em desktop/tablet/mobile.

## Fase 7 - Migracao, homologacao e publicacao

Escopo: migrar dados, testar, treinar, corte controlado.

Dependencias: ambiente de homologacao e backup.

Riscos: divergencia de schema real.

Criterios: validacao de contagens, somas, relatorios, login e operacao diaria.

## Ordem recomendada

1. Aprovar levantamento.
2. Criar projetos separados `portal_viagens_api` e `portal_viagens_front`.
3. Implementar base de auth/permissoes.
4. Migrar cadastros.
5. Migrar viagens/financeiro.
6. Recriar relatorios/PDF.
7. Migrar dados.
8. Homologar e publicar.
