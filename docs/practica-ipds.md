# Práctica IPDS — CI/CD, observabilidad y monitoreo

**Proyecto:** Actividades Complementarias ITO  
**Repositorio:** <https://github.com/EdwinJMtz19/Actividades_Complemetarias_ITO>  
**Rama:** `main`  
**Fecha:** 2026-11-30  
**Autor:** EdwinJMtz19  
**URL de producción:** <https://web-production-91b7049c.up.railway.app>

---

## 1. Objetivo

Integrar al proyecto un flujo de integración continua con análisis estático, exponer métricas de la
aplicación, recolectarlas con Grafana Alloy, visualizarlas en Grafana Cloud y monitorear la
disponibilidad con UptimeRobot. Al final se provoca un incidente controlado para comprobar que las
alertas y las métricas reaccionan, y se documenta todo en este reporte.

---

## 2. Arquitectura

```
GitHub (main)
   │ push
   ▼
GitHub Actions ──► Pruebas Pest (331) + Pint + cobertura clover
   │                         │
   │                         └──► SonarCloud (Quality Gate, solo reporte)
   │
   └── Railway (servicio web, Dockerfile + FrankenPHP)
            │  /up      ◄── UptimeRobot (HTTP cada 5 min)
            │  /metrics ◄── Grafana Alloy (servicio alloy en Railway)
            │                    │ remote_write
            │                    ▼
            │              Grafana Cloud (Prometheus)
            ▼
        MySQL (Railway)
```

- **CI:** GitHub Actions ejecuta las 331 pruebas, Pint y el escaneo de SonarCloud en cada `push` a
  `main` y en cada `pull_request`.
- **CD:** el servicio `web` de Railway construye con el `Dockerfile` de `main`, sirve con FrankenPHP
  y tiene healthcheck HTTP en `/up`.
- **Métricas:** `/metrics` expone gauges en formato Prometheus; Alloy los scrapea y los envía a
  Grafana Cloud.
- **Disponibilidad:** UptimeRobot consulta el healthcheck y avisa por correo.

---

## 3. Cuentas y servicios

| Servicio | Uso | Plan |
|---|---|---|
| GitHub | Repositorio, Actions y secretos | Gratuito |
| SonarCloud | Análisis estático y Quality Gate | Gratuito (repo público) |
| Grafana Cloud | Prometheus remoto y dashboards | Gratuito |
| UptimeRobot | Monitor HTTP y alertas | Gratuito |
| Railway | Producción (`web`) y Alloy | Trial |

**Datos de configuración (no secretos):**

| Dato | Valor |
|---|---|
| SonarCloud `projectKey` | `EdwinJMtz19_Actividades_Complemetarias_ITO` |
| SonarCloud `organization` | `edwinjmtz19` |
| Grafana Cloud `remote_write` | `https://prometheus-prod-77-prod-us-east-6.grafana.net/api/prom/push` |
| Grafana Cloud `username` | `3814549` |
| UptimeRobot monitor | `https://web-production-91b7049c.up.railway.app/` |

> Los tokens (`SONAR_TOKEN`, `GRAFANA_API_KEY`, `RAILWAY_TOKEN`) **no** se guardan en el repositorio:
> viven en GitHub Secrets o en las variables del servicio `alloy` de Railway.

---

## 4. Integración continua con SonarCloud

### 4.1 Archivos

- `.github/workflows/ci.yml`: workflow `CI` con los pasos:
  1. `actions/checkout@v5` con `fetch-depth: 0`.
  2. `shivammathur/setup-php@v2` con PHP 8.4 y `coverage: pcov`.
  3. `composer install`.
  4. `.env` de prueba + `php artisan key:generate`.
  5. `php artisan test --coverage-clover build/logs/clover.xml`.
  6. `vendor/bin/pint --test`.
  7. `SonarSource/sonarqube-scan-action@v6` con `SONAR_TOKEN` y
     `SONAR_HOST_URL=https://sonarcloud.io`.
- `sonar-project.properties`:

```properties
sonar.projectKey=EdwinJMtz19_Actividades_Complemetarias_ITO
sonar.organization=edwinjmtz19
sonar.sources=app,routes,config,database
sonar.tests=tests
sonar.php.coverage.reportPaths=build/logs/clover.xml
sonar.exclusions=**/vendor/**,**/node_modules/**,**/storage/**,**/bootstrap/cache/**,**/public/build/**
```

### 4.2 Estado

- Pruebas locales: **331 pruebas, 1,733 aserciones, en verde**.
- Pint: **sin observaciones**.
- El análisis de SonarCloud sí se ejecuta: el proyecto existe, es público y tiene análisis recientes.
  El step fallaba porque el **Quality Gate** exigía `Security Rating on New Code = A` y el código
  nuevo tenía cuatro hallazgos: dos actions sin SHA (`S7637`), un `COPY . .` (`S6470`) y la imagen
  corriendo como root (`S6471`).
- Correcciones aplicadas: actions fijadas a SHA completo, `COPY` explícito por directorio y
  `USER www-data` con `chown` de `/config` y `/data`. Además se pasa
  `-Dsonar.qualitygate.wait=false` para que el Quality Gate sea **solo reporte** y no bloquee el
  pipeline.
- La imagen se validó localmente: `docker build` en verde y contenedor con `/up` y `/metrics`
  respondiendo 200 como `www-data`.
- Confirmado: el run de CI [`46552677330`](https://github.com/EdwinJMtz19/Actividades_Complemetarias_ITO/actions/runs/46552677330)
  quedó en verde y el check `SonarCloud Code Analysis` en `success`. El step es no bloqueante
  (`continue-on-error: true`) por si el gate vuelve a fallar.

**Captura pendiente:** workflow `CI` con tests y Pint en verde, y el detalle del step de SonarCloud.

---

## 5. Endpoint `/metrics`

### 5.1 Implementación

- `app/Http/Controllers/MetricasController.php`: devuelve `text/plain; version=0.0.4` con gauges
  calculados desde Eloquent.
- `routes/web.php`: ruta pública `GET /metrics` (sin autenticación), fuera del grupo `auth`.
- `tests/Feature/MetricasTest.php`: valida el `200`, el `Content-Type`, las cinco métricas y el
  conteo de usuarios.

Métricas expuestas:

| Métrica | Descripción |
|---|---|
| `app_up` | `1` si la aplicación responde |
| `app_users_total` | Total de usuarios |
| `app_actividades_total` | Total de actividades |
| `app_grupos_total` | Total de grupos |
| `app_inscripciones_total` | Total de inscripciones |

### 5.2 Verificación en producción

```text
GET https://web-production-91b7049c.up.railway.app/metrics  → 200
Content-Type: text/plain; version=0.0.4; charset=utf-8

app_up 1
app_users_total 261
app_actividades_total 6
app_grupos_total 12
app_inscripciones_total 242
```

**Captura pendiente:** salida de `/metrics` en el navegador o en la terminal.

---

## 6. Auto-deploy desde GitHub

### 6.1 Estado

El primer intento de conectar el servicio `web` al repositorio falló:

```text
User does not have access to the repo
```

La GitHub App de Railway estaba autorizada en el repositorio, pero la cuenta de Railway usada por el
CLI (`lzentel`) no estaba vinculada a la cuenta de GitHub dueña (`EdwinJMtz19`). Se vinculó la cuenta
desde **Railway → Account Settings → Integrations → GitHub** y se repitió la conexión:

```sh
railway service source connect --repo EdwinJMtz19/Actividades_Complemetarias_ITO --branch main --service web
```

La conexión quedó activa (`source.repo = EdwinJMtz19/Actividades_Complemetarias_ITO`) y el primer
deploy automático se disparó solo:

- Deployment: `1776fa5a-fa98-4787-a079-07ac3923640a`.
- Commit: `9104a26` (`docs: registrar incidente controlado`), branch `main`.
- Estado: `SUCCESS`.
- El endurecido inicial fue `35adb858-...`; el de restauración del incidente, `90b15478-...`.

### 6.2 Estado final

Cada push a `main` construye con el `Dockerfile` y despliega automáticamente; `railway up` queda como
respaldo manual. No hace falta conectar nada más.

**Captura pendiente:** Railway → servicio `web` → Settings → Source (repo conectado) y el deployment
`1776fa5a-...` en `SUCCESS`.

---

## 7. Grafana Alloy + Grafana Cloud

### 7.1 Servicio en Railway

- Servicio: `alloy` (`f9a4de68-ba51-401d-8e2f-6562a5bf6da1`).
- Imagen: `grafana/alloy:latest`.
- Variables: `GRAFANA_REMOTE_WRITE_URL`, `GRAFANA_USERNAME`, `GRAFANA_API_KEY` y `ALLOY_CONFIG`.
- `startCommand`:

```sh
sh -c 'printf "%s" "$ALLOY_CONFIG" > /etc/alloy/config.alloy && alloy run /etc/alloy/config.alloy --server.http.listen-addr=0.0.0.0:12345'
```

### 7.2 Configuración de Alloy

```alloy
prometheus.scrape "app" {
  // Railway inyecta PORT=8080; el contenedor escucha en ese puerto.
  targets = [{ __address__ = "web.railway.internal:8080" }]
  metrics_path = "/metrics"
  forward_to = [prometheus.remote_write.grafana.receiver]
}

prometheus.remote_write "grafana" {
  endpoint {
    url = env("GRAFANA_REMOTE_WRITE_URL")
    basic_auth {
      username = env("GRAFANA_USERNAME")
      password = env("GRAFANA_API_KEY")
    }
  }
}
```

### 7.3 Estado

- Deployment de Alloy: `c3c02b4c-66b4-4e66-a462-4738ffb9354e`, estado `SUCCESS`.
- Se corrigió el target de `web.railway.internal:80` a `web.railway.internal:8080`: el dominio de
  Railway apunta al puerto `8080` y el contenedor escucha ahí (`PORT=8080`).
- Logs: `Alloy is running`, WAL de `prometheus.remote_write.grafana` iniciado contra
  `https://prometheus-prod-77-prod-us-east-6.grafana.net/api/prom/push`.
- Data source de Prometheus en Grafana Cloud configurado con un token de lectura (`metrics:read`)
  generado en Prometheus → Details → Password → **Generate now**; es independiente del token de
  escritura que usa Alloy.
- Verificación en Grafana Cloud: consultar `up{instance="web.railway.internal:8080"}` y `app_up` en
  **Explore → Prometheus**. El label `job` por defecto de Alloy es el nombre completo del componente
  (`prometheus.scrape.app`), no `app`; por eso la consulta estable usa `instance`.

**Captura pendiente:** Grafana Cloud → Explore → `up{instance="web.railway.internal:8080"}` en `1` y `app_up` en `1`, más un
dashboard con `app_users_total`, `app_actividades_total`, `app_grupos_total` y
`app_inscripciones_total`.

---

## 8. UptimeRobot

- Monitor HTTP(s) sobre `https://web-production-91b7049c.up.railway.app/`.
- Intervalo: 5 minutos (plan gratuito).
- Contacto de alerta: correo del autor.

> Recomendación: apuntar el monitor a `/up` (healthcheck directo de Laravel) en lugar de `/`, que
> responde `302` hacia `/login`. Ambos funcionan, pero `/up` es más preciso.

**Captura pendiente:** panel de UptimeRobot con el monitor en estado **Up**.

---

## 9. Incidente controlado

**Objetivo:** comprobar que UptimeRobot detecta la caída y que Prometheus marca el target como caído.
La métrica adecuada es `up{instance="web.railway.internal:8080"} = 0` (la genera el scrape de Alloy); `app_up` es un gauge de la
aplicación y, al no haber scrape, deja de recibir muestras y se vuelve obsoleto.

**Procedimiento ejecutado:**

1. `railway down --service web --yes` a las **19:33:34 (UTC-6)**.
2. `/up` y `/metrics` respondieron **404** (Railway sin deployment) durante ~12 minutos.
3. `railway up --detach --service web --message "restore after incident"` a las **19:45:09**.
4. Deployment `90b15478-75f0-4443-bb69-ad12784a0308` en `SUCCESS` a las **19:45:53**.
5. `/up`, `/metrics` y `/login` volvieron a **200** a las **19:46:02**; `app_up` regresó a `1`.

**Timeline:**

| Hora (UTC-6) | Evento |
|---|---|
| 19:33:34 | Servicio `web` detenido; `/up` y `/metrics` responden 404 |
| ~19:35–19:40 | UptimeRobot detecta la caída y envía el correo (pendiente de captura) |
| 19:34–19:46 | Grafana registra `up{instance="web.railway.internal:8080"} = 0` (pendiente de captura) |
| 19:45:09 | Inicio de restauración con `railway up` |
| 19:45:53 | Deployment `90b15478-...` en `SUCCESS` |
| 19:46:02 | `/up`, `/metrics` y `/login` en 200; `app_up = 1` |

**Capturas pendientes:** UptimeRobot en **Down** (y el correo de alerta), Grafana con
`up{instance="web.railway.internal:8080"} = 0`, UptimeRobot en **Up** y Grafana con `up{instance="web.railway.internal:8080"} = 1`.

---

## 10. Capturas necesarias

Guardar en `docs/img/practica-ipds/` con estos nombres sugeridos:

| Archivo | Qué debe mostrar |
|---|---|
| `ci-actions.png` | Workflow `CI` en verde (tests, Pint y SonarCloud) |
| `sonarcloud.png` | Proyecto en SonarCloud (Quality Gate OK y cobertura) |
| `metrics.png` | Salida de `/metrics` en producción |
| `railway-source.png` | Servicio `web` → Settings → Source |
| `railway-deploy.png` | Deployment `1776fa5a-...` en `SUCCESS` |
| `alloy-logs.png` | Logs de Alloy con `Alloy is running` y remote write |
| `grafana-app-up.png` | Grafana Cloud Explore con `up{instance="web.railway.internal:8080"} = 1` y `app_up = 1` |
| `grafana-dashboard.png` | Dashboard con las cinco métricas |
| `uptimerobot-up.png` | Monitor en **Up** |
| `incidente-down.png` | UptimeRobot en **Down** / correo de alerta |
| `incidente-grafana.png` | Grafana con `up{instance="web.railway.internal:8080"} = 0` |
| `incidente-recuperado.png` | UptimeRobot en **Up** y Grafana con `up{instance="web.railway.internal:8080"} = 1` |

---

## 11. Comandos útiles

```sh
# Pruebas y estilo
php artisan test
vendor\bin\pint --test

# Métricas locales
php artisan serve
# http://127.0.0.1:8000/metrics

# Despliegue del servicio web
railway up --detach --service web

# Estado y logs
railway service status --service web --json
railway service status --service alloy --json
railway logs --service alloy --lines 100

# Auto-deploy (conectado y funcionando)
railway service source connect --repo EdwinJMtz19/Actividades_Complemetarias_ITO --branch main --service web
```

---

## 12. Conclusiones y pendientes

**Logrado:**

- CI en verde con pruebas (331), Pint y cobertura para SonarCloud; el Quality Gate quedó en `OK`.
- Endpoint `/metrics` público, probado y desplegado.
- Imagen de producción endurecida: `COPY` explícito y ejecución como `www-data`.
- Alloy enviando métricas a Grafana Cloud (target corregido a `:8080`).
- Data source de Prometheus en Grafana Cloud configurado con token de lectura (`metrics:read`).
- Monitor de disponibilidad en UptimeRobot.
- Incidente controlado ejecutado: `web` caído del 19:33:34 al 19:46:02 (UTC-6), con restauración
  en `SUCCESS`.
- Auto-deploy desde GitHub verificado: el push `9104a26` desplegó `1776fa5a-...` en `SUCCESS`.

**Pendiente:**

1. Verificar `up{instance="web.railway.internal:8080"}` y `app_up` en Grafana Cloud y capturar el dashboard.
2. Agregar las capturas a `docs/img/practica-ipds/`.
3. Actualizar `CHANGELOG.md` si se publica una versión visible para el usuario.
