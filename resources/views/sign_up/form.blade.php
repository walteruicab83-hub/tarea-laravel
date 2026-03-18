<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Registro | AdminLTE</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('app2025/plugins/fontawesome-free/css/all.min.css') }}">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="{{ asset('app2025/dist/css/adminlte.min.css') }}">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
</head>

<body class="hold-transition register-page">
<div class="register-box">

    <div class="register-logo">
        <b>Admin</b>LTE
    </div>

    <div class="card">
        <div class="card-body register-card-body">
            <p class="login-box-msg">Crear una nueva cuenta</p>

            <form action="{{ route('signup.register') }}" method="POST">
                @csrf

                <!-- Nombre -->
                <div class="input-group mb-3">
                    <input type="text"
                           name="nombre"
                           class="form-control"
                           placeholder="Nombre completo"
                           value="{{ old('nombre') }}"
                           required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-user"></span>
                        </div>
                    </div>
                </div>

                <!-- Email -->
                <div class="input-group mb-3">
                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="Correo electrónico"
                           value="{{ old('email') }}"
                           required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-envelope"></span>
                        </div>
                    </div>
                </div>
                @error('email')
                    <small class="text-danger d-block mb-2">{{ $message }}</small>
                @enderror

                <!-- Password -->
                <div class="input-group mb-3">
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Contraseña"
                           required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary btn-block">
                            Registrarme
                        </button>
                    </div>
                </div>
            </form>

            <div class="text-center mt-3">
                <a href="{{ route('login') }}">Ya tengo una cuenta</a>
            </div>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="{{ asset('app2025/plugins/jquery/jquery.min.js') }}"></script>
<!-- Bootstrap 4 -->
<script src="{{ asset('app2025/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- AdminLTE -->
<script src="{{ asset('app2025/dist/js/adminlte.min.js') }}"></script>
</body>
</html>
