<x-layout>
    <h2>Информация о пользователе</h2>
    <p><strong>Имя:</strong> {{ $user->name }}</p>
    <p><strong>Возраст:</strong> {{ $user->age }}</p>
    <p><strong>Email:</strong> {{ $user->email }}</p>
</x-layout>