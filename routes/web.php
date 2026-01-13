<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CodeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'aboutPage'])->name('page.about');
Route::get('/terms', [HomeController::class, 'termsPage'])->name('page.terms');
Route::get('/privacy', [HomeController::class, 'privacyPage'])->name('page.privacy');

Route::get('/playground', [CodeController::class, 'showCodingLanguage'])->name('page.playground');
Route::get('/playground/{slug}', [CodeController::class, 'showBySlug'])->name('page.code');

Route::middleware('guest')->prefix('auth')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/google/redirect', [AuthController::class, 'googleOauthRedirect'])->name('google.redirect');
    Route::get('/google/callback', [AuthController::class, 'googleOauthCallback'])->name('google.callback');
});

Route::get('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('tutorials')->group(function () {
    Route::get('/', [CourseController::class, 'index'])->name('courses');
    Route::get('/{slug}', [CourseController::class, 'showDetails'])->name('courses.show');
});

Route::get('/doc/{course}/{lesson}', [CourseController::class, 'showDoc'])->name('courses.lesson');

Route::prefix('profile')->middleware('auth')->group(function () {
    Route::get('/', [ProfileController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/edit', [ProfileController::class, 'editProfile'])->name('user.profile');
    Route::post('/edit', [ProfileController::class, 'updateProfile'])->name('user.update');
});

Route::prefix('admin')->middleware(['admin'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::get('/courses', [AdminController::class, 'courseDetails'])->name('admin.courses.list');
    Route::get('/courses/{id}', [AdminController::class, 'courseEdit'])->name('admin.courses.edit');
    Route::put('/courses/{id}', [AdminController::class, 'courseUpdate'])->name('admin.courses.update');

    Route::put('/courses/lesson/{courseId}/add', [AdminController::class, 'createLesson'])->name('admin.lesson.create');
    Route::put('/courses/lesson/edit', [AdminController::class, 'lessonUpdate'])->name('admin.lesson.update');
    Route::get('/courses/lesson/{id}', [AdminController::class, 'lessonDetails'])->name('admin.lesson.details');
    Route::delete('/courses/lesson/{id}', [AdminController::class, 'lessonDelete'])->name('admin.lesson.delete');

    Route::post('/courses/topic', [AdminController::class, 'createTopic'])->name('admin.topic.create');
    Route::put('/courses/topic/{id}', [AdminController::class, 'topicUpdate'])->name('admin.topic.update');
    Route::delete('/courses/topic/{id}', [AdminController::class, 'topicDelete'])->name('admin.topic.delete');
});
