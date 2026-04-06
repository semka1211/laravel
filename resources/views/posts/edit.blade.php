<x-layout>
    <h1>Редактировать статью #{{ $post->id }}</h1>
    
    @if ($errors->any())
        <div style="color: red; margin: 10px 0;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="{{ route('posts.edit', ['id' => $post->id]) }}" method="POST">
        @csrf
        <p>
            <label>Заголовок:<br>
            <input type="text" name="title" value="{{ old('title', $post->title) }}" required style="width: 100%; max-width: 500px;"></label>
        </p>
        <p>
            <label>Краткое описание:<br>
            <input type="text" name="desc" value="{{ old('desc', $post->desc) }}" required style="width: 100%; max-width: 500px;"></label>
        </p>
        <p>
            <label>Дата публикации:<br>
            <input type="datetime-local" name="date" value="{{ old('date', $post->date ? $post->date->format('Y-m-d\TH:i') : date('Y-m-d\TH:i')) }}" required></label>
        </p>
        <p>
            <label>Текст статьи:<br>
            <textarea name="text" rows="10" required style="width: 100%; max-width: 600px;">{{ old('text', $post->text) }}</textarea></label>
        </p>
        <p>
            <button type="submit" name="submit">Обновить статью</button>
            <a href="{{ route('posts.all') }}">Отмена</a>
        </p>
    </form>
</x-layout>