<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome', [
//         'students' =>['Alice', 'Bob', 'Charlie', 'Diana'],
//         'sitename' => 'Mar Emylan K'
//     ]);
// })->name('home');

Route::get('/', [PageController::class, 'home'])->name('home');


Route::get('/about', [PageController::class,'about'])->name('about');


Route::get('/contact-us', [PageController::class,'contact'])->name('contact');

Route::get('/posts', [PostController::class,'index'])->name('posts.index');

Route::get('/posts/create', [PostController::class,'create'])->name('posts.create');

Route::post('/posts', [PostController::class,'store'])->name('posts.store');

Route::get('/posts/{post}', [PostController::class,'show'])->name('posts.show');

Route::get('/posts/{post}/edit', [PostController::class,'edit'])->name('posts.edit');

Route::post('/posts/{post}', [PostController::class,'update'])->name('posts.update');

Route::delete('/posts/{post}', [PostController::class,'destroy'])->name('posts.destroy');