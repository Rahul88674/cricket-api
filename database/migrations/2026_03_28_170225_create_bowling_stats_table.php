<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBowlingStatsTable extends Migration
{
    public function up()
    {
        Schema::create('bowling_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_id')->constrained('matches')->onDelete('cascade');
            $table->foreignId('player_id')->constrained('players')->onDelete('cascade');
            $table->integer('innings')->default(1);
            $table->decimal('overs', 4, 1)->default(0.0);
            $table->integer('runs_given')->default(0);
            $table->integer('wickets')->default(0);
            $table->boolean('is_bowling')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bowling_stats');
    }
}