<?php

use App\Http\Controllers\Admin\AdminCourseController;
use App\Http\Controllers\Admin\AdminPostController;
use App\Http\Controllers\Admin\AdminSmartCourseController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\ProgrammingLanguageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CodeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ToolsController;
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

Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

Route::get('/blog', [App\Http\Controllers\BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [App\Http\Controllers\BlogController::class, 'show'])->name('blog.show');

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

Route::prefix('tools')->group(function () {
    Route::get('/', [ToolsController::class, 'index'])->name('tools.index');
    Route::get('/html-tools', [ToolsController::class, 'htmlTools'])->name('tools.html-tools');
    Route::get('/markdown-to-html', [ToolsController::class, 'markdownToHtml'])->name('tools.markdown-to-html');
    Route::get('/json-formatter', [ToolsController::class, 'jsonFormatter'])->name('tools.json-formatter');
    Route::get('/xml-to-json', [ToolsController::class, 'xmlToJson'])->name('tools.xml-to-json');
    Route::get('/csv-to-json', [ToolsController::class, 'csvToJson'])->name('tools.csv-to-json');
    Route::get('/css-tools', [ToolsController::class, 'cssTools'])->name('tools.css-tools');
});

Route::prefix('admin')->middleware(['admin'])->group(function () {
    Route::get('/', [AdminCourseController::class, 'dashboard'])->name('admin.dashboard');

    Route::prefix('courses')->group(function () {
        Route::get('/', [AdminCourseController::class, 'courseDetails'])->name('admin.courses.list');
        Route::post('/add', [AdminCourseController::class, 'createCourse'])->name('admin.courses.create');
        Route::get('/edit/{id}', [AdminCourseController::class, 'courseEdit'])->name('admin.courses.edit');
        Route::put('/edit/{id}', [AdminCourseController::class, 'courseUpdate'])->name('admin.courses.update');
        Route::delete('/{id}', [AdminCourseController::class, 'courseDelete'])->name('admin.courses.delete');

        Route::put('/lesson/{courseId}/add', [AdminCourseController::class, 'createLesson'])->name('admin.lesson.create');
        Route::put('/lesson/edit', [AdminCourseController::class, 'lessonUpdate'])->name('admin.lesson.update');
        Route::get('/lesson/{id}', [AdminCourseController::class, 'lessonDetails'])->name('admin.lesson.details');
        Route::delete('/lesson/{id}', [AdminCourseController::class, 'lessonDelete'])->name('admin.lesson.delete');

        Route::post('/topic', [AdminCourseController::class, 'createTopic'])->name('admin.topic.create');
        Route::put('/topic/{id}', [AdminCourseController::class, 'topicUpdate'])->name('admin.topic.update');
        Route::delete('/topic/{id}', [AdminCourseController::class, 'topicDelete'])->name('admin.topic.delete');

        Route::get('/smart/{id}', [AdminSmartCourseController::class, 'smartCourseDetails'])->name('admin.courses.smart');
        Route::put('/smart/{id}', [AdminSmartCourseController::class, 'createSmartTopics'])->name('admin.courses.smarttopic');
    });

    Route::prefix('languages')->group(function () {
        Route::get('/', [ProgrammingLanguageController::class, 'index'])->name('admin.languages.index');
        Route::post('/', [ProgrammingLanguageController::class, 'store'])->name('admin.languages.store');
        Route::put('/{id}', [ProgrammingLanguageController::class, 'update'])->name('admin.languages.update');
        Route::delete('/{id}', [ProgrammingLanguageController::class, 'destroy'])->name('admin.languages.delete');
    });

    Route::prefix('posts')->group(function () {
        Route::get('/', [AdminPostController::class, 'index'])->name('admin.posts.index');
        Route::get('/create', [AdminPostController::class, 'create'])->name('admin.posts.create');
        Route::post('/', [AdminPostController::class, 'store'])->name('admin.posts.store');
        Route::get('/{id}/edit', [AdminPostController::class, 'edit'])->name('admin.posts.edit');
        Route::put('/{id}', [AdminPostController::class, 'update'])->name('admin.posts.update');
        Route::patch('/{id}/toggle', [AdminPostController::class, 'toggleStatus'])->name('admin.posts.toggle');
        Route::delete('/{id}', [AdminPostController::class, 'destroy'])->name('admin.posts.delete');
    });

    Route::prefix('users')->group(function () {
        Route::get('/', [AdminUserController::class, 'index'])->name('admin.users.index');
        Route::patch('/{id}/role', [AdminUserController::class, 'updateRole'])->name('admin.users.role');
        Route::patch('/{id}/toggle', [AdminUserController::class, 'toggleStatus'])->name('admin.users.toggle');
    });
});
