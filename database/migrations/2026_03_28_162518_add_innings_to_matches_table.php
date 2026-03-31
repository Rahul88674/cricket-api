<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddInningsToMatchesTable extends Migration
{
    public function up()
    {
        Schema::table('matches', function (Blueprint $table) {
            $table->integer('current_innings')->default(1);
            $table->integer('target')->nullable();
            $table->integer('first_innings_score')->nullable();
            $table->integer('first_innings_wickets')->nullable();
            $table->decimal('first_innings_overs', 4, 1)->nullable();
            $table->string('first_innings_batting_team')->nullable();
        });
    }

    public function down()
    {
        Schema::table('matches', function (Blueprint $table) {
            $table->dropColumn([
                'current_innings',
                'target',
                'first_innings_score',
                'first_innings_wickets',
                'first_innings_overs',
                'first_innings_batting_team',
            ]);
        });
    }
}