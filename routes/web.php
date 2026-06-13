<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\CalculateController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AboutPageController;
use App\Http\Controllers\Utils;
use App\Http\Controllers\FormController;
use App\Http\Controllers\PostController;

Route::get('home', function () {
    return "HOME PAGE";
});

// --- User Group ---
Route::group(['prefix' => 'user'], function () {
    Route::get('{id}/{name}/{age}', [UserController::class, 'userInputParameter'])->name('userDisplay');

    Route::get('/edit/{id}/{name}/{age}', function ($id, $name, $age) {
        return "<a href='".route('userDisplay', [$id, $name, $age])."'> Click here to know your details</a>";
    });
});

Route::get('delete', [UserController::class, 'deletion']);

// --- About Group ---
Route::group(['prefix' => 'about'], function () {
    Route::get('/about/{year}/{school}/{mission}', [AboutPageController::class, 'userLabel'])->name('aboutLabel');

    Route::get('/info/{year}/{school}/{mission}', function ($year, $school, $mission) {
        return "<a href='".route('aboutLabel', [$year, $school, $mission])."'> Click here to know about me</a>";
    });

    // Fixed: changed 'Aboutpage' to 'aboutPage' to match Controller
    Route::get('page', [AboutPageController::class, 'aboutPage'])->name('about');
});

// --- Calculate Group ---
Route::group(['prefix' => 'calculate'], function () {

    // Pointing these to the 'index' method since it handles all math via utils
    Route::get('all/{param1}/{param2}', [CalculateController::class, 'index'])->name('calculate');
    
    Route::get('total/{num1}/{num2}', function ($num1, $num2) {
        return "<a href='".route('calculate', [$num1, $num2])."'> Click here to know Total Sum and Difference</a>";
    });

    Route::get('sum/{num1}/{num2}', function ($num1, $num2) {
        return "<a href='".route('calculate', [$num1, $num2])."'> Click here to know the sum of two numbers</a>";
    });

    Route::get('diff/{num1}/{num2}', function ($num1, $num2) {
        return "<a href='".route('calculate', [$num1, $num2])."'> Click here to know the difference of two numbers</a>";
    });
});

// Default calculation route
Route::get('calculate/{param1}/{param2}', [CalculateController::class, 'index'])->name('calculateIndex');

Route::get('/portfolio', function () {
    return view('portfolio');
});;

// Form Route
Route::get('/form', [FormController::class, 'showForm'])->name('form.show');
Route::post('/form-submit', [FormController::class, 'handleForm'])->name('form.submit');

//Post Route
Route::group(['prefix' => 'posts'], function () {
    Route::get('/', [PostController::class, 'index'])->name('posts.index');
    Route::post('/', [PostController::class, 'post'])->name('post');

    Route::get('edit/{id}', [PostController::class, 'editPost'])->name('post.edit-post');
    Route::post('edit/{id}', [PostController::class, 'editSubmit'])->name('post.edit-submit');

    Route::delete('delete/{id}', [PostController::class, 'deletePost'])->name('post.delete');

    Route::get('search', [PostController::class, 'searchPosts'])->name('post.search'); 
});



Route::fallback(function () {
    //return "NOT FOUND";
    //return redirect()->route('about');
    $imagePath = public_path('images/image1.jpg');
    return response()->file($imagePath);
});

