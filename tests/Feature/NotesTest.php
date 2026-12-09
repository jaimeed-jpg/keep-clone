<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Note;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotesTest extends TestCase
{
    use RefreshDatabase;

    public function test_notes_page_returns_successful_response()
    {
        $response = $this->get('/notes');

        $response->assertStatus(200);
    }

    public function test_notes_page_displays_existing_notes()
    {
        Note::create([
            'title' => 'Nota de prueba',
            'content' => 'Contenido generado durante una prueba automatizada',
            'category_id' => null,
        ]);

        $response = $this->get('/notes');

        $response->assertStatus(200);
        $response->assertSee('Nota de prueba');
        $response->assertSee('Contenido generado durante una prueba automatizada');
    }

    public function test_notes_can_be_filtered_by_category()
    {
        $work = Category::create([
            'name' => 'Trabajo',
        ]);

        $personal = Category::create([
            'name' => 'Personal',
        ]);

        Note::create([
            'title' => 'Nota laboral',
            'content' => 'Contenido de trabajo',
            'category_id' => $work->id,
        ]);

        Note::create([
            'title' => 'Nota personal',
            'content' => 'Contenido personal',
            'category_id' => $personal->id,
        ]);

        $response = $this->get('/notes?category=' . $work->id);

        $response->assertStatus(200);
        $response->assertSee('Nota laboral');
        $response->assertDontSee('Nota personal');
    }

    public function test_notes_can_be_searched_by_title()
    {
        Note::create([
            'title' => 'Aprender Laravel',
            'content' => 'Estudiar Eloquent y relaciones',
        ]);

        Note::create([
            'title' => 'Recetas de cocina',
            'content' => 'Preparar una nueva receta',
        ]);

        $response = $this->get('/notes?search=Laravel');

        $response->assertStatus(200);
        $response->assertSee('Aprender Laravel');
        $response->assertDontSee('Recetas de cocina');
    }

    public function test_notes_can_be_searched_by_content()
    {
        Note::create([
            'title' => 'Nota uno',
            'content' => 'Aprender relaciones de Eloquent',
        ]);

        Note::create([
            'title' => 'Nota dos',
            'content' => 'Preparar una receta de cocina',
        ]);

        $response = $this->get('/notes?search=Eloquent');

        $response->assertStatus(200);
        $response->assertSee('Nota uno');
        $response->assertDontSee('Nota dos');
    }

    public function test_notes_can_be_searched_with_category_filter()
    {
        $work = Category::create([
            'name' => 'Trabajo',
        ]);

        $personal = Category::create([
            'name' => 'Personal',
        ]);

        Note::create([
            'title' => 'Proyecto Laravel',
            'content' => 'Desarrollo de una aplicación',
            'category_id' => $work->id,
        ]);

        Note::create([
            'title' => 'Proyecto Laravel personal',
            'content' => 'Proyecto para aprender',
            'category_id' => $personal->id,
        ]);

        Note::create([
            'title' => 'Proyecto PHP',
            'content' => 'Desarrollo con PHP',
            'category_id' => $work->id,
        ]);

        $response = $this->get(
            '/notes?category=' . $work->id . '&search=Laravel'
        );

        $response->assertStatus(200);
        $response->assertSee('Proyecto Laravel');
        $response->assertDontSee('Proyecto Laravel personal');
        $response->assertDontSee('Proyecto PHP');
    }

    public function test_notes_can_be_created()
    {
        $response = $this->post('/notes', [
            'title' => 'Nota creada mediante test',
            'content' => 'Contenido de prueba automatizada',
            'category_id' => null,
        ]);

        $response->assertRedirect(route('notes.index'));

        $this->assertDatabaseHas('notes', [
            'title' => 'Nota creada mediante test',
            'content' => 'Contenido de prueba automatizada',
        ]);
    }

    public function test_note_content_is_required()
    {
        $response = $this->post('/notes', [
            'title' => 'Nota sin contenido',
            'content' => '',
            'category_id' => null,
        ]);

        $response->assertSessionHasErrors('content');

        $this->assertDatabaseMissing('notes', [
            'title' => 'Nota sin contenido',
        ]);
    }

    public function test_notes_can_be_updated()
    {
        $note = Note::create([
            'title' => 'Título original',
            'content' => 'Contenido original',
            'category_id' => null,
        ]);

        $response = $this->put('/notes/' . $note->id, [
            'title' => 'Título actualizado',
            'content' => 'Contenido actualizado',
            'category_id' => null,
        ]);

        $response->assertRedirect(route('notes.index'));

        $this->assertDatabaseHas('notes', [
            'id' => $note->id,
            'title' => 'Título actualizado',
            'content' => 'Contenido actualizado',
        ]);
    }

    public function test_notes_can_be_deleted()
    {
        $note = Note::create([
            'title' => 'Nota para eliminar',
            'content' => 'Esta nota será eliminada durante el test',
            'category_id' => null,
        ]);

        $response = $this->delete('/notes/' . $note->id);

        $response->assertRedirect(route('notes.index'));

        $this->assertDatabaseMissing('notes', [
            'id' => $note->id,
        ]);
    }
}
