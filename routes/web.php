<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProjectController;
use App\Models\Project;

Route::get('/', function () {
    $projects = Project::all();
    return view('home', compact('projects'));
})->name('home');
Route::resource('projects', ProjectController::class);
Route::post('/contact', [MessageController::class, 'store'])->name('contact.store');
Route::resource('messages', MessageController::class)->except(['create', 'store']);
