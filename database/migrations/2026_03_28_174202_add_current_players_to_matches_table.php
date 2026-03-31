<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCurrentPlayersToMatchesTable extends Migration
{
    public function up()
    {
        Schema::table('matches', function (Blueprint $table) {
            $table->unsignedBigInteger('current_striker_id')->nullable();
            $table->unsignedBigInteger('current_nonstriker_id')->nullable();
            $table->unsignedBigInteger('current_bowler_id')->nullable();
        });
    }

    public function down()
    {
        Schema::table('matches', function (Blueprint $table) {
            $table->dropColumn([
                'current_striker_id',
                'current_nonstriker_id',
                'current_bowler_id',
            ]);
        });
    }
}