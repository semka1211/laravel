<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PostController;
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
Route::get('/users', [UserController::class, 'index']);
Route::get('/task4', [UserController::class, 'task4']);
Route::get('/task5', [UserController::class, 'task5']);
Route::get('/task6', [UserController::class, 'task6']);
Route::get('/task7', [UserController::class, 'task7']);
Route::get('/task8', [UserController::class, 'task8']);
Route::get('/task9', [UserController::class, 'task9']);
Route::get('/task10', [UserController::class, 'task10']);
Route::get('/task11', [UserController::class, 'task11']);
Route::get('/task12', [UserController::class, 'task12']);
Route::get('/task13', [UserController::class, 'task13']);
Route::get('/task14', [UserController::class, 'task14']);
Route::get('/task15', [UserController::class, 'task15']);
Route::get('/task16', [UserController::class, 'task16']);
Route::get('/task17', [UserController::class, 'task17']);
Route::get('/task18', [UserController::class, 'task18']);
Route::get('/task19', [UserController::class, 'task19']);
Route::get('/task20', [UserController::class, 'task20']);
Route::get('/task21', [UserController::class, 'task21']);
Route::get('/task22', [UserController::class, 'task22']);
Route::get('/task23', [UserController::class, 'task23']);
Route::get('/task24', [UserController::class, 'task24']);
Route::get('/task25', [UserController::class, 'task25']);
Route::get('/task26', [UserController::class, 'task26']);
Route::get('/task27', [UserController::class, 'task27']);
Route::get('/task28', [UserController::class, 'task28']);
Route::get('/task29', [UserController::class, 'task29']);
Route::get('/task30', [UserController::class, 'task30']);
Route::get('/task31', [UserController::class, 'task31']);
Route::get('/task32', [UserController::class, 'task32']);
Route::get('/task33', [UserController::class, 'task33']);
Route::get('/task34', [UserController::class, 'task34']);
Route::get('/task35', [UserController::class, 'task35']);
Route::get('/task36', [UserController::class, 'task36']);
Route::get('/task37', [UserController::class, 'task37']);
Route::get('/task38', [UserController::class, 'task38']);
Route::get('/task39', [UserController::class, 'task39']);
Route::get('/task40', [UserController::class, 'task40']);
Route::get('/task41', [UserController::class, 'task41']);
Route::get('/task42', [UserController::class, 'task42']);
Route::get('/task43', [UserController::class, 'task43']);
Route::get('/task44', [UserController::class, 'task44']);
Route::get('/task45', [UserController::class, 'task45']);
Route::get('/task46', [UserController::class, 'task46']);
Route::get('/task47', [UserController::class, 'task47']);
Route::get('/task48', [UserController::class, 'task48']);
Route::get('/task49', [UserController::class, 'task49']);
Route::get('/task50', [UserController::class, 'task50']);
Route::get('/task51', [UserController::class, 'task51']);
Route::get('/task52', [UserController::class, 'task52']);
Route::get('/task53', [UserController::class, 'task53']);
Route::get('/task54', [UserController::class, 'task54']);
Route::get('/task55', [UserController::class, 'task55']);
Route::get('/task57', [UserController::class, 'task57']);
Route::get('/post/all/{order?}/{dir?}', [PostController::class, 'getAll'])
    ->where(['order' => '(id|title|date)', 'dir' => '(asc|desc)'])
    ->name('posts.all');
Route::get('/post/{id}', [PostController::class, 'getOne'])
    ->where('id', '[0-9]+')
    ->name('posts.one');
Route::get('/post/new', [PostController::class, 'newPost'])->name('posts.new');
Route::post('/post/new', [PostController::class, 'store'])->name('posts.store');
Route::match(['get', 'post'], '/post/edit/{id}', [PostController::class, 'editPost'])
    ->where('id', '[0-9]+')
    ->name('posts.edit');
Route::delete('/post/del/{id}', [PostController::class, 'delPost'])
    ->where('id', '[0-9]+')
    ->name('posts.del');
Route::get('/post/deleted', [PostController::class, 'getDeletedPosts'])->name('posts.deleted');
Route::post('/post/restore/{id}', [PostController::class, 'restorePost'])
    ->where('id', '[0-9]+')
    ->name('posts.restore');