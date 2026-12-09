<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Note;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CategoriesTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_page_returns_successful_response()
    {
        $response = $this->get('/categories');

        $response->assertStatus(200);
    }

    public function test_categories_page_displays_existing_categories()
    {
        Category::create([
            'name' => 'Trabajo',
        ]);

        Category::create([
            'name' => 'Personal',
        ]);

        $response = $this->get('/categories');

        $response->assertStatus(200);
        $response->assertSee('Trabajo');
        $response->assertSee('Personal');
    }

    public function test_categories_can_be_created()
    {
        $response = $this->post('/categories', [
            'name' => 'Desarrollo web',
        ]);

        $response->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', [
            'name' => 'Desarrollo web',
        ]);
    }

    public function test_category_name_is_required()
    {
        $response = $this->post('/categories', [
            'name' => '',
        ]);

        $response->assertSessionHasErrors('name');

        $this->assertDatabaseMissing('categories', [
            'name' => '',
        ]);
    }

    public function test_categories_can_be_updated()
    {
        $category = Category::create([
            'name' => 'Nombre original',
        ]);

        $response = $this->put('/categories/' . $category->id, [
            'name' => 'Nombre actualizado',
        ]);

        $response->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Nombre actualizado',
        ]);
    }

    public function test_categories_can_be_deleted()
    {
        $category = Category::create([
            'name' => 'Categoría para eliminar',
        ]);

        $response = $this->delete('/categories/' . $category->id);

        $response->assertRedirect(route('categories.index'));

        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }

    public function test_deleting_category_preserves_associated_notes()
    {
        $category = Category::create([
            'name' => 'Categoría temporal',
        ]);

        $note = Note::create([
            'title' => 'Nota que debe conservarse',
            'content' => 'Esta nota no debe desaparecer',
            'category_id' => $category->id,
        ]);

        $this->delete('/categories/' . $category->id);

        $this->assertDatabaseHas('notes', [
            'id' => $note->id,
            'title' => 'Nota que debe conservarse',
            'category_id' => null,
        ]);

        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }

    public function test_notes_foreign_key_definition()
    {
        $result = DB::select("PRAGMA foreign_key_list('notes')");

        $this->assertCount(1, $result);
        $this->assertEquals('categories', $result[0]->table);
        $this->assertEquals('category_id', $result[0]->from);
        $this->assertEquals('id', $result[0]->to);
        $this->assertEquals('SET NULL', $result[0]->on_delete);
    }

    public function test_migration_can_remove_category_id_on_sqlite()
    {
        $originalConnection = DB::getDefaultConnection();

        config([
            'database.connections.rollback_test' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
                'foreign_key_constraints' => true,
            ],
        ]);

        DB::purge('rollback_test');
        DB::setDefaultConnection('rollback_test');

        try {
            DB::statement('
                CREATE TABLE categories (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    name VARCHAR NOT NULL
                )
            ');

            DB::statement('
                CREATE TABLE notes (
                    id INTEGER NOT NULL PRIMARY KEY AUTOINCREMENT,
                    title VARCHAR NULL,
                    content TEXT NOT NULL,
                    created_at DATETIME NULL,
                    updated_at DATETIME NULL,
                    category_id INTEGER NULL
                        REFERENCES categories(id)
                        ON DELETE SET NULL
                )
            ');

            DB::table('categories')->insert([
                'id' => 1,
                'name' => 'Trabajo',
            ]);

            DB::table('notes')->insert([
                'id' => 1,
                'title' => 'Nota de prueba',
                'content' => 'Contenido que debe conservarse',
                'category_id' => 1,
            ]);

            $migration = require database_path(
                'migrations/2026_12_04_135505_add_category_id_to_notes_table.php'
            );

            $migration->down();

            $columns = DB::select("PRAGMA table_info('notes')");

            $columnNames = array_map(
                fn ($column) => $column->name,
                $columns
            );

            $this->assertNotContains('category_id', $columnNames);

            $this->assertDatabaseHas('notes', [
                'id' => 1,
                'title' => 'Nota de prueba',
                'content' => 'Contenido que debe conservarse',
            ]);
        } finally {
            DB::setDefaultConnection($originalConnection);
            DB::purge('rollback_test');
        }
    }
}
