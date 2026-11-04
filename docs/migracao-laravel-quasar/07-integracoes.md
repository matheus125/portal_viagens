# 07 - Integracoes

## Confirmadas no codigo

| Integracao | Finalidade | Arquivos | Configuracao | Dados | Riscos | Migracao |
|---|---|---|---|---|---|---|
| MySQL | Persistencia principal | `Sql.php`, `sql/*.sql` | credenciais hardcoded e `mysql.cnf` | todo dominio | segredo exposto, sem `.env` | Laravel `.env`, migrations, backups |
| TCPDF | PDF backend de comprovantes e relatorios | `ViagensController`, `RelatoriosController` | Composer | HTML/dados tabulares para PDF | controller grande; layout acoplado | Service dedicado ou DomPDF/TCPDF encapsulado |
| jsPDF + autotable | PDF frontend legado | `views/admin/empresa.html`, `front_atual.html` | CDN | dados do modal | regras no cliente, dificil auditar | substituir por endpoint backend |
| SMTP/Gmail legado | Envio de e-mail para fluxo antigo Hcode | `Mailer.php`, `User::getForgot` | constantes no codigo | e-mail recuperacao | PHPMailer nao aparece no composer raiz; credencial placeholder | Laravel Mail/Notifications |
| CDNs frontend | Assets de UI | templates | links externos | CSS/JS | dependencia de rede; versoes espalhadas | bundle Quasar/Vite |
| API token propria | Protecao opcional da API atual | `ApiController`, `configuracoes` | chave `api.token` | dashboard/viagens/financeiro | se vazio, API aberta | Sanctum obrigatório |

## Configuracoes de integracao sem uso confirmado

- `whatsapp.token` em `views/admin/configuracoes.html`: campo existe, mas nao ha envio/chamada WhatsApp confirmada.
- `integracao.aerea` em configuracoes: campo existe e pacote Amadeus esta instalado, mas nao ha uso confirmado.
- `smtp.host` e `smtp.usuario` em configuracoes: campos existem, mas o `Mailer` legado usa constantes.
- `empresa.logo` e `pdf.assinatura`: campos existem; PDF atual usa timbrado local e assinatura fixa em trechos.

## Nao confirmado

- Gateways de pagamento.
- Companhias aereas/API de reservas em uso real.
- Google Maps/CEP.
- Armazenamento em nuvem.
- Assinatura digital.
- Webhooks.
- Sistemas fiscais.
- WhatsApp operacional.

## Recomendacao

- Migrar integracoes para services configurados por `.env` e tabela `settings` apenas para parametros nao sensiveis.
- Segredos devem ficar em vault/ambiente, nunca em `configuracoes.valor` exibido em formulario comum.
- Manter PDF no backend para comprovantes oficiais.
- Se Amadeus/WhatsApp forem necessarios, implementar adapters com logs, retries, rate limiting e modo sandbox.
