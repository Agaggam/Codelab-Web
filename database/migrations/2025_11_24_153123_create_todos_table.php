<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('todos', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();

            // Kolom status sesuai validasi di Controller (pending, in_progress, done)
            $table->enum('status', ['pending', 'in_progress', 'done'])->default('pending');

            // Kolom priority diubah jadi integer agar sesuai dengan $casts di Model
            // (1: Low, 2: Medium, 3: High)
            $table->integer('priority')->default(1);

            // Kolom tambahan yang sebelumnya error karena missing
            $table->date('due_date')->nullable();
            $table->enum('category', ['personal', 'work', 'study', 'others'])->nullable();
            $table->string('file_path')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('todos');
    }
};
