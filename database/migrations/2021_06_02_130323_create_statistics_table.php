<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStatisticsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('statistics', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('units')->nullable();
            $table->unsignedBigInteger('members')->nullable();
            $table->unsignedBigInteger('training')->nullable();
            $table->unsignedBigInteger('events')->nullable();
            $table->unsignedBigInteger('centers_count')->nullable();
            $table->unsignedBigInteger('staff_count')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('statistics');
    }
}
