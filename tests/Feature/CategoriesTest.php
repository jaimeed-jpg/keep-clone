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
}
