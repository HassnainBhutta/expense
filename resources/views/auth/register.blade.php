
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register | Expense Tracker</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset("css/register-styles.css") }}" rel="stylesheet">
</head>

<body>

    <div class="login-container">

        <!-- LEFT ILLUSTRATION PANEL -->

        <div class="illustration-panel">

            <div class="illustration-content">

                <img
                    src="{{ asset('images/login-image.png') }}"
                    class="illustration-image"
                    alt="Expense Management Illustration"
                >

                <h2>Start Managing Your Money</h2>

                <p>
                    Create your account and take control of your
                    expenses. Track spending, manage your budget
                    and build better financial habits.
                </p>

                <div class="slider-dots">
                    <span></span>
                    <span class="active"></span>
                </div>

            </div>

        </div>


        <!-- RIGHT REGISTER PANEL -->

        <div class="login-panel">

            <div class="login-content">

                <div class="brand-logo">
                    <i class="bi bi-wallet2"></i>
                </div>

                <div class="login-heading">
                    <h1>Create Account!</h1>
                    <p>
                        Join us today and start managing
                        your finances smarter.
                    </p>
                </div>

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

                <!-- Register Form -->

                <form method="POST" action="{{ route('register_user') }}">

                    @csrf

                    <!-- Name -->

                    <label for="name" class="form-label">
                        Full Name
                    </label>

                    <div class="input-wrapper">
                        <input
                            id="name"
                            name="name"
                            type="text"
                            class="form-control"
                            placeholder="Enter your full name"
                            value="{{ old('name') }}"
                            maxlength="255"
                            autocomplete="name"
                            required
                        >
                        <i class="bi bi-person"></i>
                    </div>

                    <!-- Email -->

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

                    <!-- Password -->

                    <label for="password" class="form-label">
                        Password
                    </label>

                    <div class="input-wrapper">
                        <input
                            id="password"
                            name="password"
                            type="password"
                            class="form-control"
                            placeholder="Create a password"
                            minlength="8"
                            maxlength="72"
                            autocomplete="new-password"
                            required
                        >
                        <i class="bi bi-lock"></i>
                    </div>

                    <!-- Confirm Password -->

                    <label for="confirmation" class="form-label">
                        Confirm Password
                    </label>

                    <div class="input-wrapper">
                        <input
                            id="confirmation"
                            name="password_confirmation"
                            type="password"
                            class="form-control"
                            placeholder="Confirm your password"
                            autocomplete="new-password"
                            required
                        >
                        <i class="bi bi-shield-lock"></i>
                    </div>

                    <button type="submit" class="login-btn">
                        Create Account
                    </button>

                </form>

                <p class="register-text">
                    Already have an account?
                    <a href="{{ route('show_login_form') }}">
                        Login
                    </a>
                </p>

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
