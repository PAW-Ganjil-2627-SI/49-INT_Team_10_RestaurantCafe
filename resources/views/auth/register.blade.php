
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Restaurant & Cafe</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="navbar">
        <h2>Restaurant & Cafe System</h2>
    </div>

    <div class="login-container">
        <div class="title">
            <h1>Register</h1>
            <p>Create an account to access Restaurant & Cafe System.</p>
        </div>

        <div class="card">
            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <p style="color: red;">
                        {{ $error }}
                    </p>
                @endforeach
            @endif

            <form method="POST" action="{{ route('register.store') }}">
                @csrf

                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name"
                           value="{{ old('name') }}"
                           placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="Enter your email" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password"
                           placeholder="Enter your password"
                           minlength="8" required>
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation"
                           placeholder="Confirm your password" required>
                </div>

                <div class="button-area">
                    <button type="submit" class="btn-save">
                        Register
                    </button>
                </div>
            </form>

            <p class="auth-link">
                Already have an account?
                <a href="{{ route('login') }}">Login</a>
            </p>
        </div>
    </div>

    <div class="footer">
        Restaurant & Cafe Information System
    </div>
</body>
</html>
