<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Вход | Kinotower</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600&family=Nunito+Sans:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="{{ asset('css/kinotower.css') }}">
</head>
<body>
<main class="kt-login">
    <div class="kt-login-box">
        <div class="kt-brand">
            <img src="{{ asset('img/3d-glasses.svg') }}" alt="" class="kt-glasses">
            <span class="brand-text">Kinotower</span>
        </div>

        <div class="card">
            <div class="card-body">
                <h1><img src="{{ asset('img/clapper.png') }}" alt="">Панель администратора</h1>

                <form action="{{ route('admin.login.submit') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               autocomplete="username" required autofocus>
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Пароль</label>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               autocomplete="current-password" required>
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <label class="kt-check">
                        <input type="checkbox" name="remember"> Запомнить меня на этом компьютере
                    </label>

                    <button type="submit" class="btn btn-primary">Войти</button>
                </form>
            </div>
        </div>
        <p class="kt-credits">@include('admin.partials.credits')</p>
    </div>
</main>
</body>
</html>
