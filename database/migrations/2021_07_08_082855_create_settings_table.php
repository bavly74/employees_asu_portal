<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('name_en')->nullable();
            $table->string('name_ar')->nullable();
            $table->string('theme_color');
            $table->string('email');
            $table->string('phone');
            $table->string('logo');
            $table->string('std_banner')->default('/uploads/default/internal_bg.jpg');
            $table->string('pstd_banner')->default('/uploads/default/internal_bg.jpg');
            $table->string('ce_banner')->default('/uploads/default/internal_bg.jpg');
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
        Schema::dropIfExists('settings');
    }
}
