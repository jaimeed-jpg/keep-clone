# Google Keep Clone - Local Deployment with Docker

## Prepared Environment

- Project folder: `~/laboratorio-backend/keep-clone`
- URL: <http://localhost:8085/notes>
- PHP-FPM 8.2, Nginx 1.28, and MariaDB 11.4
- Networks: `frontend` and `backend` (internal)
- Volumes: `db_data`, `vendor_data`, and `storage_data`, backed by the legacy external `semana-05_*` volumes

## First Start

1. Work from the project folder:

   ```bash
   cd ~/laboratorio-backend/keep-clone
   ```

2. Create the environment file:

   ```bash
   cp .env.example .env
   ```

3. Edit `.env` and set the database values to match `compose.yaml`:

   - `DB_HOST=db`
   - `DB_PORT=3306`
   - `DB_DATABASE=keep_clone`
   - `DB_USERNAME=keep_user`
   - `DB_PASSWORD=keep_local_password`
   - `APP_URL=http://localhost:8085`

4. Build and start the containers:

   ```bash
   sudo docker compose build
   sudo docker compose up -d
   sudo docker compose ps
   ```

5. Generate the application key:

   ```bash
   sudo docker compose exec app php artisan key:generate
   ```

6. Import the SQL dump:

   ```bash
   sudo docker compose exec -T db mariadb -u keep_user -pkeep_local_password keep_clone \
     < database/import/google-keep-clone.sql
   ```

7. Fix permissions and apply only the pending migrations:

   ```bash
   sudo docker compose exec -u root app chown -R www-data:www-data storage bootstrap/cache
   sudo docker compose exec app php artisan migrate --force
   ```

8. Open the application:

   ```text
   http://localhost:8085/notes
   ```

## Useful Commands

```bash
sudo docker compose ps
sudo docker compose logs -f app
sudo docker compose logs -f nginx
sudo docker compose logs -f db
sudo docker compose exec app php artisan route:list
sudo docker compose down
```

Do not run `docker compose down -v` unless you also want to delete the volumes and, with them, the local database.

## Preparation Changes

- The original `.env` was excluded to avoid distributing local credentials.
- `vendor/` was excluded; Composer installs dependencies inside the image and the `vendor_data` volume.
- The duplicate migration `2024_07_10_114248_create_notes_table.php` was removed because it tried to create the `notes` table again.
- The provided SQL dump was kept at `database/import/google-keep-clone.sql`.
- The SQL dump includes the Laravel tables and the notes, but not the `categories` table; the categories migration is run at the end with `artisan migrate`.

## Important

This is an older Laravel 9 project with dependencies pinned in `composer.lock`. PHP 8.2 is used to avoid jumping directly to PHP 8.4 with this legacy code.
