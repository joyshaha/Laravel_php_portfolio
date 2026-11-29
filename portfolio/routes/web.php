<?php

use App\Http\Controllers\Admin\ProjectController;
use App\Models\Project;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // $projects = [
    //     ['name' => 'Project 1', 'description' => 'Description of Project 1'],
    //     ['name' => 'Project 2', 'description' => 'Description of Project 2'],
    //     ['name' => 'Project 3', 'description' => 'Description of Project 3'],
    // ];
    $projects = Project::latest()->get();

    // return view('welcome');
    // return '<h1 class="text-3xl font-bold">Hi, I am Joy.</h1> <p>I am a web developer and designer. Welcome to my portfolio website!</p>';
    return view('home', ['name' => 'Joy', 'profession' => 'web developer and database designer', 'projects' => $projects]);
});

Route::get('/about', function () {
    // return 'About Me: I am a passionate web developer with experience in building responsive and user-friendly websites.';
    return view('about');
});

Route::resource('/admin/projects', ProjectController::class)
    ->except(['show'])
    ->middleware('auth.basic');
