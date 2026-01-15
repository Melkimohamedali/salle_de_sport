<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SpecialiteController;
use App\Http\Controllers\SalleController;
use App\Http\Controllers\EquipementController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseValidationController;
use App\Http\Controllers\UserCourseController;
use App\Http\Controllers\AdminSubscriptionOfferController;
use App\Http\Controllers\UserSubscriptionController;
use App\Http\Controllers\AdminSubscriptionController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [App\Http\Controllers\AdminDashboardController::class, 'statistiques'])->name('admin.dashboard');
    Route::get('/caoch/home', function () {
        return view('caoch.home');
    })->name('caoch.home');
});







/*
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Affiche le formulaire de création d'un manager
    Route::get('/admin/caoch/create', [AdminController::class, 'create'])->name('admin.caoch.create');

    // Traite la création d'un manager
    Route::post('/admin/caoch', [AdminController::class, 'store'])->name('admin.caoch.store');

    // Affiche la liste des managers (ou "coachs")
    Route::get('/admin/caoch', [AdminController::class, 'showManagers'])->name('admin.caoch.index');

    // Tableau de bord de l'admin
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
});*/




//specialite 
Route::get('/specialites', [SpecialiteController::class, 'index'])->name('specialites.index');
Route::get('/specialites/create', [SpecialiteController::class, 'create'])->name('specialites.create');
Route::post('/specialites', [SpecialiteController::class, 'store'])->name('specialites.store');


//caoch
Route::get('/admin/coach/create', [AdminController::class, 'create'])->name('admin.coach.create');
Route::post('/admin/coach', [AdminController::class, 'store'])->name('admin.coach.store');
Route::get('/admin/listcoach', [AdminController::class, 'showManagers'])->name('admin.coach.index');



//salle
Route::get('/salles', [SalleController::class, 'index'])->name('salles.index');
Route::get('/salles/create', [SalleController::class, 'create'])->name('salles.create');
Route::post('/salles', [SalleController::class, 'store'])->name('salles.store');


//equipement 
Route::get('/equipements', [EquipementController::class, 'index'])->name('equipements.index');
Route::get('/equipements/create', [EquipementController::class, 'create'])->name('equipements.create');
Route::post('/equipements', [EquipementController::class, 'store'])->name('equipements.store');


//courses
Route::get('/a', [CourseController::class, 'index'])->name('courses.index');
Route::get('/b', [CourseController::class, 'create'])->name('courses.create');
Route::post('/c', [CourseController::class, 'store'])->name('courses.store');
Route::get('/courses/{id}/edit', [CourseController::class, 'edit'])->name('courses.edit');
Route::put('/courses/{id}', [CourseController::class, 'update'])->name('courses.update');
Route::delete('/courses/{id}', [CourseController::class, 'destroy'])->name('courses.destroy');

//users
Route::get('/users', [AdminController::class, 'showusers'])->name('admin.users.index');


Route::get('/courses', [CourseValidationController::class, 'index'])->name('admin.courses.index');
//Route::post('/courses/{course}/accept', [CourseValidationController::class, 'accept'])->name('admin.courses.accept');
//Route::post('/courses/{course}/refuse', [CourseValidationController::class, 'refuse'])->name('admin.courses.refuse');

//admin
Route::get('courses/validation', [CourseValidationController::class, 'index'])->name('admin.courses.validation');
Route::post('courses/{id}/status', [CourseValidationController::class, 'updateStatus'])->name('admin.courses.status');

Route::get('/admin/cours/{id}', [\App\Http\Controllers\CourseValidationController::class, 'show'])->name('admin.cours.show');



//coach
Route::get('/courses/{id}', [CourseController::class, 'show'])->name('courses.show');
Route::get('/coach/courses/{id}', [CourseController::class, 'show'])->name('coach.courses.show');

Route::get('/notifications', function () {
    return view('coach.notification');
})->name('notifications');


//userespace
Route::get('/userespace', function () {
    return view('user.home');
})->name('user.home');

/*
Route::get('/user/courses', [UserCourseController::class, 'index'])->name('user.courses.index');

Route::post('/courses/{id}/join', [UserCourseController::class, 'join'])->name('courses.join');*/


Route::middleware('auth')->group(function () {
    Route::get('/mes-cours-disponibles', [UserCourseController::class, 'index'])->name('user.courses.index');
    Route::post('/courses/{id}/join', [UserCourseController::class, 'join'])->name('courses.join');
    Route::get('/courses/{id}', [UserCourseController::class, 'show'])->name('courses.show');
});


//subscription_offers


//Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::middleware('auth')->group(function () {
    Route::get('/subscription-offers', [AdminSubscriptionOfferController::class, 'index'])->name('admin.subscription_offers.index');
    Route::get('/subscription-offers/create', [AdminSubscriptionOfferController::class, 'create'])->name('admin.subscription_offers.create');
    Route::post('/subscription-offers', [AdminSubscriptionOfferController::class, 'store'])->name('admin.subscription_offers.store');
});

// Utilisateur - Abonnement
Route::middleware(['auth'])->group(function () {
    Route::get('/offress', [UserSubscriptionController::class, 'index'])->name('user.subscription.index');//les offres
    Route::post('/abonnement', [UserSubscriptionController::class, 'store'])->name('user.subscription.store');
    Route::get('/Cabonnement', [UserSubscriptionController::class, 'create'])->name('user.subscription.create');//ajouter offres

    Route::get('/mon-abonnement', [UserSubscriptionController::class, 'show'])->name('user.subscription.show');

});

//paiement

Route::get('/admin/subscriptions', [AdminSubscriptionController::class, 'index'])->name('admin.subscriptions.index');






require __DIR__.'/auth.php';
