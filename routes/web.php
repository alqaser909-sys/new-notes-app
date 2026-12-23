<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;
$users = [
    [
        'id' => 15,
        'name' => 'Abdullah',
        'email' => 'abdullah@example.com',
        'phone_number' => '0991111111'
    ],
    [
        'id' => 22,
        'name' => 'Mohammad',
        'email' => 'mohammad@example.com',
        'phone_number' => '0992222222'
    ],
    [
        'id' => 37,
        'name' => 'Ali',
        'email' => 'ali@example.com',
        'phone_number' => '0993333333'
    ],
    [
        'id' => 42,
        'name' => 'Sara',
        'email' => 'sara@example.com',
        'phone_number' => '0995555555'
    ],
];
Route::get('/', function () {
    return view('home');
});
Route::get('/about', function () {
    return 'About Me';
});
Route::get('/contact', function () {
    return 'Contact Page';
});
Route::get('/users', function ()  use ($users) {
    return view('users', compact('users'));
});
Route::get('/user/{id}', function ($id) use ($users) {
    $user = null;
    foreach ($users as $item) {
        if ($item['id'] ===(int) $id) {
            $user = $item;
            break;
        }
    }
    if ($user === null) {
        abort(404);
    }
    return view('user', compact('user'));
});
Route::get('/notes',[NoteController::class,'index'])->name('notes.index');


Route::get('/notes/create',[NoteController::class,'create'])->name('notes.create');


Route::post('/notes',[NoteController::class,'store'])->name('notes.store');


Route::get('/notes/{note}/edit',[NoteController::class,'edit'])->name('notes.edit');

Route::get('/notes/{note}', [NoteController::class, 'show'])->name('notes.show');
Route::put('/notes/{note}',[NoteController::class,'update'])->name('notes.update');


Route::delete('/notes/{note}',[NoteController::class,'destroy'])->name('notes.destroy');

