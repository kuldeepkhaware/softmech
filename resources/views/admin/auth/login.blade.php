
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Softmech Solutions</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #080d1c;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            padding: 20px;
        }

        .background {
            position: fixed;
            inset: 0;
            overflow: hidden;
            z-index: 0;
            background:
                radial-gradient(circle at 15% 20%, #34217b 0, transparent 35%),
                radial-gradient(circle at 85% 80%, #123c70 0, transparent 35%),
                #080d1c;
        }

        .orb {
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            filter: blur(100px);
            opacity: .25;
            background: #7954ff;
            animation: float 9s ease-in-out infinite alternate;
        }

        .orb.one {
            top: -120px;
            left: -100px;
        }

        .orb.two {
            right: -100px;
            bottom: -120px;
            background: #00b8e8;
            animation-delay: 2s;
        }

        @keyframes float {
            from { transform: translate(0, 0); }
            to { transform: translate(60px, 50px); }
        }

        .login-wrapper {
            width: 100%;
            max-width: 460px;
            position: relative;
            z-index: 2;
        }

        .login-card {
            padding: 45px 40px;
            background: rgba(18, 25, 48, .78);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 24px;
            backdrop-filter: blur(22px);
            box-shadow: 0 25px 80px rgba(0,0,0,.4);
        }

        .brand {
            text-align: center;
            margin-bottom: 35px;
        }

        .brand-logo {
            width: 260px;
            max-width: 100%;
            height: 65px;
            object-fit: contain;
            margin-bottom: 17px;
        }

        .brand p {
            margin-top: 9px;
            color: #9ba8c3;
            font-size: 13px;
        }

        .welcome {
            margin-bottom: 27px;
        }

        .welcome h2 {
            font-size: 23px;
            margin-bottom: 8px;
        }

        .welcome p {
            font-size: 13px;
            color: #96a2bb;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            font-size: 13px;
            color: #d6dcef;
            font-weight: 600;
        }

        .input-box {
            position: relative;
        }

        .input-box input {
            width: 100%;
            height: 53px;
            padding: 0 48px 0 16px;
            background: rgba(255,255,255,.045);
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 11px;
            outline: none;
            color: #fff;
            font-size: 14px;
            transition: .3s;
        }

        .input-box input:focus {
            border-color: #9276ff;
            box-shadow: 0 0 0 3px rgba(146,118,255,.12);
        }

        .input-box input::placeholder {
            color: #74809a;
        }

        .input-icon {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #8995b0;
            font-size: 17px;
            pointer-events: none;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: #a5b0ca;
            cursor: pointer;
            font-size: 12px;
        }

        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 5px 0 25px;
            font-size: 12px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #aab5cc;
        }

        .remember input {
            accent-color: #9276ff;
        }

        .forgot {
            color: #a891ff;
            text-decoration: none;
        }

        .forgot:hover {
            color: #fff;
        }

        .login-btn {
            width: 100%;
            height: 54px;
            border: none;
            border-radius: 11px;
            color: white;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            background: linear-gradient(110deg, #7656f5, #4389ff);
            box-shadow: 0 9px 25px rgba(105,90,255,.25);
            transition: .3s;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 13px 30px rgba(105,90,255,.4);
        }

        .login-btn:disabled {
            opacity: .65;
            cursor: not-allowed;
            transform: none;
        }

        .error-message {
            display: block;
            color: #ff8585;
            font-size: 11px;
            margin-top: 7px;
        }

        .alert-error {
            padding: 12px 14px;
            margin-bottom: 20px;
            border: 1px solid rgba(255,100,100,.3);
            border-radius: 9px;
            background: rgba(255,80,80,.09);
            color: #ffaaaa;
            font-size: 12px;
        }

        .security {
            text-align: center;
            color: #8490aa;
            font-size: 11px;
            margin-top: 27px;
        }

        .security span {
            color: #65d6a2;
        }

        .footer {
            text-align: center;
            color: #74809a;
            font-size: 11px;
            margin-top: 23px;
        }

        @media(max-width: 480px) {
            .login-card {
                padding: 35px 23px;
            }

            .brand-logo {
                width: 230px;
            }

            .options {
                gap: 10px;
            }
        }
    </style>
</head>

<body>

<div class="background">
    <div class="orb one"></div>
    <div class="orb two"></div>
</div>

<div class="login-wrapper">

    <div class="login-card">

        <!-- BRAND LOGO -->
        <div class="brand">

            <img
                src="{{ asset('assets/images/logo/logo-new-white.png') }}"
                alt="Softmech India Pvt. Ltd."
                class="brand-logo"
            >

            <p>Intelligent Digital Management System</p>

        </div>

        <!-- WELCOME -->
        <div class="welcome">
            <h2>Welcome Back!</h2>
            <p>Sign in to access your admin dashboard.</p>
        </div>

        <!-- SESSION ERROR -->
        @if(session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        <!-- LOGIN FORM -->
        <form
            method="POST"
            action="{{ route('admin.login.submit') }}"
        >

            @csrf

            <!-- EMAIL -->
            <div class="form-group">

                <label for="email">Email Address</label>

                <div class="input-box">

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="admin@softmechsolutions.com"
                        autocomplete="username"
                        required
                        autofocus
                    >

                    <span class="input-icon">✉</span>

                </div>

                @error('email')
                    <small class="error-message">
                        {{ $message }}
                    </small>
                @enderror

            </div>

            <!-- PASSWORD -->
            <div class="form-group">

                <label for="password">Password</label>

                <div class="input-box">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        id="passwordToggle"
                        onclick="togglePassword()"
                    >
                        SHOW
                    </button>

                </div>

                @error('password')
                    <small class="error-message">
                        {{ $message }}
                    </small>
                @enderror

            </div>

            <!-- OPTIONS -->
            <div class="options">

                <label class="remember">

                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                    >

                    Remember me

                </label>

                <a href="#" class="forgot">
                    Forgot Password?
                </a>

            </div>

            <!-- SUBMIT -->
            <button
                type="submit"
                class="login-btn"
                id="loginButton"
            >
                Sign In to Dashboard →
            </button>

        </form>

        <!-- SECURITY -->
        <div class="security">
            <span>●</span> Secure Admin Access
        </div>

    </div>

    <!-- FOOTER -->
    <div class="footer">
        © 2027 Softmech India Pvt. Ltd. All Rights Reserved.
    </div>

</div>

<script>

    // SHOW / HIDE PASSWORD
    function togglePassword() {

        const password = document.getElementById('password');
        const button = document.getElementById('passwordToggle');

        if (password.type === 'password') {

            password.type = 'text';
            button.textContent = 'HIDE';

        } else {

            password.type = 'password';
            button.textContent = 'SHOW';

        }

    }

    // LOADING STATE
    document.querySelector('form').addEventListener('submit', function() {

        const button = document.getElementById('loginButton');

        button.disabled = true;
        button.textContent = 'Signing In...';

    });

</script>

</body>
</html>
