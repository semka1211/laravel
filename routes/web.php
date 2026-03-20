<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/', function () { 
	return 'главная страница сайта'; 
}); 
Route::get('/posts/', function () { 
	return 'список постов'; }); 	
Route::get('/post/1/', function () { 
	return 'один пост'; }); 

Route::get('/test',function(){
    return '!';
}); 