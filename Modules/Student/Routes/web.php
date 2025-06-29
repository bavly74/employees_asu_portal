<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// use Modules\Student\Http\Controllers\StudentEducationController;

Route::group(['prefix' => 'student', 'middleware' => ['auth','role:2','approved']  ], function () {
    Route::get('/', 'StudentController@index')->name('student.index');
    Route::get('show/{student}', 'StudentController@show')->name('student.show');
    Route::get('edit/{student}', 'StudentController@edit')->name('student.edit');
    Route::put('update/{student}', 'StudentController@update')->name('student.update');
    Route::get('update-profile-status', 'StudentController@updateProfileStatus')->name('student.updateProfileStatus');

    Route::group(['prefix' => 'working-experience' , 'as' => 'working-experience.'],function(){
        Route::get('/{student}', 'StudentWorkingExperienceController@index')->name('index');
        Route::get('create/{student}', 'StudentWorkingExperienceController@create')->name('create');
        Route::post('store/{student}', 'StudentWorkingExperienceController@store')->name('store');
    });

    Route::group(['prefix' => 'education' , 'as' => 'education.'],function(){
        Route::get('/{student}', 'StudentEducationController@index')->name('index');
        Route::get('create/{student}', 'StudentEducationController@create')->name('create');
        Route::post('store/{student}', 'StudentEducationController@store')->name('store');
    });

});

// Auth::routes() ;
