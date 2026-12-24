<?php
/**
 * SISTEMA CENTRAL DE PERMISOS
 * ---------------------------------------------------------------
 * Los permisos se toman de la columna ROL_ID de la tabla `usuario`
 * (se guarda en $_SESSION['rol'] al iniciar sesión en validarusuario.php).
 *
 *   ROL_ID = 1  -> Usuario normal
 *   ROL_ID = 2  -> Administrador
 *
 * Para dar o quitar permisos de administrador NO hay que tocar código:
 *   UPDATE usuario SET ROL_ID = 2 WHERE USUARIO = '<cedula>';   -- admin
 *   UPDATE usuario SET ROL_ID = 1 WHERE USUARIO = '<cedula>';   -- normal
 * (El usuario debe cerrar sesión y volver a entrar para que aplique.)
 *
 * Uso en cada página:
 *   require_once __DIR__ . '/../../BACKEND/conexiones/permisos.php';
 * Variables disponibles: $usuario_actual, $rol_actual, $es_admin
 */

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!defined('ROL_USUARIO')) define('ROL_USUARIO', 1);
if (!defined('ROL_ADMIN'))   define('ROL_ADMIN', 2);

// Roles que pueden ingresar al sistema
if (!defined('ROLES_VALIDOS')) define('ROLES_VALIDOS', [ROL_USUARIO, ROL_ADMIN]);

$usuario_actual = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
$rol_actual     = isset($_SESSION['rol']) ? (int) $_SESSION['rol'] : 0;
$es_admin       = ($rol_actual === ROL_ADMIN);
