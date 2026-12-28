# App Go — Full Source (Flutter App + Laravel Backend/Panel)

Repo ini berisi source lengkap App Go:
- `app/` — aplikasi Flutter (client mobile)
- `server/` — backend Laravel + panel admin (`/admin`)

## Yang tidak disertakan (sengaja demi keamanan)
- `.env` asli, password database, kunci API, keystore
- `google-services.json` / service account Firebase milik pemilik lama
- Domain dan data pribadi lama

## Install backend + panel di VPS
Ikuti `server/docs/INSTALL.md`. Ringkasnya:
1. Siapkan VPS, domain (A record ke IP VPS), port 80/443, Docker + Docker Compose.
2. Di folder `server/`: copy `.env.example` -> `.env`, `docker-compose.example.yml` -> `docker-compose.yml`, `docker/Caddyfile.app.example` -> `Caddyfile`.
3. Isi `.env`: `APP_KEY`, `APP_URL`, `APP_DOMAIN`, `ACME_EMAIL`, `DB_DATABASE`, `DB_PASSWORD`, `ADMIN_EMAIL`, `ADMIN_INITIAL_PASSWORD`, `APP_PANEL_LANG`.
4. `docker compose up -d --build`
5. `docker compose exec appgo-app php artisan migrate --force`
6. `docker compose exec appgo-app php artisan db:seed --force`
7. Buka `https://domain-anda.com/admin` dan login dengan akun admin.

## Hubungkan app Flutter ke backend
```bash
cd app
flutter pub get
flutter build apk --release --dart-define=API_BASE_URL=https://domain-anda.com
```
