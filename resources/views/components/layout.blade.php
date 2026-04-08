<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Интересные истории' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>
<body>

    <header class="header">
        <nav class="header__nav container">
            <a href="/" class="header__logo">
                📚 Интересные истории
            </a>

            <div class="header__actions">
                @auth
                    <span class="header__greeting">
                        👋 Привет, <span class="header__username">{{ auth()->user()->name }}</span>
                    </span>
                    
                    @if(auth()->user()->is_moderator)
                        <a href="/admin" class="button button--admin">
                            🔧 Админка
                        </a>
                    @endif
                    
                    <a href="/profile" class="button button--secondary">
                        📝 Мои истории
                    </a>
                    
                    <form action="/logout" method="POST" class="inline-form">
                        @csrf
                        <button type="submit" class="button button--danger">
                            🚪 Выйти
                        </button>
                    </form>
                @else
                    <a href="/login" class="button button--link">Вход</a>
                    <a href="/register" class="button button--primary">Регистрация</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="main">
        <div class="container">
            {{ $slot }}
        </div>
    </main>

    <footer class="footer">
        <div class="container footer__content">
            © {{ date('Y') }} by Arkan095 
            <p>Интересные истории. Все истории проходят модерацию.</p>
        </div>
    </footer>

</body>
</html>