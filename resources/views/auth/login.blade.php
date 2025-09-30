<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Login & Sign Up</title>
    
    <style>
        /* CSS style*/
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
        }

        .container {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.6);
            width: 800px;
            max-width: 100%;
            display: flex;
            overflow: hidden;
            position: relative;
            min-height: 500px;
            transition: all 0.5s ease;
            backdrop-filter: blur(10px);
        }

        .form-container {
            position: absolute;
            top: 0;
            height: 100%;
            transition: all 0.6s ease-in-out;
        }

        .sign-in-container {
            left: 0;
            width: 50%;
            z-index: 2;
        }

        .sign-up-container {
            left: 0;
            width: 50%;
            opacity: 0;
            z-index: 1;
        }

        .container.right-panel-active .sign-up-container {
            transform: translateX(100%);
            opacity: 1;
            z-index: 5;
        }

        .container.right-panel-active .sign-in-container {
            transform: translateX(100%);
            opacity: 0;
        }

        form {
            background: linear-gradient(to bottom right, #eaf5ff, #c2dcf5, #fefefe);
            display: flex;
            flex-direction: column;
            padding: 0 50px;
            height: 100%;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #1a2a4a;
        }

        h1 {
            font-weight: bold;
            margin-bottom: 20px;
            font-size: 28px;
        }

        input {
            background: white;
            border: 1px solid #ccc;
            border-radius: 10px;
            padding: 12px 15px;
            margin: 8px 0;
            width: 100%;
            font-size: 14px;
        }

        input::placeholder {
            color: #888;
        }

        input.error {
            border-color: #ef4444;
        }

        .error-message {
            color: #ef4444;
            font-size: 12px;
            text-align: left;
            width: 100%;
            margin-top: -4px;
            margin-bottom: 8px;
        }

        button {
            border-radius: 20px;
            border: none;
            background: linear-gradient(to right, #4a8de6, #3266a8);
            color: #fff;
            font-size: 14px;
            padding: 12px 45px;
            margin-top: 10px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background: linear-gradient(to right, #3266a8, #4a8de6);
            transform: scale(1.05);
        }

        .ghost {
            background: transparent;
            border: 2px solid #3266a8;
            color: #3266a8;
        }

        .ghost:hover {
            background: #3266a8;
            color: white;
        }

        .overlay-container {
            position: absolute;
            top: 0;
            left: 50%;
            width: 50%;
            height: 100%;
            overflow: hidden;
            transition: transform 0.6s ease-in-out;
            z-index: 100;
        }

        .container.right-panel-active .overlay-container {
            transform: translateX(-100%);
        }

        .overlay {
            background: linear-gradient(to right, #b3d4f4, #a2c7f0);
            background-size: cover;
            color: #fff;
            position: relative;
            left: -100%;
            height: 100%;
            width: 200%;
            transform: translateX(0);
            transition: transform 0.6s ease-in-out;
        }

        .container.right-panel-active .overlay {
            transform: translateX(50%);
        }

        .overlay-panel {
            position: absolute;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            top: 0;
            height: 100%;
            width: 50%;
            padding: 0 40px;
            transition: transform 0.6s ease-in-out;
        }

        .overlay-left {
            transform: translateX(-20%);
        }

        .container.right-panel-active .overlay-left {
            transform: translateX(0);
        }

        .overlay-right {
            right: 0;
            transform: translateX(0);
        }

        .container.right-panel-active .overlay-right {
            transform: translateX(20%);
        }

        .button-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: center;
            margin-top: 20px;
        }

        .button-group button {
            flex: 1 1 auto;
            min-width: 100px;
        }

        .success-message {
            background: #10b981;
            color: white;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }

        .remember-me {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            width: 100%;
            margin: 10px 0;
            color: #1a2a4a;
            font-size: 14px;
        }

        .remember-me input {
            width: auto;
            margin-right: 8px;
        }

        .forgot-password {
            color: #3266a8;
            text-decoration: none;
            font-size: 12px;
            margin-top: 10px;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container" id="container">
        <!-- Sign Up -->
        <div class="form-container sign-up-container">
            <form method="POST" action="{{ route('register') }}">
        @csrf
                <h1>Buat Akun</h1>
                
                @if(session('success'))
                    <div class="success-message">
                        {{ session('success') }}
        </div>
                @endif

                <input type="text" 
                       name="name" 
                       placeholder="Nama Lengkap" 
                       value="{{ old('name') }}"
                       class="{{ $errors->has('name') ? 'error' : '' }}"
                       required />
                @if($errors->has('name'))
                    <div class="error-message">{{ $errors->first('name') }}</div>
                @endif

                <input type="email" 
                       name="email" 
                       placeholder="Email" 
                       value="{{ old('email') }}"
                       class="{{ $errors->has('email') ? 'error' : '' }}"
                       required />
                @if($errors->has('email'))
                    <div class="error-message">{{ $errors->first('email') }}</div>
                @endif

                <input type="password" 
                            name="password"
                       placeholder="Password" 
                       class="{{ $errors->has('password') ? 'error' : '' }}"
                       required />
                @if($errors->has('password'))
                    <div class="error-message">{{ $errors->first('password') }}</div>
                @endif

                <input type="password" 
                       name="password_confirmation" 
                       placeholder="Ulangi Password" 
                       class="{{ $errors->has('password_confirmation') ? 'error' : '' }}"
                       required />
                @if($errors->has('password_confirmation'))
                    <div class="error-message">{{ $errors->first('password_confirmation') }}</div>
                @endif

                <div class="button-group">
                    <button type="submit">Daftar</button>
                    <button type="button" class="ghost" id="signIn">Login</button>
                </div>
            </form>
        </div>

        <!-- Sign In -->
        <div class="form-container sign-in-container">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <h1>Login</h1>

                @if(session('status'))
                    <div class="success-message">
                        {{ session('status') }}
                    </div>
                @endif

                @if($errors->has('email') && !$errors->has('name'))
                    <div class="error-message" style="text-align: center; margin-bottom: 15px;">
                        {{ $errors->first('email') }}
                    </div>
                @endif

                <input type="email" 
                       name="email" 
                       placeholder="Email" 
                       value="{{ old('email') }}"
                       class="{{ $errors->has('email') && !$errors->has('name') ? 'error' : '' }}"
                       required />

                <input type="password" 
                       name="password" 
                       placeholder="Password" 
                       class="{{ $errors->has('password') && !$errors->has('name') ? 'error' : '' }}"
                       required />

                <div class="remember-me">
                    <input type="checkbox" id="remember_me" name="remember">
                    <label for="remember_me">Ingat saya</label>
        </div>

            @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-password">
                        Lupa password?
                </a>
            @endif

                <div class="button-group">
                    <button type="submit">Login</button>
                    <button type="button" class="ghost" id="signUp">Daftar</button>
                </div>
            </form>
        </div>

        <!-- Overlay -->
        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <h1>Halo, Pengguna Baru!</h1>
                    <p>Masukkan data Anda untuk memulai menggunakan AI Chat</p>
                </div>
                <div class="overlay-panel overlay-right">
                    <h1>Selamat Datang Kembali!</h1>
                    <p>Silakan login dengan akun yang sudah terdaftar untuk melanjutkan chat dengan AI</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // script.js
        const container = document.getElementById('container');
        const signUpButton = document.getElementById('signUp');
        const signInButton = document.getElementById('signIn');

        signUpButton.addEventListener('click', () => {
            container.classList.add('right-panel-active');
            window.location.hash = 'register';
        });

        signInButton.addEventListener('click', () => {
            container.classList.remove('right-panel-active');
            window.location.hash = 'login';
        });

        // Auto show register form if there are registration errors
        @if($errors->has('name') || $errors->has('password_confirmation') || (old('name') && $errors->any()))
            container.classList.add('right-panel-active');
        @endif

        // Check URL hash on page load
        if (window.location.hash === '#register') {
            container.classList.add('right-panel-active');
        }
    </script>
</body>
</html>
