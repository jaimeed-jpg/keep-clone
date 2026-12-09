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
            Schema::table('notes', function (Blueprint $table) {
                $table->dropColumn('category_id');
            });

            return;
        }

        Schema::table('notes', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });
    }
};
