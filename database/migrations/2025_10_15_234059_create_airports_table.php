<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Defines the structure for the 'airports' table.
     */
    public function up(): void
    {
        Schema::create('airports', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            // IATA code is a 3-letter code, unique, and searchable
            $table->string('iata_code', 3)->unique();
            $table->string('city', 50);
            $table->string('country', 50);
            // Integer capacity representing annual passenger volume (in millions)
            $table->unsignedSmallInteger('capacity')->comment('Annual passenger capacity in millions');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('airports');
    }
};
