<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Todo;
use App\Livewire\About;
use App\Livewire\Contact;

Route::get('/home', Todo::class)->name('home');
Route::get('/about', About::class)->name('about');
Route::get('/contact', Contact::class)->name('contact');

// Sub routes for actions
Route::get('/addtask', Todo::class)->name('addtask');
Route::get('/edittask/{id}', Todo::class)->name('edittask');
Route::get('/deletetask/{id}', Todo::class)->name('deletetask');
