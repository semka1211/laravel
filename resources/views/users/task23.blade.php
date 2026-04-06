<x-layout>
    <h1>Список имен</h1>
    <ul>
        @foreach($names as $name)
            <li>{{ $name }}</li>
        @endforeach
    </ul>
</x-layout>