<x-layout title="Главная">
    <h1>📖 Интересные истории</h1>
    <p>Истории от реальных людей, прошедшие модерацию</p>

    @include('stories._list', ['stories' => $stories])
</x-layout>