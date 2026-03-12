<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\PostController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\DoctorController;
use App\Http\Controllers\Dashboard\HospitalController;
use App\Http\Controllers\Dashboard\SpecialtyController;
use App\Http\Controllers\Dashboard\CategoryController;
use App\Http\Controllers\Dashboard\PartnerController;
use App\Http\Controllers\Dashboard\OfferController;
use App\Http\Controllers\Dashboard\OrderController;
use App\Http\Controllers\Dashboard\ConsultationController;
use App\Http\Controllers\Dashboard\QuestionController;
use App\Http\Controllers\Dashboard\OpinionController;
use App\Http\Middleware\SetLocale;



Route::middleware(\App\Http\Middleware\SetLocale::class)->group(function(){ 

    Route::prefix('dashboard')->name('dashboard.')->group(function(){
        Route::get('/', function(){
            return view('admin.index');
        })->name('index');

        Route::resource('user', UserController::class);

        Route::resource('hospital', HospitalController::class);
        Route::resource('specialty', SpecialtyController::class);
        Route::resource('doctor', DoctorController::class);
        Route::resource('post', PostController::class);
        Route::resource('category', CategoryController::class);
        Route::resource('partner', PartnerController::class);
        Route::resource('offer', OfferController::class);
        Route::resource('order', OrderController::class)->only(['index', 'show', 'destroy']);
        Route::resource('consultation', ConsultationController::class)->only(['index', 'show', 'destroy']);
        Route::resource('question', QuestionController::class);
        Route::resource('opinion', OpinionController::class);
    });



});

