<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('task.index'));
Route::get('tasks', [TaskController::class, 'index'])->name('task.index');
Route::get('tasks/create', [TaskController::class, 'create'])->name('task.create');
Route::post('tasks', [TaskController::class, 'store'])->name('task.store');
Route::get('projects/create', [ProjectController::class, 'create'])->name('project.create');
Route::post('projects', [ProjectController::class, 'store'])->name('project.store');
Route::get('tasks/{task}/edit', [TaskController::class, 'edit'])->name('task.edit');
Route::put('tasks/{task}', [TaskController::class, 'update'])->name('task.update');
Route::delete('tasks/{task}', [TaskController::class, 'destroy'])->name('task.destroy');
