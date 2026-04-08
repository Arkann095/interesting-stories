
@if($stories->count() > 0)
    <div class="stories-list">
        @foreach($stories as $story)
            <article class="story-card">
                <div class="story-card__header">
                    <h2 class="story-card__title">
                        <a href="/stories/{{ $story->id }}">{{ $story->title }}</a>
                    </h2>
                    <div class="story-card__meta">
                        <span>👤 {{ $story->user->name }}</span>
                        <span>•</span>
                        <span>📅 {{ $story->created_at->format('d.m.Y') }}</span>
                    </div>
                </div>

                <div class="story-card__content">
                    <p>{{ Str::limit(strip_tags($story->content), 200) }}</p>
                </div>

                <div class="story-card__footer">
                    <div class="tags-list">
                        @foreach($story->tags as $tag)
                            <a href="/tags/{{ $tag->slug }}">#{{ $tag->name }}</a>
                        @endforeach
                    </div>
                    
                    @if(strlen(strip_tags($story->content)) > 300)
                        <a href="/stories/{{ $story->id }}">Читать дальше →</a>
                    @endif
                </div>
            </article>
        @endforeach
    </div>

    {{ $stories->links() }}
@else
    <p>Нет историй</p>
@endif