<?php

use Illuminate\Support\Facades\Route;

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
Route::get('Home',function(){
$userName = "Fares Abu Hatab From Fares Page";
return view('fares',compact('userName'));
});
Route::get('Home2',function(){
$userName = "Fares Abu Hatab From Fares Page";
return view('fares',compact('userName'));
});

Route::get('nav',function(){
    return view('layouts\nav');
});
Route::get('home2',function(){
    return view('home2');
});
Route::get('user',function(){
    return view('user');
});