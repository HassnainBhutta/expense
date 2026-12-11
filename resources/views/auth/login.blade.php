
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Expense Tracker</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset("css/login-styles.css") }}" rel="stylesheet">
</head>

<body>

<div class="login-container">

    <!-- LEFT ILLUSTRATION PANEL -->

    <div class="illustration-panel">

        <div class="illustration-content">

            <!-- Replace with your generated illustration image -->
            <img
                src="{{ asset("images/login-image.png") }}"
                class="illustration-image"
                alt="Expense Management Illustration"
            >

            <h2>Track Your Expenses Smarter</h2>

            <p>
                Manage your spending, save more and reach
                your financial goals with a smarter way
                to manage your money.
            </p>

            <div class="slider-dots">
                <span class="active"></span>
                <span></span>
            </div>

        </div>

    </div>


    <!-- RIGHT LOGIN PANEL -->

    <div class="login-panel">

        <div class="login-content">

            <div class="brand-logo">
                <i class="bi bi-wallet2"></i>
            </div>

            <div class="login-heading">
                <h1>Hello Again!</h1>
                <p>
                    Welcome back! Please enter your details
                    to access your account.
                </p>
            </div>

            <!-- Success Message -->

            @if (session('success'))
                <div class="alert alert-success small">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Validation Errors -->

            @if ($errors->any())
                <div class="alert alert-danger small">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Login Form -->

            <form method="POST" action="{{ route('login_user') }}">

                @csrf

                <div>
                    <label for="email" class="form-label">
                        Email Address
                    </label>

                    <div class="input-wrapper">
                        <input
                            id="email"
                            name="email"
                            type="email"
                            class="form-control"
                            placeholder="Enter your email"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                        >
                        <i class="bi bi-envelope"></i>
                    </div>
                </div>

                <div>
                    <label for="password" class="form-label">
                        Password
                    </label>

                    <div class="input-wrapper">
                        <input
                            id="password"
                            name="password"
                            type="password"
                            class="form-control"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >
                        <i class="bi bi-lock"></i>
                    </div>
                </div>

                <div class="form-options">

                    <div class="form-check">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            id="remember"
                            name="remember"
                        >
                        <label
                            class="form-check-label"
                            for="remember"
                        >
                            Remember Me
                        </label>
                    </div>

                    <a href="#">Forgot Password?</a>

                </div>

                <button type="submit" class="login-btn">
                    Login
                </button>

            </form>

            <p class="register-text">
                Don't have an account?
                <a href="{{ route('show_register_form') }}">
                    Sign Up
                </a>
            </p>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
