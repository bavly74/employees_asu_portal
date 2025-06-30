<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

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

Route::group(['prefix' => LaravelLocalization::setLocale(), 'middleware' => ['localizationRedirect', 'localeViewPath', 'locale']], function () {
    Route::get('/', 'AppController@index')->name('homePage');
    Route::get('/events', 'AppController@events')->name('events');
    Route::get('/event/{id}/{slug?}', 'AppController@event')->name('event');
    Route::get('/page/{id}/{slug?}', 'AppController@page')->name('page');
    Route::get('/unit/{slug}', 'AppController@unit')->name('unit');
    Route::get('/activity/{id}', 'AppController@activity')->name('activity');


    Route::view('/front', 'postgraduate-front');
    
    Route::get('CareerEducation',function(){return view('CareerEducation');});
    

    Route::view('/front', 'postgraduate-front');

    Route::get('CareerEducation',function(){return view('CareerEducation');});
    Route::get('registration-success',function(){return view('registration-success');});
    
    Route::prefix('student')->name('student.')->group(function () {
        Auth::routes();
    });

    Route::prefix('alumni')->name('alumni.')->group(function(){
        Route::get('/', 'AlumniController@index')->name('front.index');
        Route::get('show/{id}', 'AlumniController@show')->name('show');
    }) ;

});







Route::prefix('dashboard')->group(function () {
    Auth::routes(['register' => false]);
});


// Route::get('/home', 'HomeController@index')->name('home');
