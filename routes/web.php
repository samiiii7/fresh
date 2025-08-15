<?php

use App\Http\Controllers\JobController;
use Illuminate\Support\Facades\Route;
use App\Models\Job;


// Home page
Route::view('/home' , 'home');
// contact page
Route::view('/contact' ,'contact');

                                    /* JOB SECTION  */
Route::controller(JobController::class)->group(function(){
    Route::get('/jobs' ,'index');
    Route::get('jobs/create' ,'create');
    Route::get('/jobs/{job}' ,'show');
    Route::view('/','welcome');
    Route::post('/jobs' ,'store');
    Route::get('/jobs/{job}/edit' ,'edit');
    Route::patch('/jobs/{job}' ,'update');
    Route::delete('/jobs/{job}' ,'destroy');
});

