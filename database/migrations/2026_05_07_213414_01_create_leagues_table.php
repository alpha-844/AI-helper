<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('leagues', function (Blueprint $table) {
            $table->id();
            $table->string('api_league_id', 10)->unique();
            $table->string('name');
            $table->string('country')->nullable();
            $table->string('logo_url')->nullable();
            $table->timestamp('fetched_at')->useCurrent()->useCurrentOnUpdate();
            $table->timestamps(); // optional, adds created_at/updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('leagues');
    }
};