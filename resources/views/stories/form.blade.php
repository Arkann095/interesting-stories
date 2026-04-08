<x-layout title="{{ $story ? 'Редактировать историю' : 'Добавить историю' }}">
    <div class="page-title">
        <h1 class="page-title__heading">{{ $story ? '✏️ Редактировать историю' : '➕ Новая история' }}</h1>
    </div>

    <form method="POST" action="{{ $story ? route('stories.update', $story) : route('stories.store') }}" class="story-form">
        @csrf
        @if($story)
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="title">Заголовок</label>
            <input type="text" name="title" id="title" value="{{ old('title', $story->title ?? '') }}" required>
            @error('title') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="content">История</label>
            <textarea name="content" id="content" rows="40" cols="120" required>{{ old('content', $story->content ?? '') }}</textarea>
            @error('content') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="tags">Хэш-теги (через запятую)</label>
            <input type="text" name="tags_input" id="tags" value="{{ old('tags_input', $story ? $story->tags->pluck('name')->implode(', ') : '') }}">
            <small>Введите теги через запятую. Будут созданы автоматически.</small>
            @error('tags_input') <div class="error">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="button button--primary">{{ $story ? '💾 Сохранить' : '📤 Отправить' }}</button>
        <a href="{{ route('profile') }}" class="button button--secondary">Отмена</a>
    </form>
</x-layout>