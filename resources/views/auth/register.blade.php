<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Koloni Coffee</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-image-section"></div>

        <div class="auth-form-section">
            <div class="form-wrapper">
                <h2>REGISTER</h2>
                <form action="{{ route('register.store') }}" method="POST">
                    @csrf
                    <div class="input-group">
                        <i class="fas fa-user icon"></i>
                        <label for="name">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')<span class="error-message">{{ $message }}</span>@enderror
                    </div>

                    <div class="input-group">
                        <i class="fas fa-at icon"></i>
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}" required>
                        @error('username')<span class="error-message">{{ $message }}</span>@enderror
                    </div>

                    <div class="input-group">
                        <i class="fas fa-envelope icon"></i>
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')<span class="error-message">{{ $message }}</span>@enderror
                    </div>

                    <div class="input-group">
                        <i class="fas fa-calendar-alt icon"></i>
                        <label for="tanggal_lahir">Tanggal Lahir</label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required>
                        @error('tanggal_lahir')<span class="error-message">{{ $message }}</span>@enderror
                    </div>

                    <div class="input-group">
                        <i class="fas fa-lock icon"></i>
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                        @error('password')<span class="error-message">{{ $message }}</span>@enderror
                    </div>

                    <div class="input-group">
                        <i class="fas fa-lock icon"></i>
                        <label for="password_confirmation">Konfirmasi Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required>
                    </div>

                    <button type="submit" class="auth-btn">Register</button>

                    <div class="switch-link">
                        <p>Sudah punya akun? <a href="">Login</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>