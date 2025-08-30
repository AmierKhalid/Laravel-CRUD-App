<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\StudentList;
use App\Livewire\StudentForm;
use App\Livewire\StudentDetail;

// Main student listing page
Route::get('/', StudentList::class)->name('home');

// Create new student
Route::get('/create', StudentForm::class)->name('students.create');

// Edit existing student
Route::get('/edit/{id}', StudentForm::class)->name('students.edit');

// View student details
Route::get('/show/{id}', StudentDetail::class)->name('students.show');