<?php

use Illuminate\Support\Facades\Route;
use App\Models\Experience;
use App\Models\Skill;
use App\Models\Project;
use App\Http\Controllers\ProjectController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/blog', function () {
    return view('blog');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/experience', function () {
    $items = Experience::with('user')->orderBy('start_year', 'desc')->get();
    return view('Experience', ['experiences' => $items]);
});

Route::get('/skill', function () {
    $items = Skill::with('projects')->get();
    return view('Skill', ['skills' => $items]);
});


Route::resource('project', ProjectController::class)->only(['index', 'show']);
