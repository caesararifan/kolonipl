<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Koloni Coffee</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-image-section"></div>

        <div class="auth-form-section">
            <div class="form-wrapper">
                <h2>LOGIN</h2>

                @if ($errors->any())
                    <div class="error-summary">
                        {{ $errors->first('email') }}
                    </div>
                @endif

                <form action="{{ route('login.store') }}" method="POST">
                    @csrf
                    <div class="input-group">
                        <i class="fas fa-envelope icon"></i>
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    </div>

                    <div class="input-group">
                        <i class="fas fa-lock icon"></i>
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>

                    <button type="submit" class="auth-btn">Login</button>

                    <div class="switch-link">
                        <p>Belum punya akun? <a href="{{ route('register') }}">Register</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>