<x-layout title="Админ-панель">
    <div class="page-title">
        <h1 class="page-title__heading">🔧 Админ-панель</h1>
        <p class="page-title__subheading">Истории на модерацию ({{ $storyModerate->total() }})</p>
    </div>

    @if($storyModerate->count() > 0)
        <div class="stories-list">
            @foreach($storyModerate as $story)
                <article class="story-card">
                    <div class="story-card__header">
                        <h2 class="story-card__title">
                            <p class="story-card__link">
                                {{ $story->title }}
                            </p>
                        </h2>
                        <div class="story-card__meta">
                            <span class="story-card__meta-item">👤 {{ $story->user->name }}</span>
                            <span>•</span>
                            <span class="story-card__meta-item">📅 {{ $story->created_at->format('d.m.Y') }}</span>
                        </div>
                    </div>

                    <div class="story-card__content">
                        <p class="story-card__excerpt">
                            {{ Str::limit(strip_tags($story->content), 200) }}
                        </p>
                    </div>

                    <div class="story-card__footer">
                        <div class="tags-list">
                            @foreach($story->tags as $tag)
                                <a href="/tags/{{ $tag->slug }}" class="tag">#{{ $tag->name }}</a>
                            @endforeach
                        </div>
                        
                        <div class="admin-actions">
                            <form action="/admin/approve/{{ $story->id }}" method="POST">
                                @csrf
                                <button type="submit" class="button button--primary">✅ Одобрить</button>
                            </form>
                            
                            <form action="/admin/delete/{{ $story->id }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="button button--danger">🗑️ Удалить</button>
                            </form>
                            
                            <a href="/stories/{{ $story->id }}" class="button button--secondary">👁️ Просмотр</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="pagination">
            {{ $storyModerate->links() }}
        </div>
    @else
        <div class="empty-state">
            <div class="empty-state__icon">✅</div>
            <h3 class="empty-state__title">Нет историй на модерации</h3>
            <p class="empty-state__text">Все истории проверены</p>
        </div>
    @endif
</x-layout>