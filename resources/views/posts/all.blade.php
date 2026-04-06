<x-layout>
    <h1>Список статей (сортировка: {{ $currentOrder }} {{ $currentDir }})</h1>
    
    <table border="1" cellpadding="10" style="border-collapse: collapse; width: 100%;">
        <thead>
            <tr>
                <th>
                    <a href="{{ route('posts.all', ['order' => 'id', 'dir' => $currentDir === 'asc' ? 'desc' : 'asc']) }}">
                        ID {{ $currentOrder === 'id' ? ($currentDir === 'asc' ? '▲' : '▼') : '' }}
                    </a>
                </th>
                <th>
                    <a href="{{ route('posts.all', ['order' => 'title', 'dir' => $currentDir === 'asc' ? 'desc' : 'asc']) }}">
                        Заголовок {{ $currentOrder === 'title' ? ($currentDir === 'asc' ? '▲' : '▼') : '' }}
                    </a>
                </th>
                <th>
                    <a href="{{ route('posts.all', ['order' => 'date', 'dir' => $currentDir === 'asc' ? 'desc' : 'asc']) }}">
                        Дата {{ $currentOrder === 'date' ? ($currentDir === 'asc' ? '▲' : '▼') : '' }}
                    </a>
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach($posts as $post)
            <tr>
                <td>{{ $post->id }}</td>
                <!-- Задача 25.6: заголовок как ссылка на отдельную статью -->
                <td>
                    <a href="{{ route('posts.one', ['id' => $post->id]) }}">
                        {{ $post->title }}
                    </a>
                </td>
                <td>{{ $post->desc ?? $post->description }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <p style="margin-top: 20px;">
        <a href="{{ route('posts.all') }}">Сбросить сортировку</a>
    </p>
</x-layout>