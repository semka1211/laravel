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
        $allowedOrders = ['id', 'title', 'date'];
        if (!in_array($order, $allowedOrders)) {
            $order = 'date';
        }
        
        $dir = strtolower($dir) === 'asc' ? 'asc' : 'desc';
        $posts = Post::orderBy($order, $dir)->get();
        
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
        $post = Post::findOrFail($id);
        return view('posts.one', ['post' => $post]);
    }

    /**
     * Форма создания новой статьи
     */
    public function newPost()
    {
        return view('posts.new');
    }

    /**
     * Сохранение новой статьи
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'desc' => 'required|max:255',
            'text' => 'required',
            'date' => 'required|date',
        ]);

        Post::create([
            'title' => $validated['title'],
            'desc' => $validated['desc'],
            'text' => $validated['text'],
            'date' => $validated['date'],
        ]);

        return redirect()->route('posts.all')
            ->with('success', "✅ Статья '{$validated['title']}' успешно добавлена!");
    }

    /**
     * Редактирование статьи
     */
    public function editPost(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        if ($request->has('submit')) {
            $validated = $request->validate([
                'title' => 'required|max:255',
                'desc' => 'required|max:255',
                'text' => 'required',
                'date' => 'required|date',
            ]);

            $post->update($validated);

            return redirect()->route('posts.all')
                ->with('success', "✅ Статья #{$post->id} '{$post->title}' обновлена!");
        }

        return view('posts.edit', ['post' => $post]);
    }

    /**
     * Удаление статьи (Задачи 27.1-27.2)
     */
    public function delPost($id)
    {
        $post = Post::findOrFail($id);
        $title = $post->title;
        
        $post->delete();
        
        return redirect()->route('posts.all')
            ->with('success', "🗑 Статья '{$title}' удалена!");
    }

    /**
     * Список мягко удалённых статей (Задача 27.4)
     */
    public function getDeletedPosts()
    {
        $posts = Post::onlyTrashed()->orderBy('deleted_at', 'desc')->get();
        return view('posts.deleted', ['posts' => $posts]);
    }

    /**
     * Восстановление удалённой статьи (Задачи 27.5-27.6)
     */
    public function restorePost($id)
    {
        $post = Post::withTrashed()->findOrFail($id);
        $post->restore();
        
        return redirect()->route('posts.all')
            ->with('success', "✅ Статья '{$post->title}' восстановлена!");
    }
}
