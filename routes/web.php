<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\HospitalController;
use App\Http\Controllers\Front\DoctorController;
use App\Http\Controllers\Front\BlogController;
use App\Http\Controllers\Front\ConsultationController;
use App\Http\Controllers\Front\OrderController;
use App\Http\Controllers\Front\QuestionController;
use App\Http\Controllers\Front\WizardController;
use Illuminate\Support\Facades\Route;




use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

Route::get('/lang/{locale}', function ($locale) {
    if (! in_array($locale, ['ar', 'en'])) {
        abort(404);
    }

    Session::put('locale', $locale);
    App::setLocale($locale);


    return redirect()->back();
})->name('lang.switch');

Route::middleware(\App\Http\Middleware\SetLocale::class)->group(function(){

    // Home & Static Pages
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/about', [HomeController::class, 'about'])->name('about');
    Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
    Route::get('/privacy', [HomeController::class, 'privacy'])->name('privacy');
    Route::get('/policies', [HomeController::class, 'policies'])->name('policies');
    Route::get('/specialties', [HomeController::class, 'specialties'])->name('specialties');
    Route::get('/service-details', [HomeController::class, 'serviceDetails'])->name('service.details');

    // Hospitals & Doctors
    Route::get('/hospitals', [HospitalController::class, 'hospitals'])->name('hospitals');
    Route::get('/hospitals/{hospital}', [HospitalController::class, 'hospitalDetails'])->name('hospital.details');
    Route::get('/doctors', [DoctorController::class, 'doctors'])->name('doctors');
    Route::get('/doctors/{doctor}', [DoctorController::class, 'doctorDetails'])->name('doctor.details');

    // Blog
    Route::get('/blog', [BlogController::class, 'blog'])->name('blog');
    Route::get('/blogs/{blog}', [BlogController::class, 'blogDetails'])->name('blog.details');

    // Questions/FAQ
    Route::get('/questions', [QuestionController::class, 'index'])->name('faq');

    // Wizard/Questionnaire
    Route::get('/wizard/step-1', [WizardController::class, 'step1'])->name('questions');
    Route::get('/wizard/step-2', [WizardController::class, 'step2'])->name('q2');
    Route::get('/wizard/step-3', [WizardController::class, 'step3'])->name('q3');
    Route::get('/wizard/step-4', [WizardController::class, 'step4'])->name('q4');
    Route::get('/wizard/step-5', [WizardController::class, 'step5'])->name('q5');


    // Consultation/Contact Submission
    Route::get('/consultation', [HomeController::class, 'consultation'])->name('consultation');
    Route::post('/consultation', [ConsultationController::class, 'store'])->name('consultation.store');

    Route::middleware('auth')->group(function () {
        // Orders/Appointments
        Route::get('/book', [OrderController::class, 'index'])->name('order.index');
        Route::post('/book', [OrderController::class, 'store'])->name('order.store');
        Route::get('/book/success', [OrderController::class, 'success'])->name('order.success');
        Route::get('/profile', [OrderController::class, 'profile'])->name('user-info');
        Route::post('/profile/update', [ProfileController::class, 'updateUserInfo'])->name('user.info.update');
        Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('profile');
        Route::get('/orders/{order}', [OrderController::class, 'orderDetails'])->name('order.details');
        Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('order.destroy');
        
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });


});




// Route::get('/blog-details', [FrontPostController::class, 'blogDetails'])->name('blog-details');
// Route::get('/', [FrontPostController::class, 'index'])->name('index');



require __DIR__.'/auth.php';
require __DIR__.'/admin.php';

