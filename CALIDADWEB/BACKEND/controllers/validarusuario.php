<?php
session_start();
require_once __DIR__ . '/../conexiones/config_bd.php';
$conexion = conectarMysqli();

$LOGIN = '../../FRONTED/login.php';

/**
 * Vuelve al login mostrando un error (sin cambiar de página/estilo).
 */
function volverConError($mensaje, $campo, $usuario = '')
{
    global $LOGIN;
    $_SESSION['login_error'] = $mensaje;   // texto que se muestra
    $_SESSION['login_campo'] = $campo;     // 'user', 'password' o 'ambos' (campos a resaltar)
    $_SESSION['login_user']  = $usuario;   // para no tener que volver a escribir el usuario
    header('Location: ' . $LOGIN);
    exit;
}

if (!isset($_POST['user'], $_POST['password'])) {
    header('Location: ' . $LOGIN);
    exit;
}

$user     = trim($_POST['user']);
$password = $_POST['password'];

if ($user === '' || $password === '') {
    volverConError('Debe ingresar usuario y contraseña.', $user === '' ? 'user' : 'password', $user);
}

// Se busca el usuario y en la misma consulta se compara la contraseña
// (la comparación la hace MySQL, igual que antes).
$stmt = mysqli_prepare(
    $conexion,
    "SELECT *, (CONTRASENA = ?) AS PASS_OK FROM `usuario` WHERE USUARIO = ? LIMIT 1"
);
mysqli_stmt_bind_param($stmt, 'ss', $password, $user);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

// Mismo mensaje si el usuario no existe o la contraseña está mal
// (así no se puede averiguar qué usuarios están registrados).
if (!$row || (int) $row['PASS_OK'] !== 1) {
    volverConError('Usuario o contraseña incorrectos.', 'ambos', $user);
}

$rol = isset($row['ROL_ID']) ? (int) $row['ROL_ID'] : 0;
if ($rol !== 1 && $rol !== 2) {   // 1 = usuario normal, 2 = administrador
    volverConError('El usuario no tiene un rol válido. Contacte al administrador.', 'user', $user);
}

// Login correcto
session_regenerate_id(true);
$_SESSION['iduser']  = $row['NOMBRE'];
$_SESSION['usuario'] = $user;
$_SESSION['rol']     = $rol;
if (isset($row['ID'])) {
    $_SESSION['id_user_db'] = $row['ID'];
}

header('Location: ../../FRONTED/mainJefe.php');
exit;
