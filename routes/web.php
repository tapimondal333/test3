<?php

use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PublicController;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');
Route::get('/about', [PublicController::class,'about'])->name('about');
Route::get('/courses', [PublicController::class,'courses'])->name('courses');
Route::get('/courses/{course}', [PublicController::class,'coursesShow'])->name('courses.show');
Route::get('/contact', [PublicController::class,'contact'])->name('contact');
Route::post('/contactStore', [PublicController::class,'storeContact'])->name('contacts.store');



Route::middleware(['auth', 'adminauth'])->group(function () {
Route::get('/admin', [AdminController::class,'admin'])->name('admin');
Route::get('/adminCourses', [AdminController::class,'courses'])->name('courses.index');
Route::get('/admin/courses/create', [AdminController::class,'createCourse'])->name('admin.courses.create');
Route::post('/admin/courses/store', [AdminController::class,'storeCourse'])->name('admin.courses.store');
Route::get('/admin/courses/edit/{id}', [AdminController::class,'editCourse'])->name('admin.courses.edit');
Route::post('/admin/courses/update/{id}', [AdminController::class,'updateCourse'])->name('admin.courses.update');
Route::get('/admin/courses/delete/{id}', [AdminController::class,'deleteCourse'])->name('admin.courses.delete');
Route::get('/adminEmployees', [AdminController::class,'employees'])->name('employees.index');
Route::get('/admin/employees/edit/{id}', [AdminController::class,'editEmployee'])->name('admin.employees.edit');
Route::post('/admin/employees/update/{id}', [AdminController::class,'updateEmployee'])->name('admin.employees.update');
Route::get('/admin/employees/delete/{id}', [AdminController::class,'deleteEmployee'])->name('admin.employees.delete');
Route::get('/adminUsers', [AdminController::class,'users'])->name('users.index');
Route::get('/admin/users/edit/{id}', [AdminController::class,'editUser'])->name('user.employees.edit');
Route::post('/admin/users/update/{id}', [AdminController::class,'updateUser'])->name('admin.users.update');
Route::get('/admin/users/delete/{id}', [AdminController::class,'deleteUser'])->name('user.employees.delete');
Route::get('/adminContacts', [AdminController::class,'contacts'])->name('contacts.index');
Route::get('/admin/contacts/delete/{id}', [AdminController::class,'deleteContact'])->name('admin.contacts.delete');
});





require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
