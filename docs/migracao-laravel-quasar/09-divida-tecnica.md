# 09 - Divida Tecnica

| Prioridade | Item | Evidencia | Impacto | Recomendacao |
|---|---|---|---|---|
| Correcao imediata | Credenciais no codigo/repositorio | `Sql.php`, `mysql.cnf` | risco de acesso indevido | rotacionar e mover para ambiente |
| Correcao imediata | API sem auth obrigatoria | `ApiController::guard` | exposicao de dados | exigir auth/token sempre |
| Correcao imediata | Exclusoes via GET | rotas de usuarios/empresas/passageiros/orcamentos | perda acidental/CSRF | mudar para DELETE/POST no novo sistema |
| Corrigir durante a migracao | Controllers/rotas com regras misturadas | closures em `routes/*.php` | baixa testabilidade | Laravel controllers + services + requests |
| Corrigir durante a migracao | Modelos estaticos e SQL espalhado | `app/Models`, `vendor/API` | acoplamento alto | Eloquent models e query scopes |
| Corrigir durante a migracao | Codigo de app dentro de `vendor` | `vendor/API/php-classes/src` | risco de sobrescrever em composer install | mover para `app/` no novo projeto |
| Corrigir durante a migracao | README errado de e-commerce | `README.md` | onboarding ruim | nova documentacao |
| Corrigir durante a migracao | Templates legados gigantes | `views/admin/empresa.html` 1232 linhas | manutencao dificil | decompor em componentes Quasar |
| Corrigir durante a migracao | JS inline e CDN espalhados | views admin | dificil testar/versionar | composables/services e bundle Quasar |
| Corrigir durante a migracao | Nomenclatura inconsistente | `tb_users`, `passageiros.id_passageiros` | confusao e mapeamento dificil | convencoes Laravel |
| Corrigir durante a migracao | Sem testes automatizados do app | ausencia de `phpunit.xml`/tests | regressao alta | Feature/Unit/E2E |
| Corrigir durante a migracao | Sem Docker real encontrado | README menciona, arquivo ausente | setup fragil | Docker Compose para API/banco/redis |
| Corrigir durante a migracao | Validacao insuficiente | empresas/viagens/financeiro | dados ruins | Form Requests |
| Melhorar posteriormente | Sem paginacao/filtros em listagens | listAll sem LIMIT | desempenho | paginacao API |
| Melhorar posteriormente | Tabelas sem uso aparente | `reembolsos`, `anexos` | schema maior que app | validar necessidade |
| Pode ser mantido temporariamente | PDF TCPDF | funcionando no backend | migracao pode reaproveitar conceitos | encapsular em service |

## Arquivos possivelmente obsoletos

- `sql/backup-final.sql`: schema de e-commerce antigo.
- `res/admin/index.html`, `res/admin/login-v2.html`: templates AdminLTE estaticos.
- `views/admin/front_atual.html`: duplicata de `empresa.html`.
- `views/admin/empresa-update.html`: parece formulario de usuario com nome incorreto.
- Arquivos raiz `admin.php`, `admin-users.php`, `admin-passageiros.php`, `admin-orçamentos.php`, `admin-colaboradores.php`: possiveis entradas antigas; precisam validacao antes de remover.

## Desempenho

- Listagens carregam todos os registros.
- Dashboard executa subconsultas e agregacoes sem cache.
- Relatorios exportam datasets inteiros sem paginacao/chunk.
- Possiveis N+1 nao se aplicam diretamente por SQL manual, mas ha consultas agregadas grandes sem limites.
