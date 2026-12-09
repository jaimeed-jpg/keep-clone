<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            DB::statement(
                'ALTER TABLE notes
                 ADD COLUMN category_id INTEGER NULL
                 REFERENCES categories(id)
                 ON DELETE SET NULL'
            );

            return;
        }

        Schema::table('notes', function (Blueprint $table) {
            $table->foreignId('category_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();
        });
    }

    public function down()
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            $this->dropCategoryIdFromSqlite();

            return;
        }

        Schema::table('notes', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });
    }

    private function dropCategoryIdFromSqlite(): void
    {
        DB::transaction(function () {
            DB::statement('DROP TABLE IF EXISTS notes_without_category');

            DB::statement('
                CREATE TABLE notes_without_category (
                    id INTEGER NOT NULL PRIMARY KEY AUTOINCREMENT,
                    title VARCHAR NULL,
                    content TEXT NOT NULL,
                    created_at DATETIME NULL,
                    updated_at DATETIME NULL
                )
            ');

            DB::statement('
                INSERT INTO notes_without_category
                    (id, title, content, created_at, updated_at)
                SELECT id, title, content, created_at, updated_at
                FROM notes
            ');

            DB::statement('DROP TABLE notes');

            DB::statement('
                ALTER TABLE notes_without_category
                RENAME TO notes
            ');
        });
    }
};
