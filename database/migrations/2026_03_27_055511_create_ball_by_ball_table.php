<?php

// use Illuminate\Database\Migrations\Migration;
// use Illuminate\Database\Schema\Blueprint;
// use Illuminate\Support\Facades\Schema;

// return new class extends Migration
// {
//     /**
//      * Run the migrations.
//      */
//     public function up(): void
//     {
//         Schema::create('ball_by_ball', function (Blueprint $table) {
//             $table->id();
//             $table->timestamps();
//         });
//     }

//     /**
//      * Reverse the migrations.
//      */
//     public function down(): void
//     {
//         Schema::dropIfExists('ball_by_ball');
//     }
// };
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBallByBallTable extends Migration
{
    public function up()
    {
        Schema::create('ball_by_ball', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_id')->constrained('matches')->onDelete('cascade');
            $table->integer('over_number');
            $table->integer('ball_number');
            $table->integer('runs_scored')->default(0);
            $table->boolean('is_wicket')->default(false);
            $table->boolean('is_four')->default(false);
            $table->boolean('is_six')->default(false);
            $table->string('action_text');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ball_by_ball');
    }
}