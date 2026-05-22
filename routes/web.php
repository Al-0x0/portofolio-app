<?php

use Illuminate\Support\Facades\Route;
use App\Models\Project;
use App\Models\Skill;

Route::get('/', function () {
    return view('splash');
});

Route::get('/main', function () {
    $skills = Skill::all();
    $projects = Project::all();
    return view('portfolio', compact('skills', 'projects'));
})->name('portfolio');

Route::get('/view-pdf/{filename}', function ($filename) {
    $path = public_path('documents/' . $filename);
    
    if (!file_exists($path)) {
        abort(404);
    }
    
    return view('pdf-viewer', ['filename' => $filename]);
})->name('view-pdf');
