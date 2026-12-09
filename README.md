# Keep Clone

A simple **Google Keep clone** built with Laravel. It is a server-rendered web application for creating, viewing, editing, and deleting notes. Each note can optionally belong to a category.

This is a learning/laboratory project focused on Laravel CRUD fundamentals, request validation, Eloquent relationships, Blade views, and a Docker-based local environment.

## Tech Stack

| Layer | Technology |
| --- | --- |
| Backend | Laravel 9 / PHP 8.2 |
| Database | MariaDB 11.4 |
| Web server | Nginx 1.28 + PHP-FPM |
| Frontend | Blade templates, Bootstrap 4.5, Font Awesome |
| Containerization | Docker Compose |
| API authentication | Laravel Sanctum (installed, not used yet) |

## What Is Implemented

### Notes

- Full CRUD for notes:
  - List all notes
  - Create a note
  - View a note
  - Edit a note
  - Delete a note
- Optional title and required content.
- Optional category assignment.
- Server-side validation through `NoteRequest`.
- Success flash messages after create, update, and delete operations.
- Search notes by title or content.
- Filter notes by category.
- Paginated note listing with query-string preservation.
- Category badge displayed for each note in the list.

### Categories

- Full CRUD for categories:
  - List all categories
  - Create a category
  - View a category
  - Edit a category
  - Delete a category
- Required category name validation through `CategoryRequest`.
- Notes keep existing when their category is deleted; their `category_id` is set to `NULL`.

### Data Model

- `Note belongsTo Category`
- `Category hasMany Notes`
- Foreign key on `notes.category_id` with `nullOnDelete()`.

### User Interface

- Shared Blade layout with a navigation bar.
- Navigation between **Notes** and **Categories**.
- Bootstrap cards and buttons for the list views.
- Validation error messages and success notifications.
- All interface text is in English.

### Development Environment

- Docker Compose setup with three services:
  - `app`: PHP 8.2-FPM
  - `nginx`: serves the application on `http://localhost:8085`
  - `db`: MariaDB, isolated on an internal backend network
- Persistent volumes for the database, Composer dependencies, and storage.
- SQL dump with sample notes available at `database/import/google-keep-clone.sql`.

### Tests

- Feature tests for notes and categories.
- Tests run against an in-memory SQLite database.
- Coverage includes CRUD operations, validation, search, category filtering, and foreign-key behavior.

## Project Structure

Key files and directories:

```text
app/Http/Controllers/NoteController.php       Note CRUD logic
app/Http/Controllers/CategoryController.php   Category CRUD logic
app/Http/Requests/NoteRequest.php             Note validation rules
app/Http/Requests/CategoryRequest.php         Category validation rules
app/Models/Note.php                           Note model and category relationship
app/Models/Category.php                       Category model and notes relationship
resources/views/notes/                        Note Blade views
resources/views/categories/                   Category Blade views
resources/views/layout.blade.php              Shared layout and navigation
routes/web.php                                Web routes
database/migrations/                          Database schema
database/import/google-keep-clone.sql         Sample data import
tests/Feature/NotesTest.php                   Note feature tests
tests/Feature/CategoriesTest.php              Category feature tests
phpunit.xml                                   Test configuration
compose.yaml                                  Docker Compose services
LOCAL-DEPLOYMENT.md                           Local deployment guide
```

## Running the Project Locally

Requirements: Docker and Docker Compose.

1. Create the environment file:

   ```bash
   cp .env.example .env
   ```

2. Configure the database connection in `.env`:

   ```dotenv
   APP_URL=http://localhost:8085
   DB_HOST=db
   DB_PORT=3306
   DB_DATABASE=keep_clone
   DB_USERNAME=keep_user
   DB_PASSWORD=keep_local_password
   ```

3. Create the external volumes expected by `compose.yaml`:

   ```bash
   docker volume create semana-05_db_data
   docker volume create semana-05_vendor_data
   docker volume create semana-05_storage_data
   ```

4. Build and start the containers:

   ```bash
   docker compose build
   docker compose up -d
   docker compose ps
   ```

5. Generate the application key:

   ```bash
   docker compose exec app php artisan key:generate
   ```

6. Import the sample database:

   ```bash
   docker compose exec -T db mariadb -u keep_user -pkeep_local_password keep_clone \
     < database/import/google-keep-clone.sql
   ```

7. Apply pending migrations and fix storage permissions:

   ```bash
   docker compose exec -u root app chown -R www-data:www-data storage bootstrap/cache
   docker compose exec app php artisan migrate --force
   ```

8. Open the application:

   ```text
   http://localhost:8085/notes
   ```

For more details, see [LOCAL-DEPLOYMENT.md](LOCAL-DEPLOYMENT.md).

## Not Yet Implemented / Roadmap

The following features and improvements are still pending:

### Features

- Show the assigned category in the note detail view.
- Add pagination to categories.
- Seed initial categories, since the imported SQL dump only contains notes.
- Prevent duplicate category names with a unique validation rule.
- Add category note counts.

### Authentication and Authorization

- Protect note and category routes behind authentication.
- Associate notes with users so each user only sees their own notes.
- Add user registration, login, and password reset screens.
- Enable the existing Sanctum setup for a real API.

### API

- Expose notes and categories through REST API endpoints.
- Add API resources, pagination, filtering, and authentication.
- Add API tests.

### Quality and Maintenance

- Add unit tests for model relationships and validation rules.
- Add authorization policies.
- Improve the UI and mobile responsiveness.
- Document the external Docker volume names in the repository documentation.
- Remove editor swap files such as `..env.swp` and `resources/views/.layout.blade.php.swp`.
- Consider replacing external Docker volumes with project-scoped volumes for easier first-time setup.

## Known Limitations

- Note and category routes are currently public; there is no authentication.
- The application uses a legacy Laravel 9 dependency set pinned in `composer.lock`.
- The SQL import does not include the `categories` table.
- Test coverage consists of feature tests; there are no unit tests yet.
- The project is not production-ready.

## License

This project is licensed under the MIT License. See the [LICENSE](LICENSE) file for details.
