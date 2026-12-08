<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('courses')) {

            Schema::create('courses', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->text('description')->nullable();
                $table->integer('duration');
                $table->decimal('fee', 10, 2);
                $table->enum('difficulty', ['Easy', 'Medium', 'Hard']);
                $table->boolean('is_active')->default(true);

                $table->foreignId('user_id')
                    ->nullable()
                    ->constrained('users')
                    ->cascadeOnDelete();

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Keep the existing courses table and its data safe.
    }
};
