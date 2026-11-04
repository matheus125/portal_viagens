# 16 - Deploy e Infraestrutura

## Atual confirmado

- `.htaccess` para Apache com rewrite para `index.php`.
- Nao foram encontrados Docker Compose, Nginx, CI/CD, scheduler, workers ou testes.
- README menciona Docker, mas arquivo correspondente nao foi encontrado.

## Proposta de ambientes

- Desenvolvimento: Docker Compose com PHP-FPM, Nginx, MySQL, Redis, Mailpit.
- Homologacao: ambiente isolado com copia mascarada do banco.
- Producao: API Laravel e frontend Quasar buildado, com HTTPS, backups e monitoramento.

## Componentes

- API Laravel: PHP-FPM + Nginx/Apache.
- Frontend Quasar: build estatico servido por Nginx/CDN.
- MySQL: banco principal com backups automaticos.
- Redis: cache, fila e rate limiting.
- Queue Worker: Supervisor/systemd.
- Scheduler: cron `php artisan schedule:run`.
- Logs: Laravel logs centralizados.

## Deploy API

1. Build/instalacao Composer sem dev.
2. Configurar `.env` e chaves.
3. Rodar migrations nao destrutivas.
4. Rodar cache config/routes/views.
5. Reiniciar PHP-FPM/workers.
6. Healthcheck `/api/v1/health`.

## Deploy frontend

1. `quasar build`.
2. Publicar `dist/spa`.
3. Configurar fallback para `index.html`.
4. Configurar `VITE_API_BASE_URL`.
5. Validar CORS/Sanctum.

## CORS e dominios

- Preferir subdominios: `api.dominio.com` e `app.dominio.com`.
- Configurar `SANCTUM_STATEFUL_DOMAINS`.
- Cookies secure/same-site.
- HTTPS obrigatorio.

## Backups e rollback

- Backup diario MySQL e retenção definida.
- Backup de storage/anexos.
- Rollback de release por artefato/versionamento.
- Plano de reversao de migrations.

## Monitoramento

- Logs de erro 5xx.
- Alertas de fila parada.
- Alertas de backup falho.
- Metricas de tempo de resposta.
- Auditoria de acoes sensiveis.
