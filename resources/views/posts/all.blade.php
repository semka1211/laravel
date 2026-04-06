<x-layout>
    <h1>Список статей</h1>
    
    {{-- Задача 26.6-26.7: Вывод флеш-сообщения --}}
    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 10px; margin: 10px 0; border-radius: 4px;">
            {{ session('success') }}
        </div>
    @endif
    
    <p style="margin-bottom: 20px;">
        <a href="{{ route('posts.new') }}">+ Добавить новую статью</a>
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
                {{-- Задача 26.4: Ссылка на редактирование --}}
                <td>
                    <a href="{{ route('posts.edit', ['id' => $post->id]) }}">✏️ Редактировать</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</x-layout>