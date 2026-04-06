<x-layout>
    <article style="max-width: 800px; margin: 0 auto;">
        <h1>{{ $post->title }}</h1>
        
        <p style="color: #666; font-size: 0.9em;">
            Опубликовано: {{ $post->date ? $post->date->format('d.m.Y H:i') : $post->date }}
        </p>
        
        <div style="margin: 20px 0; padding: 15px; background: #f9f9f9; border-left: 4px solid #007bff;">
            <strong>Краткое описание:</strong><br>
            {{ $post->desc ?? $post->description }}
        </div>
        
        <div style="margin-top: 20px;">
            {{ nl2br(e($post->text)) }}
        </div>
        
        <p style="margin-top: 30px;">
            <a href="{{ route('posts.all') }}">← Вернуться к списку статей</a>
        </p>
    </article>
</x-layout>