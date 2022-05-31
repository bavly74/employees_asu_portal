<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUnitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('name_en')->nullable();
            $table->string('name_ar')->nullable();
            $table->string('small_name');

            $table->longText('about_en')->nullable();
            $table->longText('about_ar')->nullable();
            $table->string('about_img');

            $table->longText('structure_en')->nullable();
            $table->longText('structure_ar')->nullable();

            $table->longText('vision_en')->nullable();
            $table->longText('vision_ar')->nullable();
            $table->string('vision_img');

            $table->longText('mission_en')->nullable();
            $table->longText('mission_ar')->nullable();

            $table->longText('objectives_en')->nullable();
            $table->longText('objectives_ar')->nullable();
            $table->string('objectives_img');

            $table->unsignedBigInteger('created_by');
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
        Schema::dropIfExists('units');
    }
}
