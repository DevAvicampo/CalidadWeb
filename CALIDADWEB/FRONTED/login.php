<?php
session_start();

// Cerrar sesión (botón "CERRAR SESION" del menú -> login.php?cerrar_sesion)
if (isset($_GET['cerrar_sesion'])) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}

// Error de un intento de ingreso anterior (lo deja validarusuario.php)
$login_error = isset($_SESSION['login_error']) ? $_SESSION['login_error'] : '';
$login_campo = isset($_SESSION['login_campo']) ? $_SESSION['login_campo'] : '';
$login_user  = isset($_SESSION['login_user'])  ? $_SESSION['login_user']  : '';
unset($_SESSION['login_error'], $_SESSION['login_campo'], $_SESSION['login_user']);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="./img/avicampo.png">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

    <!-- Boxicons -->
    <link href='https://unpkg.com/boxicons@2.1.1/css/boxicons.min.css' rel='stylesheet'>

    <link rel="stylesheet" href="./CSS/Style_login.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <title>LOGIN CALIDAD | AVICAMPO</title>
</head>

<body>

    <!-- FONDO: BLOBS DE COLORES -->
    <div class="bg-blobs">
        <div class="blob blob--rojo"></div>
        <div class="blob blob--verde"></div>
        <div class="blob blob--amarillo"></div>
        <div class="blob blob--rojo2"></div>
    </div>

    <!-- PARTÍCULAS DECORATIVAS (HOJAS/PLUMAS CON ICONOS) -->
    <div class="particulas">
     
        <span class="particula">🐓</span>
        
    </div>

    <!-- CONTENEDOR PRINCIPAL -->
    <div class="contenedor-login">
        <div class="tarjeta-login">

            <!-- LOGO -->
            <div class="contenedor-logo">
                <div class="circulo-logo">
                    <img src="./img/avicampo.png" alt="AVICAMPO Logo" />
                </div>
                <h1 class="titulo-login">
                    <span>AVICAMPO</span>
                </h1>
                <p class="subtitulo-login">Control de Calidad</p>
            </div>

            <!-- FORMULARIO -->
            <form class="form-login" action="../BACKEND/controllers/validarusuario.php" method="POST" id="formLogin">

                    <!-- MENSAJE DE ERROR (usuario / contraseña incorrectos) -->
                    <?php if ($login_error !== ''): ?>
                    <div class="alerta-login" role="alert">
                        <i class='bx bx-error-circle'></i>
                        <span><?php echo htmlspecialchars($login_error); ?></span>
                    </div>
                    <?php endif; ?>

                    <!-- USUARIO -->
                    <div class="grupo-input<?php echo in_array($login_campo, ['user', 'ambos'], true) ? ' con-error' : ''; ?>">
                        <i class='bx bx-user icono-input'></i>
                        <input type="text" required autocomplete="off" name="user"
                        id="login" placeholder="NOMBRE DE USUARIO"
                        value="<?php echo htmlspecialchars($login_user); ?>"
                        <?php echo ($login_campo === 'user' || $login_campo === '') ? 'autofocus' : ''; ?>>
                    </div>

                    <!-- CONTRASEÑA -->
                    <div class="grupo-input<?php echo in_array($login_campo, ['password', 'ambos'], true) ? ' con-error' : ''; ?>">
                        <i class='bx bx-lock-alt icono-input'></i>
                        <input type="password" required name="password"
                        id="password" placeholder="CONTRASEÑA"
                        <?php echo in_array($login_campo, ['password', 'ambos'], true) ? 'autofocus' : ''; ?>>
                        <button type="button" class="toggle-password" id="togglePassword" aria-label="Mostrar contraseña">
                            <i class='bx bx-show'></i>
                        </button>
                    </div>

                <!-- BOTÓN -->
                <button type="submit" class="btn-ingresar">
                    <i class='bx bx-log-in' style="vertical-align: middle; margin-right: 6px;"></i> INGRESAR
                </button>
            </form>

        <!-- PIE -->
        <div class="pie-login">
            AVICAMPO <span class="puntitos"></span><span class="puntitos"></span><span class="puntitos"></span> Sistema de Calidad &copy; 2026
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p"
crossorigin="anonymous">
</script>

<!-- SCRIPT: MOSTRAR/OCULTAR CONTRASEÑA -->
<script>
    (function() {
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const icon = toggleBtn.querySelector('i');

        toggleBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            icon.className = isPassword ? 'bx bx-hide' : 'bx bx-show';
            toggleBtn.style.color = isPassword ? '#E53935' : '#bbb';
        });

        // Pequeña validación visual: si el usuario escribe letras en campo numérico, lo limpia
        const userInput = document.getElementById('login');
        userInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^a-zA-Z0-9]/g, '');
        });

        // Al volver a escribir, se quita el resaltado rojo del campo con error
        document.querySelectorAll('.grupo-input input').forEach(function(input) {
            input.addEventListener('input', function() {
                this.closest('.grupo-input').classList.remove('con-error');
            });
        });
    })();
</script>

</body>
</html>