<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Students\ShowStudents;
use App\Livewire\Badnotes\ShowBadnotes;
use App\Livewire\Admin\Users\ShowUsers;
use App\Livewire\BadNotes\LastNotes;
use App\Livewire\BadNotes\EvalNotes;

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
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::middleware(['auth:sanctum','verified'])->get('/students',ShowStudents::class)->name('students');

Route::middleware(['auth:sanctum','verified'])->get('/badnotes/{studentid}',ShowBadnotes::class)->name('badnotes');

Route::middleware(['auth:sanctum','verified'])->get('/admin/users',ShowUsers::class)->name('users');

Route::middleware(['auth:sanctum','verified'])->get('/lastnotes',LastNotes::class)->name('lastnotes');

Route::middleware(['auth:sanctum','verified'])->get('/evalnotes',EvalNotes::class)->name('evalnotes');

