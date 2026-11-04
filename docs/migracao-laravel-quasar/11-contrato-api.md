# 11 - Contrato da API

## Padrao comum

Autenticacao: todos os endpoints abaixo exigem Sanctum, exceto login e recuperacao.

Headers:

- `Accept: application/json`
- `Content-Type: application/json`

Paginacao:

- Query: `page`, `per_page`
- Resposta: `data`, `meta`, `links`

## Auth

| Nome | Metodo | URL | Body | Sucesso | Erros |
|---|---|---|---|---|---|
| Login | POST | `/api/v1/auth/login` | `login`, `password` | 200 com user/token/session | 401, 422, 429 |
| Logout | POST | `/api/v1/auth/logout` | vazio | 204 | 401 |
| Usuario atual | GET | `/api/v1/auth/me` | n/a | 200 user/permissoes | 401 |
| Forgot | POST | `/api/v1/auth/forgot-password` | `email` | 200 mensagem generica | 422, 429 |
| Reset | POST | `/api/v1/auth/reset-password` | `token`, `email`, `password`, `password_confirmation` | 200 | 422 |

## Usuarios

| Metodo | URL | Permissao | Body/query | Resposta |
|---|---|---|---|---|
| GET | `/api/v1/usuarios` | usuarios.view | filtros nome/status/tipo | lista paginada |
| POST | `/api/v1/usuarios` | usuarios.create | person, login, email, nrphone, password, tipo_usuario, status, inadmin | 201 |
| GET | `/api/v1/usuarios/{id}` | usuarios.view | n/a | detalhe |
| PUT | `/api/v1/usuarios/{id}` | usuarios.update | person, login, email, nrphone, tipo_usuario, status, inadmin | 200 |
| PUT | `/api/v1/usuarios/{id}/password` | usuarios.update_password | password, password_confirmation | 200 |
| DELETE | `/api/v1/usuarios/{id}` | usuarios.delete | n/a | 204 |

## Empresas

| Metodo | URL | Permissao | Campos | Resposta |
|---|---|---|---|---|
| GET | `/api/v1/empresas` | empresas.view | filtros status/nome/cnpj | lista |
| POST | `/api/v1/empresas` | empresas.create | razao_social, nome_fantasia, cnpj, codigo_empresa, orgao, contrato, responsavel, telefone, email, endereco, cidade, uf, numero_os, status_os, consultor, local_servico, centro_custo, limite_orcamento, status | 201 |
| GET | `/api/v1/empresas/{id}` | empresas.view | n/a | detalhe |
| PUT | `/api/v1/empresas/{id}` | empresas.update | mesmos campos | 200 |
| DELETE | `/api/v1/empresas/{id}` | empresas.delete | n/a | 204 ou 409 se vinculada |

## Passageiros

| Metodo | URL | Permissao | Campos | Resposta |
|---|---|---|---|---|
| GET | `/api/v1/passageiros` | passageiros.view | filtros empresa/status/nome/cpf | lista |
| POST | `/api/v1/passageiros` | passageiros.create | empresa_id, orcamento_id, nome_passageiros, cpf, rg, data_nascimento, sexo, telefone, email, cargo, assento, valor, status | 201 |
| GET | `/api/v1/passageiros/{id}` | passageiros.view | n/a | detalhe |
| PUT | `/api/v1/passageiros/{id}` | passageiros.update | mesmos campos | 200 |
| DELETE | `/api/v1/passageiros/{id}` | passageiros.delete | n/a | 204 ou 409 se vinculado |

## Orcamentos

| Metodo | URL | Permissao | Campos | Resposta |
|---|---|---|---|---|
| GET | `/api/v1/orcamentos` | orcamentos.view | filtros empresa/status/origem/destino | lista |
| POST | `/api/v1/orcamentos` | orcamentos.create | empresa_id, localizador, status, data_emissao, origem, destino, duracao, escalas, bagagem, familia, classe, companhia, validade, tarifa, taxa, tx_embarque | 201 |
| GET | `/api/v1/orcamentos/{id}` | orcamentos.view | n/a | detalhe |
| PUT | `/api/v1/orcamentos/{id}` | orcamentos.update | mesmos campos | 200 |
| DELETE | `/api/v1/orcamentos/{id}` | orcamentos.delete | n/a | 204 ou 409 |

Validacao: `total` nao deve ser aceito do cliente; calcular ou manter coluna gerada.

## Viagens

| Metodo | URL | Permissao | Campos | Resposta |
|---|---|---|---|---|
| GET | `/api/v1/viagens` | viagens.view | filtros empresa/status/data/destino | lista |
| POST | `/api/v1/viagens` | viagens.create | empresa_id, orcamento_id, origem, destino, data_ida, data_volta, companhia, classe, escalas, bagagem, localizador, valor_total, observacoes, passageiros[] | 201 |
| GET | `/api/v1/viagens/{id}` | viagens.view | n/a | detalhe com passageiros, financeiro e emissoes |
| PUT | `/api/v1/viagens/{id}` | viagens.update | campos editaveis validados | 200 |
| POST | `/api/v1/viagens/{id}/analisar` | viagens.status | n/a | 200 |
| POST | `/api/v1/viagens/{id}/aprovar` | viagens.status | n/a | 200 |
| POST | `/api/v1/viagens/{id}/cancelar` | viagens.cancel | motivo opcional | 200 |
| POST | `/api/v1/viagens/{id}/validar-financeiro` | viagens.financeiro | n/a | 200 |
| POST | `/api/v1/viagens/{id}/emitir` | viagens.emitir | localizador/ticket opcional | 201/200 |
| GET | `/api/v1/viagens/{id}/comprovante.pdf` | viagens.pdf | n/a | PDF |

## Financeiro

| Metodo | URL | Permissao | Campos | Resposta |
|---|---|---|---|---|
| GET | `/api/v1/financeiro/summary` | financeiro.view | filtros periodo | resumo |
| GET | `/api/v1/financeiro` | financeiro.view | filtros tipo/status/empresa/viagem | lista |
| POST | `/api/v1/financeiro` | financeiro.create | empresa_id, viagem_id, tipo, centro_custo, descricao, valor_total, data_vencimento, status | 201 |
| POST | `/api/v1/financeiro/{id}/pagar` | financeiro.pay | data_pagamento opcional | 200 |
| POST | `/api/v1/financeiro/{id}/cancelar` | financeiro.cancel | motivo opcional | 200 |

## Relatorios

| Metodo | URL | Permissao | Query | Resposta |
|---|---|---|---|---|
| GET | `/api/v1/relatorios/viagens` | relatorios.view | periodo/status/empresa | JSON |
| GET | `/api/v1/relatorios/financeiro` | relatorios.financeiro | periodo/empresa/tipo | JSON |
| GET | `/api/v1/relatorios/destinos` | relatorios.view | periodo | JSON |
| GET | `/api/v1/relatorios/cancelamentos` | relatorios.view | periodo | JSON |
| GET | `/api/v1/relatorios/{tipo}.{formato}` | relatorios.export | filtros | PDF/CSV |

## Configuracoes

| Metodo | URL | Permissao | Campos | Resposta |
|---|---|---|---|---|
| GET | `/api/v1/configuracoes` | configuracoes.view | n/a | mapa de configuracoes nao sensiveis |
| PUT | `/api/v1/configuracoes` | configuracoes.update | chaves permitidas | 200 |

## Codigos HTTP

- 200: consulta/acao concluida.
- 201: recurso criado.
- 204: exclusao/logout sem corpo.
- 400: requisicao mal formada.
- 401: nao autenticado.
- 403: sem permissao.
- 404: recurso nao encontrado.
- 409: conflito de estado/vinculo.
- 422: validacao.
- 429: limite de requisicoes.
- 500: erro inesperado.
