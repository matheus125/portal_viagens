# 02 - Inventario Funcional

## Resumo

Foram confirmados 9 modulos funcionais principais e 3 capacidades auxiliares: API REST simples, auditoria/logs e configuracoes.

## Funcionalidades confirmadas

| Funcionalidade | Objetivo | Perfis envolvidos | Rotas/telas | Arquivos | Entradas | Saidas | Tabelas | Regras | Situacao |
|---|---|---|---|---|---|---|---|---|---|
| Login | Autenticar usuario por login, e-mail ou CPF | Usuarios administrativos | `/admin/login`, `/login` | `AuthController`, `User`, `views/admin/login.html` | login/cpf/e-mail, senha, CSRF | sessao e redirecionamento | `tb_users`, `tb_persons`, `logs` | senha com `password_verify`, 5 falhas bloqueiam 15 min | Funcional |
| Logout | Encerrar sessao | Usuarios autenticados | `/admin/logout`, `/logout` | `AuthController`, `User` | sessao | redirecionamento ao login | `logs` | registra auditoria | Funcional |
| Recuperacao de senha | Gerar senha temporaria | Usuario com e-mail cadastrado | `/admin/forgot`, `/forgot` | `AuthController`, `views/admin/forgot.html` | e-mail, CSRF | senha temporaria exibida na tela | `tb_users`, `tb_persons`, `logs` | valida e-mail, reseta senha e status | Com erro potencial |
| Dashboard | Exibir indicadores operacionais | autenticado | `/`, `/dashboard`, `/admin/index` | `DashboardController`, `DashboardService`, `views/admin/index.html` | sessao | totais e graficos | `viagens`, `passageiros`, `financeiro`, `empresas`, `emissoes`, `alertas_operacionais` | fallback se banco nao inicializado | Funcional |
| Usuarios | CRUD administrativo de usuarios | autenticado, inadmin; papeis indiretos | `/admin/usuarios` | `routes/usuarios.php`, `User`, `views/admin/users*.html` | pessoa, login, email, telefone, senha, tipo, status, inadmin | listas/formularios | `tb_users`, `tb_persons` | procedures `sp_users_*`, hash de senha | Funcional com risco |
| Empresas/orgaos | Cadastro de empresas, orgaos e dados de contrato/OS | autenticado | `/admin/empresas`, `/admin/empresa/create` | `routes/empresas.php`, `Colaboradores`, `views/admin/empresas.html`, `empresa-create.html` | razao social, codigo, orgao, contrato, UF, OS, contato, centro custo | lista/formulario | `empresas` | status default `Ativa`, limite convertido de BRL | Funcional |
| Passageiros | Cadastro de passageiros/viajantes | autenticado | `/admin/passageiros` | `routes/passageiros.php`, `Passageiros`, `views/admin/passageiros*.html` | nome, CPF, RG, nascimento, sexo, telefone, e-mail, empresa, cargo, status | lista/formulario/JSON opcional | `passageiros`, `empresas` | e-mail obrigatoriamente valido no backend; duplicidade CPF/e-mail tratada | Funcional |
| Orcamentos/cotacoes | Cadastro de cotacoes de voo | autenticado | `/admin/orcamentos`, `/admin/cotacoes` | `routes/orcamentos.php`, `Orcamentos`, `views/admin/orcamentos*.html` | empresa, localizador, status, data, origem, destino, tarifa, taxa, tx embarque | lista/formulario/JSON opcional | `orcamentos`, `empresas` | total gerado no banco = tarifa + taxa + tx_embarque | Parcialmente funcional |
| Viagens | Criar solicitacao, acompanhar detalhes e status | autenticado | `/admin/viagens` | `ViagensController`, `Viagem`, `views/admin/viagens*.html` | empresa, orcamento, passageiros, origem, destino, datas, companhia, valor | lista, detalhe, status, PDF | `viagens`, `viagem_passageiros`, `passageiros`, `orcamentos`, `emissoes`, `financeiro` | status controlado, criacao em transacao | Funcional |
| Emissao de passagem | Gerar emissao/logica de ticket e PDF | autenticado | `/admin/viagens/:id/emitir`, `/pdf` | `ViagensController`, `Viagem` | id viagem, usuario, CSRF para emitir | registro em `emissoes`, tickets, comprovante PDF | `emissoes`, `viagens`, `viagem_passageiros` | localizador `CNF{id}` se vazio; ticket `TKT{data}{id}` | Funcional |
| Financeiro | Lancamentos a pagar/receber/reembolso/comissao | Administrador, Financeiro, Supervisor | `/admin/financeiro` | `FinanceiroController`, `Financeiro`, `views/admin/financeiro.html` | tipo, empresa, viagem, centro custo, descricao, valor, vencimento, status | dashboard financeiro e lista | `financeiro`, `empresas`, `viagens` | pagar marca `Pago` e data atual; cancelar marca `Cancelado` | Funcional |
| Validacao financeira da viagem | Criar receber para viagem se inexistente | autenticado | `/admin/viagens/:id/financeiro` | `ViagensController`, `Viagem` | id viagem, CSRF | lancamento financeiro | `financeiro`, `viagens`, `empresas` | nao duplica se ja existir `Receber` para viagem | Funcional |
| Relatorios | Listar e exportar relatorios | Administrador, Financeiro, Supervisor, Consultor | `/admin/relatorios`, `/admin/relatorios/:tipo/:formato` | `RelatoriosController`, `Relatorio`, `views/admin/relatorios.html` | tipo, formato | HTML, CSV, Excel CSV ou PDF | `viagens`, `financeiro`, `empresas` | tipos: viagens, financeiro, destinos, cancelamentos | Funcional |
| Configuracoes | Editar parametros livres | Administrador | `/admin/configuracoes` | `ConfiguracoesController`, `Configuracao`, `views/admin/configuracoes.html` | chaves livres, CSRF | grava config | `configuracoes` | upsert por chave | Funcional |
| API REST simples | Expor dashboard, viagens e financeiro | publico se token ausente; token opcional | `/api/v1/dashboard`, `/viagens`, `/financeiro` | `ApiController` | header `X-API-Token` ou query `token` se configurado | JSON | varias | se `api.token` vazio, libera acesso | Com erro potencial |
| Comprovante legado via browser | Montar PDF no frontend com modais | rota nao confirmada | `views/admin/empresa.html`, `front_atual.html` | JS inline, jsPDF | selecao manual de passageiros/destinos | `comprovante.pdf` no browser | dados renderizados no template | calculos no cliente | Sem uso aparente |

## Funcionalidades procuradas e nao confirmadas

- Fornecedores: nao confirmado.
- Agencias como entidade separada: nao confirmado; `empresas` parece representar empresas/orgaos clientes.
- Hospedagens: nao confirmado.
- Pacotes de viagens: nao confirmado como entidade; apenas dominio desejado.
- Seguro viagem: nao confirmado.
- Roteiros personalizados: nao confirmado.
- Passaporte e vistos: nao confirmado.
- Pagamentos parcelados: nao confirmado.
- Gateways de pagamento: nao confirmado.
- Uploads/anexos ativos: tabela existe, mas nao ha tela/handler confirmado.
- Notificacoes reais: menu contem placeholders "BACKUP"; nao ha envio real confirmado.
- Filas/tarefas agendadas: nao confirmado.
