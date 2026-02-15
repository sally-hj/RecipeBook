<?php

use App\Models\Category as Category;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipeController as RecipeController;
use App\Http\Controllers\CategoryController as CategoryController;
use App\Http\Controllers\AuthauController as AuthController;
use App\Http\Controllers\HomeController as HomeController;
use Illuminate\Support\Facades\auth;
use App\Http\Controllers\CookingAdviceController;
use App\Http\Controllers\RecommendedByChefController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/', function () {
    $categories = Category::all(); // Fetch all categories from the database
   /*  dd($categories); */
    return view('home', compact('categories')); // Pass categories to the view
});


Route::get('/about', function () {
    return view('about'); // Loads the about view
})->name('about');
/* Route::get('/categories/{id}', [CategoryController::class, 'show'])->name('categories.show'); */
Route::resource('categories', CategoryController::class);
/* Route::get('categories/create', [CategoryController::class, 'create'])->name('categories.create'); */

//recipes

Route::resource('recipes', RecipeController::class);
/* Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes.index');
Route::get('/recipes/create', [RecipeController::class, 'create'])->name('recipes.create');
Route::post('/recipes/store', [RecipeController::class, 'store'])->name('recipes.store');
Route::get('/recipes/{id}', [RecipeController::class, 'show'])->name('recipes.show');
Route::get('recipes/{recipe}/edit', [RecipeController::class, 'edit'])->name('recipes.edit');
Route::put('recipes/{recipe}', [RecipeController::class, 'update'])->name('recipes.update');
Route::delete('recipes/{recipe}', [RecipeController::class, 'destroy'])->name('recipes.destroy'); */


// Login 
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('logout',[AuthController::class,'logout'])->name('logout');
//home
Route::get('/home', [HomeController::class, 'index'])->name('home');
//advices
Route::get('/advices', [CookingAdviceController::class, 'index'])->name('advices.index');
Route::resource('advices', CookingAdviceController::class);
//recommended by chef 
Route::get('/recommended', [RecommendedByChefController::class, 'index'])->name('recommended.index');
Route::resource('recommended', RecommendedByChefController::class);