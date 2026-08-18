<!doctype html>

<html lang="en" class="layout-wide customizer-hide" dir="ltr" data-skin="default" data-bs-theme="light"
    data-assets-path="{{ rtrim(asset('admin_theme/assets'), '/') }}/" data-template="vertical-menu-template">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <title>{{ config('app.name') }} | Login</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/x-icon" href="{{ asset('admin_theme/assets/img/favicon/favicon.ico') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&ampdisplay=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/fonts/iconify-icons.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/libs/node-waves/node-waves.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin_theme/assets/css/demo.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin_theme/assets/vendor/css/pages/page-auth.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin_theme/custom/custom.css') }}" />
    <script src="{{ asset('admin_theme/assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('admin_theme/assets/js/config.js') }}"></script>
</head>

<body>
    <div class="authentication-wrapper authentication-cover">
        <div class="authentication-inner row m-0">
            <div class="d-none d-xl-flex col-xl-8 p-0">
                <div class="auth-cover-bg d-flex justify-content-center align-items-center">
                    <img src="{{ asset('admin_theme/assets/img/illustrations/auth-login-illustration-light.png') }}" alt="auth-login-cover" class="img-fluid my-5 auth-illustration" />
                </div>
            </div>
            <div class="d-flex col-12 col-xl-4 align-items-center authentication-bg p-sm-12 p-6">
                <div class="w-px-400 mx-auto mt-12 pt-5">
                    <div class="mb-4">
                        <img src="{{ asset('admin_theme/assets/img/logo.png') }}" alt="logo" style="max-height: 60px;">
                    </div>
                    <h4 class="mb-1">Welcome to {{ config('app.name') }}!</h4>
                    <p class="mb-6">Please sign-in to your account</p>
                    <form id="login-form" class="mb-6" action="{{ url('admin/verify_login') }}" method="POST">
                        @csrf
                        <div class="mb-3 ajax-msg"></div>
                        <div class="mb-6 ajax-field">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" autofocus autocomplete="username" required />
                            <span class="ajax-error"></span>
                        </div>
                        <div class="mb-6 form-password-toggle ajax-field">
                            <label class="form-label" for="password">Password</label>
                            <div class="input-group input-group-merge">
                                <input type="password" id="password" class="form-control" name="password" placeholder="Password" autocomplete="current-password" required />
                                <span class="input-group-text cursor-pointer" id="password-toggle" role="button" tabindex="0" aria-label="Show password">
                                    <i class="icon-base ti tabler-eye-off" id="password-toggle-icon"></i>
                                </span>
                            </div>
                            <span class="ajax-error"></span>
                        </div>
                        <button type="submit" class="btn btn-primary d-grid w-100 submit-button">Sign in</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const form = document.getElementById('login-form');
            const msgBox = form.querySelector('.ajax-msg');
            const submitBtn = form.querySelector('.submit-button');
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const passwordInput = document.getElementById('password');
            const passwordToggle = document.getElementById('password-toggle');
            const passwordToggleIcon = document.getElementById('password-toggle-icon');

            function showMessage(type, text) {
                msgBox.innerHTML = '<div class="alert alert-' + type + '" role="alert"><span>' + text + '</span></div>';
            }

            function clearFieldErrors() {
                form.querySelectorAll('.ajax-error').forEach(function (el) {
                    el.textContent = '';
                });
                msgBox.innerHTML = '';
            }

            function togglePasswordVisibility() {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                passwordToggleIcon.classList.toggle('tabler-eye-off', !isPassword);
                passwordToggleIcon.classList.toggle('tabler-eye', isPassword);
            }

            passwordToggle.addEventListener('click', togglePasswordVisibility);
            passwordToggle.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    togglePasswordVisibility();
                }
            });

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                clearFieldErrors();

                submitBtn.disabled = true;
                submitBtn.textContent = 'Please wait...';

                const body = new URLSearchParams(new FormData(form));

                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                    },
                    body: body.toString(),
                    credentials: 'same-origin',
                })
                    .then(function (response) {
                        return response.json().then(function (data) {
                            return { ok: response.ok, status: response.status, data: data };
                        }).catch(function () {
                            return { ok: false, status: response.status, data: null };
                        });
                    })
                    .then(function (result) {
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Sign in';

                        const res = result.data || {};

                        if (result.status === 419) {
                            showMessage('danger', 'Session expired. Please refresh the page and try again.');
                            return;
                        }

                        if (result.status === 429) {
                            showMessage('danger', 'Too many attempts. Please wait a minute and try again.');
                            return;
                        }

                        if (!result.ok && !res.status && !res.error && !res.error_array) {
                            showMessage('danger', res.message || 'Unable to sign in. Please try again.');
                            return;
                        }

                        if (res.status == 1 && res.redirect_url) {
                            showMessage('success', res.msg || 'Login successful...');
                            window.setTimeout(function () {
                                window.location.href = res.redirect_url;
                            }, 800);
                            return;
                        }

                        if (res.error) {
                            showMessage('danger', res.error);
                            return;
                        }

                        if (res.error_array && typeof res.error_array === 'object') {
                            let hasFieldError = false;
                            Object.keys(res.error_array).forEach(function (key) {
                                const field = form.querySelector('[name="' + key + '"]');
                                if (field) {
                                    const errorEl = field.closest('.ajax-field').querySelector('.ajax-error');
                                    if (errorEl) {
                                        errorEl.textContent = res.error_array[key];
                                        hasFieldError = true;
                                    }
                                }
                            });
                            if (!hasFieldError) {
                                showMessage('danger', Object.values(res.error_array).join(' '));
                            }
                            return;
                        }

                        showMessage('danger', 'Invalid email or password.');
                    })
                    .catch(function () {
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Sign in';
                        showMessage('danger', 'Network error. Please check your connection and try again.');
                    });
            });
        })();
    </script>
</body>
</html>
