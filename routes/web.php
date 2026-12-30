<?php

// web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;

use App\Http\Controllers\AppliedPostController;

use App\Http\Controllers\GeneralDetailController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\QualificationController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ApplicationController;

Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.store');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Application & Dashboard Routes (Without Middleware)
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


// Step 1: Applied Post Details
Route::get('/applied-post', [AppliedPostController::class, 'showForm'])->name('post');
Route::post('/applied-post', [AppliedPostController::class, 'storeForm'])->name('post.store');


// Step 2: General Details
Route::get('/general-details', [GeneralDetailController::class, 'showForm'])->name('general');
Route::post('/general-details', [GeneralDetailController::class, 'store'])->name('general.store');

// Step 3: Address Details
Route::get('/address', [AddressController::class, 'showForm'])->name('address');
Route::post('/address', [AddressController::class, 'store'])->name('address.store');

// Step 4: Qualification Details
Route::get('/qualification', [QualificationController::class, 'showForm'])->name('qualification');
Route::post('/qualification', [QualificationController::class, 'store'])->name('qualification.store');
Route::post('/qualification/universities', [QualificationController::class, 'getUniversities'])->name('qualification.universities');


// Step 5: Documents Upload & Single File AJAX Upload
Route::get('/documents', [DocumentController::class, 'showForm'])->name('documents');
Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
Route::post('/documents/upload-single', [DocumentController::class, 'uploadSingle'])->name('documents.upload.single');

// Step 6: Preview, Final Submit & Acknowledgement
Route::get('/preview', [ApplicationController::class, 'preview'])->name('preview');
Route::post('/final-submit', [ApplicationController::class, 'finalSubmit'])->name('final-submit');
Route::get('/acknowledgement', [ApplicationController::class, 'acknowledgement'])->name('acknowledgement');