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
Route::group(['prefix' => 'student', 'middleware' => ['auth','role:2']  ], function () {
    Route::get('/', 'StudentController@index')->name('student.index');
    Route::get('show/{student}', 'StudentController@show')->name('student.show');
    Route::get('edit/{student}', 'StudentController@edit')->name('student.edit');
    Route::put('update/{student}', 'StudentController@update')->name('student.update');
    Route::get('update-profile-status', 'StudentController@updateProfileStatus')->name('student.updateProfileStatus');
});
// Auth::routes() ;
