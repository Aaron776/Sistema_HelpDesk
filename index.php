<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema Help Desk</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --accent-color: #198754;
        }

        body {
            height: 100vh;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            padding-top: 40px;
            padding-bottom: 40px;
        }

        .login-container {
            max-width: 400px;
            padding: 15px;
            margin: auto;
        }

        .login-card {
            border-radius: 10px;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            background-color: #fff;
            padding: 2rem;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo {
            width: 80px;
            height: 80px;
            background-color: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }

        .logo i {
            font-size: 2.5rem;
            color: white;
        }

        .form-floating {
            margin-bottom: 1rem;
        }

        .btn-login {
            background-color: var(--primary-color);
            border: none;
            padding: 0.75rem;
        }

        .btn-login:hover {
            background-color: #0b5ed7;
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 1.5rem 0;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            border-bottom: 1px solid #dee2e6;
        }

        .divider span {
            padding: 0 1rem;
            color: var(--secondary-color);
            font-size: 0.875rem;
        }

        .footer-links {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.875rem;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-card">
            <div class="logo-container">
                <div class="logo">
                    <i class="fas fa-headset"></i>
                </div>
                <h2>Sistema Help Desk</h2>
                <p class="text-muted">Ingrese sus credenciales para acceder</p>
            </div>

            <form id="frmLogin" method="POST" onsubmit="return loginUsuario();">
                <div class="form-floating">
                    <input type="text" class="form-control" id="floatingInput" name="login" placeholder="Usuario" required>
                    <label for="floatingInput"><i class="fas fa-user me-1"></i> Usuario</label>
                </div>
                <div class="form-floating">
                    <input type="password" class="form-control" id="floatingPassword" name="password" placeholder="Contraseña" required>
                    <label for="floatingPassword"><i class="fas fa-lock me-1"></i> Contraseña</label>
                </div>

                <div class="row mb-3">
                    <div class="col">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="" id="rememberMe">
                            <label class="form-check-label" for="rememberMe">
                                Recordarme
                            </label>
                        </div>
                    </div>
                    <div class="col text-end">
                        <a href="#" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#modalContacto">Contactar con el Administrador</a>
                    </div>
                </div>

                <button class="w-100 btn btn-lg btn-primary btn-login" type="submit">Iniciar Sesión</button>

                <div class="divider">
                    <span>O</span>
                </div>

                <div class="text-center">
                    <p class="mb-2">¿No tiene una cuenta?</p>
                    <a href="#" class="text-decoration-none">Solicitar acceso al sistema</a>
                </div>
            </form>

            <div class="footer-links text-muted">
                <p>&copy; 2023 Sistema Help Desk. Todos los derechos reservados.</p>
                <div>
                    <a href="#" class="text-decoration-none me-2">Términos de uso</a>
                    <a href="#" class="text-decoration-none">Política de privacidad</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="modalContacto" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Contacto</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Si no tienes una credencial llama al Administrador del Sistema (+56 9 1234 5678)
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="public/js/usuarios/login.js"></script>

</body>

</html>