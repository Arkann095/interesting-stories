<x-layout title="#{{ $tag->name }}">
    <h1>#{{ $tag->name }}</h1>
    <a href="/">← Все истории</a>

    @include('stories._list', ['stories' => $stories])
</x-layout>