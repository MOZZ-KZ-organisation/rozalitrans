<?php

use App\Models\BusRoute;
use App\Models\BusStop;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bus_stops', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->string('name');
            $table->coordinates();
            $table->unsignedSmallInteger('sort')->nullable();
            $table->boolean('is_end');

            $table->foreignIdFor(BusRoute::class)
                ->constrained()
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignIdFor(BusStop::class)
                ->nullable()
                ->constrained()
                ->cascadeOnUpdate()
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignIdFor(BusStop::class);
        });

        Schema::dropIfExists('bus_stops');
    }
};
