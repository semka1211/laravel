<x-layout>
    <h1>Удалённые статьи</h1>
    
    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 10px; margin: 10px 0; border-radius: 4px;">
            {{ session('success') }}
        </div>
    @endif
    
    @if($posts->isEmpty())
        <p>Нет удалённых статей.</p>
    @else
        <table border="1" cellpadding="10" style="border-collapse: collapse; width: 100%;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Заголовок</th>
                    <th>Описание</th>
                    <th>Дата удаления</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($posts as $post)
                <tr>
                    <td>{{ $post->id }}</td>
                    <td>{{ $post->title }}</td>
                    <td>{{ $post->desc }}</td>
                    <td>{{ $post->deleted_at ? $post->deleted_at->format('d.m.Y H:i') : '' }}</td>
                    <td>
                        {{-- Задача 27.6: Ссылка на восстановление --}}
                        <form action="{{ route('posts.restore', ['id' => $post->id]) }}" method="POST" style="display:inline;" onsubmit="return confirm('Восстановить статью \'{{ $post->title }}\'?');">
                            @csrf
                            @method('POST')
                            <button type="submit" style="background:#28a745; color:white; border:none; padding:5px 10px; border-radius:3px; cursor:pointer;">♻️ Восстановить</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
    
    <p style="margin-top: 20px;">
        <a href="{{ route('posts.all') }}">← Вернуться к списку статей</a>
    </p>
</x-layout>
