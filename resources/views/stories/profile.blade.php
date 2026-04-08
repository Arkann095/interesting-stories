<x-layout title="Мои истории">
    
    <div class="page-title">
        <h1 class="page-title__heading">📝 Мои истории</h1>
        <p class="page-title__subheading">Все твои истории, включая те, что на модерации</p>
        <a href="{{ route('stories.create') }}" class="button button--primary">➕ Добавить историю</a>
    </div>

    @if($stories->count() > 0)
        <div class="stories-list">
            @foreach($stories as $story)
                <article class="story-card">
                    <div class="story-card__header">
                        <h2 class="story-card__title">
                            <a href="/stories/{{ $story->id }}">{{ $story->title }}</a>
                        </h2>
                        <div class="story-card__meta">
                            <span>📅 {{ $story->created_at->format('d.m.Y') }}</span>
                            <span>•</span>
                            <span>Статус: 
                                @if($story->status == 'approved')
                                    <span style="color: green;">✅ Одобрена</span>
                                @elseif($story->status == 'pending')
                                    <span style="color: orange;">⏳ На модерации</span>
                                @else
                                    <span style="color: red;">❌ Отклонена</span>
                                @endif
                            </span>
                        </div>
                    </div>

                    <div class="story-card__content">
                        <p>{{ Str::limit(strip_tags($story->content), 200) }}</p>
                    </div>

                    <div class="story-card__footer">
                        <div class="tags-list">
                            @foreach($story->tags as $tag)
                                <a href="/tags/{{ $tag->slug }}" class="tag">#{{ $tag->name }}</a>
                            @endforeach
                        </div>
                        
                        <div style="display: flex; gap: 0.5rem; margin-top: 1rem; flex-wrap: wrap;">
                            @if(strlen(strip_tags($story->content)) > 300 && $story->status === 'approved')
                                <a href="/stories/{{ $story->id }}" class="button button--secondary">👁️ Читать дальше</a>
                            @endif
                            
                            <a href="/stories/{{ $story->id }}/edit" class="button button--primary">✏️ Редактировать</a>
                            
                            <form action="/stories/{{ $story->id }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="button button--danger" onclick="return confirm('Удалить историю?')">🗑️ Удалить</button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{ $stories->links() }}
    @else
        <div class="empty-state">
            <div class="empty-state__icon">📭</div>
            <h3 class="empty-state__title">У вас нет историй</h3>
            <p class="empty-state__text">Добавьте свою первую историю!</p>
            <a href="{{ route('stories.create') }}" class="button button--primary">➕ Добавить историю</a>
        </div>
    @endif

</x-layout>