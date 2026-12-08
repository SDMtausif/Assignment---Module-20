<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('papers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('authors');
            $table->unsignedSmallInteger('year');
            $table->string('venue');
            $table->string('doi')->nullable()->unique();
            $table->text('url')->nullable();
            $table->enum('reading_status', ['to_read', 'reading', 'read'])->default('to_read');
            $table->foreignId('added_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('papers'); }
};
