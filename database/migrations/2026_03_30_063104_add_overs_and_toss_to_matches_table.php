<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOversAndTossToMatchesTable extends Migration
{
    public function up()
    {
        Schema::table('matches', function (Blueprint $table) {
            $table->integer('total_overs')->default(20);
            $table->string('toss_winner')->nullable();
            $table->enum('toss_choice', ['bat', 'bowl'])->nullable();
        });
    }

    public function down()
    {
        Schema::table('matches', function (Blueprint $table) {
            $table->dropColumn(['total_overs', 'toss_winner', 'toss_choice']);
        });
    }
}