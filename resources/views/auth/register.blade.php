<x-layout title="Регистрация">
    <div class="auth-form">
        <h1>Регистрация</h1>
        
        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            <div>
                <label>Имя</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
                @error('name') <div class="error">{{ $message }}</div> @enderror
            </div>
            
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
                <label>Подтверждение пароля</label>
                <input type="password" name="password_confirmation" required>
            </div>
            
            <button type="submit">Зарегистрироваться</button>
        </form>
        
        <a href="{{ route('login') }}">Уже есть аккаунт? Вход</a>
    </div>
</x-layout>