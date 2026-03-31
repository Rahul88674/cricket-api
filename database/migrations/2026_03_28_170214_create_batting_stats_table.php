<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBattingStatsTable extends Migration
{
    public function up()
    {
        Schema::create('batting_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_id')->constrained('matches')->onDelete('cascade');
            $table->foreignId('player_id')->constrained('players')->onDelete('cascade');
            $table->integer('innings')->default(1);
            $table->integer('runs')->default(0);
            $table->integer('balls')->default(0);
            $table->integer('fours')->default(0);
            $table->integer('sixes')->default(0);
            $table->boolean('is_out')->default(false);
            $table->boolean('is_batting')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('batting_stats');
    }
}