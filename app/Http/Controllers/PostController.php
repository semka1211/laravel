<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{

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

    public function getOne($id)
    {
        $post = Post::findOrFail($id);
        
        return view('posts.one', ['post' => $post]);
    }
    public function newPost()
    {
        return view('posts.new');
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'desc' => 'required|max:255',
            'text' => 'required',
            'date' => 'required|date',
        ]);

        \App\Models\Post::create([
            'title' => $validated['title'],
            'desc' => $validated['desc'],
            'text' => $validated['text'],
            'date' => $validated['date'],
        ]);

        return redirect()->route('posts.all')
            ->with('success', " Статья '{$validated['title']}' успешно добавлена!");
    }

    public function editPost(\Illuminate\Http\Request $request, $id)
    {
        $post = \App\Models\Post::findOrFail($id);

        if ($request->has('submit')) {
            $validated = $request->validate([
                'title' => 'required|max:255',
                'desc' => 'required|max:255',
                'text' => 'required',
                'date' => 'required|date',
            ]);

            $post->update($validated);

            return redirect()->route('posts.all')
                ->with('success', " Статья #{$post->id} '{$post->title}' обновлена!");
        }

        return view('posts.edit', ['post' => $post]);
    }
}