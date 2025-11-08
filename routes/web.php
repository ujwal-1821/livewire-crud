<?php

use App\Livewire\PostsCrud;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
// Route::get('/posts', function(){
//     return view('welcome');
// });