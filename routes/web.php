<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\EmployeeController;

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
Route::get('/test/show', [TestController::class, 'show']);
Route::get('/pages/show/', [PageController::class, 'showOne']);
Route::get('/pages/all/', [PageController::class, 'showAll']);
Route::get('/pages/show/{id}/', [PageController::class, 'showOne'])
->where('id', '[0-9]+'); 
Route::get('/test/sum/{num1}/{num2}/', [TestController::class, 'sum'])
->where(['num1' => '[0-9]+', 'num2' => '[0-9]+']);

Route::get('/employee/{id}/', [EmployeeController::class, 'showOne'])
->where('id', '[0-9]+');
Route::get('/employee/{id}/{field}/', [EmployeeController::class, 'showField'])
->where(['id' => '[0-9]+','field' => 'name|surname|salary']);
Route::get('/blade', [TestController::class, 'showw']);
Route::get('/usesr', [TestController::class, 'showUser']);
Route::get('/person', [TestController::class, 'showPerson']);
Route::get('/t52', [TestController::class, 't52']);
Route::get('/task53', [TestController::class, 'task53']);
Route::get('/day', [TestController::class, 'day']);
Route::get('/season', [TestController::class, 'season']);
Route::get('/age', [TestController::class, 'ageCheck']);
Route::get('/numbers', [TestController::class, 'numbers']);
Route::get('/foreach', [TestController::class, 'foreach']);
Route::get('/seventwo', [TestController::class, 'seventwo']);
Route::get('/sevensix', [TestController::class, 'sevensix']);
Route::get('/sevenseven', [TestController::class, 'sevenseven']);
Route::get('/sevennine', [TestController::class, 'sevennine']);
Route::get('/forelse', [TestController::class, 'forelse']);
Route::get('/for', [TestController::class, 'for']);