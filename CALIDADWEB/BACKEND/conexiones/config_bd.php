<?php
/**
 * CONFIGURACIÓN CENTRAL DE LA BASE DE DATOS
 * Todas las conexiones se crean aquí. Los datos de acceso están en credenciales.php.
 */

const BD_CALIDAD  = 'calidad';
const BD_ALMUERZO = 'almuerzo';

function credencialesBD(): array
{
    static $credenciales = null;
    if ($credenciales === null) {
        $archivo = __DIR__ . '/credenciales.php';
        if (!is_file($archivo)) {
            die('Falta el archivo credenciales.php. Copie credenciales.ejemplo.php y complete los datos.');
        }
        $credenciales = require $archivo;
    }
    return $credenciales;
}

function crearPDO(string $bd, array $opciones = []): PDO
{
    $c = credencialesBD();
    return new PDO(
        "mysql:host={$c['servidor']};dbname={$bd};charset=utf8mb4",
        $c['usuario'],
        $c['password'],
        $opciones + [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
}

function crearMysqli(string $bd): mysqli
{
    // Desde PHP 8.1 mysqli lanza una excepción si no puede conectar
    $c = credencialesBD();
    $conexion = new mysqli($c['servidor'], $c['usuario'], $c['password'], $bd);
    $conexion->set_charset('utf8mb4');
    return $conexion;
}

// ---------- Funciones que usan las páginas ----------

// PDO a la base "calidad" (formularios de controller/)
function conectarPDO(): PDO
{
    try {
        return crearPDO(BD_CALIDAD, [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    } catch (PDOException $error) {
        echo 'OCURRIO UN ERROR EN LA CONEXION: ' . $error->getMessage();
        exit;
    }
}

// MySQLi a la base "calidad" (login, páginas HTML y models/)
function conectarMysqli(): mysqli
{
    try {
        return crearMysqli(BD_CALIDAD);
    } catch (mysqli_sql_exception $error) {
        echo 'Falló la conexión: ' . $error->getMessage();
        exit;
    }
}

class Conexion
{
    public static function Conectar()
    {
        try {
            return crearPDO(BD_CALIDAD);
        } catch (Exception $e) {
            die("El error de Conexión es: " . $e->getMessage());
        }
    }
}

// Conexion2 es para el formato de verificación y dotación de BPM
class Conexion2
{
    public static function Conectar()
    {
        try {
            return crearPDO(BD_ALMUERZO);
        } catch (Exception $e) {
            die("El error de Conexión es: " . $e->getMessage());
        }
    }
}
