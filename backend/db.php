<?php
// ==============================
// Conexión a la base de datos
// ==============================

// Parámetros de conexión (ajusta si cambias algo en XAMPP)
$host = "localhost";         // Servidor
$user = "root";              // Usuario MySQL (por defecto root en XAMPP)
$pass = "";                  // Contraseña (vacía en XAMPP por defecto)
$db   = "sistema_contable";  // Nombre de la base de datos

// Crear conexión
$conn = new mysqli($host, $user, $pass, $db);

// Verificar conexión
if ($conn->connect_error) {
    die("❌ Error de conexión: " . $conn->connect_error);
}

// Opcional: configurar caracteres para acentos y ñ
$conn->set_charset("utf8");

?>
