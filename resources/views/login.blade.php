<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Klinik Bhakti Sehat Persada</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        /* BACKGROUND HALAMAN LOGIN */
        body {
            font-family: Arial, sans-serif;

            background:
                linear-gradient(
                    rgba(10, 60, 35, 0.45),
                    rgba(10, 60, 35, 0.45)
                ),
                url("{{ asset('images/latar belakang.jpg') }}");

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;

            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* KOTAK LOGIN */
        .login-container {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 40px 35px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }

        /* LOGO KLINIK */
        .logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo img {
            width: 85px;
            height: 85px;
            object-fit: contain;
        }

        /* JUDUL LOGIN */
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h2 {
            color: #176b45;
            font-size: 23px;
            margin-bottom: 8px;
        }

        .login-header p {
            color: #78847c;
            font-size: 13px;
            line-height: 1.5;
        }

        /* FORM LOGIN */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #34443a;
            font-size: 14px;
            font-weight: bold;
        }

        .form-group input {
            width: 100%;
            padding: 13px;
            border: 1px solid #dce7df;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
        }

        .form-group input:focus {
            border-color: #198754;
            box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.1);
        }

        /* PASSWORD DAN TOMBOL MATA */
        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 48px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            cursor: pointer;
            color: #78847c;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 5px;
        }

        .toggle-password:hover {
            color: #198754;
        }

        .toggle-password svg {
            width: 21px;
            height: 21px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .toggle-password .eye-off {
            display: none;
        }

        /* TOMBOL LOGIN */
        .login-button {
            width: 100%;
            padding: 13px;
            background: #198754;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-button:hover {
            background: #12683e;
        }

        /* PESAN ERROR */
        .error-message {
            background: #fdeaea;
            color: #b42318;
            border: 1px solid #f5c2c2;
            padding: 10px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        /* LINK KEMBALI */
        .back-link {
            text-align: center;
            margin-top: 22px;
        }

        .back-link a {
            color: #198754;
            text-decoration: none;
            font-size: 13px;
        }

        .back-link a:hover {
            text-decoration: underline;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            color: #89948c;
            font-size: 11px;
            margin-top: 28px;
        }

        /* TAMPILAN HP */
        @media (max-width: 480px) {
            .login-container {
                padding: 30px 25px;
            }

            .logo img {
                width: 75px;
                height: 75px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <!-- LOGO KLINIK -->
        <div class="logo">
            <img src="{{ asset('images/logo.jpg') }}"
                 alt="Logo Klinik">
        </div>

        <!-- HEADER LOGIN -->
        <div class="login-header">
            <h2>Login Admin</h2>
            <p>Klinik Bhakti Sehat Persada</p>
            <p>Silakan masuk untuk mengelola website klinik.</p>
        </div>

        <!-- PESAN ERROR -->
        @if ($errors->any())
            <div class="error-message">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- FORM LOGIN -->
        <form method="POST" action="{{ url('/admin/login') }}">
            @csrf

            <!-- USERNAME -->
            <div class="form-group">
                <label for="username">Username</label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Masukkan username"
                    value="{{ old('username') }}"
                    autocomplete="username"
                    required
                >
            </div>

            <!-- PASSWORD -->
            <div class="form-group">
                <label for="password">Password</label>

                <div class="password-wrapper">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                    <!-- TOMBOL LIHAT PASSWORD -->
                    <button
                        type="button"
                        class="toggle-password"
                        id="togglePassword"
                        aria-label="Tampilkan password"
                        aria-pressed="false"
                    >

                        <!-- IKON MATA -->
                        <svg class="eye" viewBox="0 0 24 24">
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>

                        <!-- IKON MATA DICORET -->
                        <svg class="eye-off" viewBox="0 0 24 24">
                            <path d="M3 3l18 18"/>
                            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                            <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a16 16 0 0 1-3.1 3.8"/>
                            <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.3 0 2.5-.3 3.6-.8"/>
                        </svg>

                    </button>
                </div>
            </div>

            <!-- TOMBOL MASUK -->
            <button type="submit" class="login-button">
                Masuk sebagai Admin
            </button>

        </form>

        <!-- KEMBALI KE HALAMAN UTAMA -->
        <div class="back-link">
            <a href="{{ url('/') }}">
                ← Kembali ke Halaman Utama
            </a>
        </div>

        <!-- FOOTER -->
        <div class="footer">
            © 2026 Klinik Bhakti Sehat Persada
        </div>

    </div>

    <!-- JAVASCRIPT LIHAT PASSWORD -->
    <script>
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');

        const eyeIcon = togglePassword.querySelector('.eye');
        const eyeOffIcon = togglePassword.querySelector('.eye-off');

        togglePassword.addEventListener('click', function () {

            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';

            eyeIcon.style.display = isPassword ? 'none' : 'block';
            eyeOffIcon.style.display = isPassword ? 'block' : 'none';

            togglePassword.setAttribute(
                'aria-label',
                isPassword ? 'Sembunyikan password' : 'Tampilkan password'
            );

            togglePassword.setAttribute('aria-pressed', isPassword);
        });
    </script>

</body>
</html>
