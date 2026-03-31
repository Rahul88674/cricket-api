<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropAndRebuildPlayerTables extends Migration
{
    public function up()
    {
        // Drop old tables
        Schema::dropIfExists('bowling_stats');
        Schema::dropIfExists('batting_stats');
        Schema::dropIfExists('players');

        // Rebuild players table
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_id')->constrained('matches')->onDelete('cascade');
            $table->string('name');
            $table->string('team');
            $table->enum('role', ['batsman', 'bowler', 'allrounder', 'wicketkeeper']);
            $table->timestamps();
        });

        // Rebuild batting stats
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
            $table->boolean('is_striker')->default(false);
            $table->timestamps();
        });

        // Rebuild bowling stats
        Schema::create('bowling_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_id')->constrained('matches')->onDelete('cascade');
            $table->foreignId('player_id')->constrained('players')->onDelete('cascade');
            $table->integer('innings')->default(1);
            $table->decimal('overs', 4, 1)->default(0.0);
            $table->integer('balls_bowled')->default(0);
            $table->integer('runs_given')->default(0);
            $table->integer('wickets')->default(0);
            $table->boolean('is_bowling')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bowling_stats');
        Schema::dropIfExists('batting_stats');
        Schema::dropIfExists('players');
    }
}