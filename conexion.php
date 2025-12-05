<?php
// Datos de conexión
$host = "db";          // Docker usa 'db' como nombre del servicio
$user = "root";
$password = "root_password"; // Cambia a la que tengas en docker-compose
$database = "libreria";

// Crear conexión
$con = mysqli_connect($host, $user, $password, $database);

// Verificar conexión
if (!$con) {
    die("<p style='color:red;font-weight:bold;'>Error de conexión: " . mysqli_connect_error() . "</p>");
} else {
    echo "<p style='color:green;font-weight:bold;'>Conexión exitosa a la base de datos</p>";
}
?>
