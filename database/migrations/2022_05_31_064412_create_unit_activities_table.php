<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUnitActivitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('unit_activities', function (Blueprint $table) {
            $table->id();
            $table->longText('name_en')->nullable();
            $table->longText('name_ar')->nullable();
            $table->longText('body_en')->nullable();
            $table->longText('body_ar')->nullable();
            $table->string('tags_en')->nullable();
            $table->string('tags_ar')->nullable();
            $table->string('desc_seo_en')->nullable();
            $table->string('desc_seo_ar')->nullable();
            $table->string('image');
            $table->string('banner_image')->default('/uploads/default/internal_bg.jpg');
            $table->unsignedBigInteger('unit_id');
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
        Schema::dropIfExists('unit_activities');
    }
}
