<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Website.base');
});

Route::get('/register', function () {
    return view('Auth.register');
});

Route::get('/login', function () {
    return view('Auth.login');
});

Route::get('/dashboard', function () {
    return view('Dashboard.pages.dashboard.dashboard');
});

Route::get('/students', function () {
    return view('Dashboard.pages.students');
});

Route::get('/parents', function () {
    return view('Dashboard.pages.parents');
});

Route::get('/accounts', function () {
    return view('Dashboard.pages.accounts.accounts');
});
Route::get('/librarian', function () {
    return view('Dashboard.pages.library.librarian');
});
Route::get('/attendance', function () {
    return view('Dashboard.pages.teacher.attendance');
});
Route::get('/admission', function () {
    return view('Dashboard.pages.users.admission');
});
Route::get('/teacher-form', function () {
    return view('Dashboard.pages.users.teacherform');
});
Route::get('/homework', function () {
    return view('Dashboard.pages.students.homework');
});
Route::get('/create-subuser', function () {
    return view('Dashboard.pages.users.createuser');
});
Route::get('/teachers', function () {
    return view('Dashboard.pages.teacher.teachers');
});
Route::get('/assign-homework', function () {
    return view('Dashboard.pages.teacher.assignhomework');
});
Route::get('/exam', function () {
    return view('Dashboard.pages.exam.exam');
});
Route::get('/employee', function () {
    return view('Dashboard.pages.users.employee');
});

Route::get('/settings', function () {
    return view('Dashboard.pages.settings');
});




// optional logout page
Route::get('/logout', function () {
    return redirect('/login');
});
