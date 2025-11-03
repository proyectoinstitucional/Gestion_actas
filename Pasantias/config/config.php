<?php
// Mostrar errores en entorno de desarrollo
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ================================
// 🔧 CONFIGURACIÓN GENERAL
// ================================

// URL base del sistema (AJUSTAR si cambiás el nombre de la carpeta)
define('BASE_URL', 'http://localhost/Pasantias/');

// Ruta absoluta al directorio raíz del proyecto
define('ROOT_PATH', dirname(__DIR__) . '/');

// ================================
// 📁 RUTAS DE ARCHIVOS Y ASSETS
// ================================

// Ruta absoluta en el servidor a la carpeta /includes/
define('INCLUDES_PATH', ROOT_PATH . 'includes/');

// URL pública a /includes/ (para imágenes o CSS globales)
define('INCLUDES_URL', BASE_URL . 'includes/');

// ================================
// 🗄️ CONEXIÓN A LA BASE DE DATOS
// ================================
$servername = "localhost";
$username = "root";
$password = "";
$database = "gestion_actas";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Error de conexión a la base de datos: " . $conn->connect_error);
}
?>
