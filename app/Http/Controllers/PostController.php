<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Получение всех статей с сортировкой
     */
    public function getAll($order = 'date', $dir = 'desc')
    {
        // Разрешённые поля для сортировки
        $allowedOrders = ['id', 'title', 'date'];
        if (!in_array($order, $allowedOrders)) {
            $order = 'date';
        }
        
        // Направление сортировки
        $dir = strtolower($dir) === 'asc' ? 'asc' : 'desc';
        
        // Получаем посты с сортировкой через Eloquent
        $posts = Post::orderBy($order, $dir)->get();
        
        // Передаём в представление
        return view('posts.all', [
            'posts' => $posts,
            'currentOrder' => $order,
            'currentDir' => $dir
        ]);
    }

    /**
     * Получение одной статьи по ID
     */
    public function getOne($id)
    {
        // findOrFail автоматически выбрасывает 404, если запись не найдена
        $post = Post::findOrFail($id);
        
        return view('posts.one', ['post' => $post]);
    }
}