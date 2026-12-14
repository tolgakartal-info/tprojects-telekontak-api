<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();

            // Rehber sahibi kullanıcı
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Rehbere eklenen kullanıcı (kayıtlı kullanıcı ise bağlanır, opsiyonel)
            $table->foreignId('contact_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('name');
            $table->string('username')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('email')->nullable();
            $table->string('avatar_url')->nullable();
            $table->boolean('is_blocked')->default(false);
            $table->timestamps();

            $table->index('user_id');
            $table->index('contact_user_id');
            $table->unique(['user_id', 'contact_user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};