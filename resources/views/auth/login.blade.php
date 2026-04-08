<x-layout title="Вход">
    <div class="auth-form">
        <h1>Вход</h1>
        
        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <div>
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </div>
            
            <div>
                <label>Пароль</label>
                <input type="password" name="password" required>
                @error('password') <div class="error">{{ $message }}</div> @enderror
            </div>
            
            <div>
                <label>
                    <input type="checkbox" name="remember"> Запомнить меня
                </label>
            </div>
            
            <button type="submit">Войти</button>
        </form>
        
        <a href="{{ route('register') }}">Нет аккаунта? Регистрация</a>
    </div>
</x-layout>