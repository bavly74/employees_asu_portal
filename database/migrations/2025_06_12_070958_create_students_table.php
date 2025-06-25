<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->integer('faculty_id');
            $table->integer('graduation_year')->nullable();
            $table->string('national_id')->nullable();
            $table->string('current_job')->nullable();
            $table->string('organization')->nullable();
            $table->string('national_id_pic')->nullable();
            $table->string('profile_pic')->nullable();
            $table->string('cv')->nullable();
            $table->string('grade')->nullable();
            $table->string('field')->nullable();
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
        Schema::dropIfExists('students');
    }
}
