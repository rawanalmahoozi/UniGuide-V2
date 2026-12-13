<?php

use App\Http\Controllers\AIController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ChatBotController;
use App\Http\Controllers\CollegeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\Manage;
use App\Http\Controllers\MajorController;
use App\Http\Controllers\ScholarshipController;
use App\Http\Controllers\UniController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public site (students, no account needed)
|--------------------------------------------------------------------------
*/
Route::get('/', [UniController::class, 'index'])->name('home');
Route::get('/university/{slug}', [UniController::class, 'show'])->name('university.show');
Route::get('/college/{id}', [CollegeController::class, 'show'])->name('colleges.show');
Route::get('/major/{id}', [MajorController::class, 'show'])->name('majors.show');

Route::get('/scholarships', [ScholarshipController::class, 'index'])->name('scholarships');
Route::get('/scholarships/{scholarship}', [ScholarshipController::class, 'show'])->name('scholarships.show');

Route::get('/find-your-major', [AIController::class, 'show'])->name('ai.questionnaire');
Route::redirect('/academic-tests', '/find-your-major')->name('academic-tests'); // old URL
Route::redirect('/questionnaire', '/find-your-major');                         // old URL
Route::post('/predict', [AIController::class, 'predict'])->name('ai.predict')->middleware('throttle:20,1');
Route::post('/feedback', [AIController::class, 'feedback'])->name('ai.feedback')->middleware('throttle:20,1');

Route::post('/chatbot', [ChatBotController::class, 'askDB'])->name('chatbot')->middleware('throttle:30,1');

Route::get('/language/{locale}', [LocaleController::class, 'switch'])->name('locale');

/*
|--------------------------------------------------------------------------
| Staff sign-in
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1');

    // "Sign up" = a university asks for an account (approved by an admin).
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:5,1');
    Route::get('/register/done', [RegisterController::class, 'done'])->name('register.done');
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Management area (/manage)
|--------------------------------------------------------------------------
| Shared by UniGuide admins and university representatives.
| - Representatives can edit only their own university; edits go to review.
| - Admin-only sections are in the inner 'admin' group.
*/
Route::prefix('manage')->name('manage.')->middleware(['auth', 'active'])->group(function () {
    Route::get('/', [Manage\DashboardController::class, 'index'])->name('dashboard');

    // University profile, colleges and majors
    Route::get('/universities', [Manage\UniversityController::class, 'index'])->name('universities.index');
    Route::get('/universities/{university}/edit', [Manage\UniversityController::class, 'edit'])->name('universities.edit');
    Route::put('/universities/{university}', [Manage\UniversityController::class, 'update'])->name('universities.update');

    Route::get('/universities/{university}/colleges/create', [Manage\CollegeController::class, 'create'])->name('colleges.create');
    Route::post('/universities/{university}/colleges', [Manage\CollegeController::class, 'store'])->name('colleges.store');
    Route::get('/colleges/{college}/edit', [Manage\CollegeController::class, 'edit'])->name('colleges.edit');
    Route::put('/colleges/{college}', [Manage\CollegeController::class, 'update'])->name('colleges.update');
    Route::delete('/colleges/{college}', [Manage\CollegeController::class, 'destroy'])->name('colleges.destroy');

    Route::get('/universities/{university}/majors/create', [Manage\MajorController::class, 'create'])->name('majors.create');
    Route::post('/universities/{university}/majors', [Manage\MajorController::class, 'store'])->name('majors.store');
    Route::get('/majors/{major}/edit', [Manage\MajorController::class, 'edit'])->name('majors.edit');
    Route::put('/majors/{major}', [Manage\MajorController::class, 'update'])->name('majors.update');
    Route::delete('/majors/{major}', [Manage\MajorController::class, 'destroy'])->name('majors.destroy');

    // Submissions / review queue (reps see their own, admins see all)
    Route::get('/reviews', [Manage\ReviewController::class, 'index'])->name('reviews.index');
    Route::get('/reviews/{changeRequest}', [Manage\ReviewController::class, 'show'])->name('reviews.show');

    Route::middleware('admin')->group(function () {
        Route::post('/reviews/{changeRequest}/approve', [Manage\ReviewController::class, 'approve'])->name('reviews.approve');
        Route::post('/reviews/{changeRequest}/reject', [Manage\ReviewController::class, 'reject'])->name('reviews.reject');

        Route::get('/sign-ups', [Manage\ApplicationController::class, 'index'])->name('applications.index');
        Route::get('/sign-ups/{application}', [Manage\ApplicationController::class, 'show'])->name('applications.show');
        Route::post('/sign-ups/{application}/approve', [Manage\ApplicationController::class, 'approve'])->name('applications.approve');
        Route::post('/sign-ups/{application}/reject', [Manage\ApplicationController::class, 'reject'])->name('applications.reject');

        Route::get('/universities/create', [Manage\UniversityController::class, 'create'])->name('universities.create');
        Route::post('/universities', [Manage\UniversityController::class, 'store'])->name('universities.store');

        Route::resource('scholarships', Manage\ScholarshipController::class)->except('show');
        Route::resource('users', Manage\UserController::class)->except(['show', 'destroy']);

        Route::get('/activity', [Manage\ActivityController::class, 'index'])->name('activity');
        Route::get('/insights', [Manage\InsightsController::class, 'index'])->name('insights');
    });
});
