<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('predictions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('fixture_id')->constrained('fixtures')->onDelete('cascade');
            $table->integer('predicted_home');
            $table->integer('predicted_away');
            $table->integer('points_earned')->default(0);
            $table->string('result', 20);
            $table->timestamps(); // created_at, updated_at
            $table->unique(['user_id', 'fixture_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('predictions');
    }
};