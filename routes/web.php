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
Route::get('/dir/test/',function(){
	return '!!';
});
Route::get('/user/{id}/',function($id){
	return 'user'.$id;
});
Route::get('/userr/{name}/',function($name){
	return 'имя user'.' '.$name;
});
Route::get('/sum/{num1}/{num2}/',function($num1,$num2){
	return $num1+$num2;
});
Route::get('/user/show-{id}/', function ($id) {
    return "User ID: " . $id;
});
Route::get('/usser/{id?}/', function ($id=0) {
    return "User ID: " . $id;
	where(['id' => '[0-9]+']);
});
