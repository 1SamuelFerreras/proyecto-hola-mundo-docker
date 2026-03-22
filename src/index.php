<?php
$host = 'db'; // Nombre del servicio en docker-compose
$user = 'user_admin';
$password = 'password123';
$database = 'mi_base_de_datos';

// Intentar conexión
$conn = new mysqli($host, $user, $password, $database);

echo "<h1>¡Hola Mundo desde Docker!</h1>";

if ($conn->connect_error) {
    echo "<p style='color:red;'>Error de conexión: " . $conn->connect_error . "</p>";
} else {
    echo "<p style='color:green;'>Conexión a MySQL establecida con éxito.</p>";
}
?>