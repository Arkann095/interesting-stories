<x-layout :title="$story->title">
    
    <article class="story-full">
        
        <div class="story-full__header">
            <h1 class="story-full__title">{{ $story->title }}</h1>
            
            <div class="story-full__meta">
                <span class="story-full__author">👤 {{ $story->user->name }}</span>
                <span>•</span>
                <span class="story-full__date">📅 {{ $story->created_at->format('d.m.Y') }}</span>
            </div>
            
            <div class="story-full__tags">
                @foreach($story->tags as $tag)
                    <a href="/tags/{{ $tag->slug }}" class="tag">#{{ $tag->name }}</a>
                @endforeach
            </div>
        </div>

        <div class="story-full__content">
            {!! nl2br(e($story->content)) !!}
        </div>

        <div class="story-full__back">
            @auth
                @if(auth()->user()->is_moderator)
                    <a href="/admin" class="button button--secondary">← Назад к модерации</a>
                @else
                    <a href="/" class="button button--secondary">← Назад к историям</a>
                @endif
            @else
                <a href="/" class="button button--secondary">← Назад к историям</a>
            @endauth
        </div>
    </article>

</x-layout>