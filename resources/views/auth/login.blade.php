<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin | Rental PS</title>

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0d6efd, #0a58ca);
            min-height: 100vh;
        }
        .login-card {
            border-radius: 16px;
            overflow: hidden;
        }
        .login-left {
            background: #0d6efd;
            color: white;
        }
        .login-left h3 {
            font-weight: 700;
        }
        .form-control {
            border-radius: 10px;
        }
        .btn-login {
            border-radius: 10px;
            font-weight: 600;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card shadow-lg login-card">
                <div class="row g-0">

                    <!-- LEFT -->
                    <div class="col-md-5 login-left d-flex align-items-center">
                        <div class="p-4">
                            <h3>Rental PS</h3>
                            <p class="mt-3">
                                Sistem manajemen rental PlayStation berbasis web
                                untuk admin.
                            </p>
                            <small>© {{ date('Y') }} Rental PS</small>
                        </div>
                    </div>

                    <!-- RIGHT -->
                    <div class="col-md-7 bg-white">
                        <div class="p-5">
                            <h4 class="mb-4 fw-bold">Login Admin</h4>

                            <form method="POST" action="/login">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email"
                                           name="email"
                                           class="form-control"
                                           placeholder="admin@admin.com"
                                           required autofocus>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Password</label>
                                    <input type="password"
                                           name="password"
                                           class="form-control"
                                           placeholder="••••••••"
                                           required>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 btn-login">
                                    Login
                                </button>
                            </form>

                            @if ($errors->any())
                                <div class="alert alert-danger mt-4">
                                    Email atau password salah
                                </div>
                            @endif

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
