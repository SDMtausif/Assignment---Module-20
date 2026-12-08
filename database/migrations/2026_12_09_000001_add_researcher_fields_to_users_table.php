<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['supervisor', 'researcher'])->default('researcher')->after('password');
            $table->string('phone')->nullable()->after('role');
            $table->foreignId('supervisor_id')->nullable()->after('phone')->constrained('users')->nullOnDelete();
            $table->index(['role', 'supervisor_id']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role', 'supervisor_id']);
            $table->dropConstrainedForeignId('supervisor_id');
            $table->dropColumn(['role', 'phone']);
        });
    }
};
