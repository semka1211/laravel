<x-layout>
    <h1>Список статей</h1>
    
    {{-- Флеш-сообщения (удаление, добавление, редактирование) --}}
    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 10px; margin: 10px 0; border-radius: 4px;">
            {{ session('success') }}
        </div>
    @endif
    
    <p style="margin-bottom: 20px;">
        <a href="{{ route('posts.new') }}">+ Добавить новую статью</a>
        @if(class_exists('Illuminate\Database\Eloquent\SoftDeletes') && in_array('Illuminate\Database\Eloquent\SoftDeletes', class_uses(\App\Models\Post::class)))
            | <a href="{{ route('posts.deleted') }}">🗑 Удалённые статьи</a>
        @endif
    </p>
    
    <table border="1" cellpadding="10" style="border-collapse: collapse; width: 100%;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Заголовок</th>
                <th>Описание</th>
                <th>Дата</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($posts as $post)
            <tr>
                <td>{{ $post->id }}</td>
                <td>
                    <a href="{{ route('posts.one', ['id' => $post->id]) }}">
                        {{ $post->title }}
                    </a>
                </td>
                <td>{{ $post->desc }}</td>
                <td>{{ $post->date ? $post->date->format('d.m.Y H:i') : '' }}</td>
                <td>
                    <a href="{{ route('posts.edit', ['id' => $post->id]) }}">✏️ Ред.</a>
                    | 
                    {{-- Задача 27.2: Форма удаления с CSRF-токеном --}}
                    <form action="{{ route('posts.del', ['id' => $post->id]) }}" method="POST" style="display:inline;" onsubmit="return confirm('Удалить статью \'{{ $post->title }}\'?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background:none; border:none; color:red; cursor:pointer; padding:0;">🗑 Удалить</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</x-layout>
