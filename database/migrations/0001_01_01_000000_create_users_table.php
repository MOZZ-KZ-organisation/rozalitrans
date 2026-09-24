<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->rememberToken();
            $table->timestamps();

            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->unsignedBigInteger('phone')->unique();
            $table->string('bus_number')->nullable();
            $table->string('password');

            match (Schema::getConnection()->getDriverName()) {
                'sqlite' => $table->string('name')->virtualAs("first_name || ' ' || last_name"),
                'mysql' => $table->string('name')->virtualAs("CONCAT(first_name, ' ', last_name)"),
                default => throw new \Exception('Unsupported database driver')
            };
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('sessions');
    }
};
