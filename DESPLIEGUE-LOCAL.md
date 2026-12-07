# Google Keep Clone - despliegue local con Docker

## Entorno preparado
- Carpeta prevista: `~/laboratorio-backend/semana-05`
- URL: http://localhost:8085/notes
- PHP-FPM 8.2, Nginx 1.28 y MariaDB 11.4
- Redes: `frontend` y `backend` (interna)
- Volúmenes: `db_data`, `vendor_data` y `storage_data`

## Primer arranque
1. Copia esta carpeta en `~/laboratorio-backend/semana-05`.
2. Entra a esa carpeta y crea el archivo de entorno: `cp .env.example .env`.
3. Edita `.env` y cambia los valores de base de datos para que coincidan con `compose.yaml`:
   - `DB_HOST=db`
   - `DB_PORT=3306`
   - `DB_DATABASE=keep_clone`
   - `DB_USERNAME=keep_user`
   - `DB_PASSWORD=keep_local_password`
   - `APP_URL=http://localhost:8085`
4. Ejecuta:
   ```bash
   sudo docker compose build
   sudo docker compose up -d
   sudo docker compose ps
   ```
5. Genera la clave:
   ```bash
   sudo docker compose exec app php artisan key:generate
   ```
6. Importa el respaldo SQL:
   ```bash
   sudo docker compose exec -T db mariadb -u keep_user -pkeep_local_password keep_clone < database/import/google-keep-clone.sql
   ```
7. Ajusta permisos y aplica únicamente las migraciones pendientes:
   ```bash
   sudo docker compose exec -u root app chown -R www-data:www-data storage bootstrap/cache
   sudo docker compose exec app php artisan migrate --force
   ```
8. Abre http://localhost:8085/notes

## Comandos útiles
```bash
sudo docker compose ps
sudo docker compose logs -f app
sudo docker compose logs -f nginx
sudo docker compose logs -f db
sudo docker compose exec app php artisan route:list
sudo docker compose down
```

No ejecutes `docker compose down -v` salvo que quieras borrar también los volúmenes y, con ello, la base de datos local.

## Cambios de preparación
- Se excluyó el `.env` original para no distribuir credenciales locales.
- Se excluyó `vendor/`; Composer instala dependencias dentro de la imagen y el volumen `vendor_data`.
- Se quitó la migración duplicada `2014_...`? No: se retiró la segunda migración `2024_07_10_114248_create_notes_table.php`, que intentaba crear de nuevo la tabla `notes`.
- Se conservó el SQL entregado como `database/import/google-keep-clone.sql`.
- El SQL incluye las tablas Laravel y las notas, pero no incluye `categories`; la migración de categorías se ejecuta al final con `artisan migrate`.

## Importante
Este es un proyecto Laravel 9 antiguo (dependencias fijadas en `composer.lock`). Se usa PHP 8.2 para evitar saltar directamente a PHP 8.4 con este código legado.
