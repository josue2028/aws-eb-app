<?php
// Elastic Beanstalk inyecta estas variables automáticamente cuando le conectas una base de datos.
$host = $_SERVER['RDS_HOSTNAME'] ?? 'localhost';
$user = $_SERVER['RDS_USERNAME'] ?? 'root';
$pass = $_SERVER['RDS_PASSWORD'] ?? '';
$db   = $_SERVER['RDS_DB_NAME'] ?? 'ebdb';

echo "<div style='font-family: Arial, sans-serif; text-align: center; margin-top: 50px;'>";
echo "<h1>¡Hola! Mi aplicativo en Elastic Beanstalk está funcionando 🚀</h1>";

// Intentar conectar a la base de datos
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo "<p style='color: red;'>Aún no hay base de datos conectada o hay un error: " . $conn->connect_error . "</p>";
} else {
    echo "<p style='color: green;'><strong>¡Conexión a la base de datos MySQL Exitosa!</strong></p>";
    echo "<p><strong>Host (Endpoint):</strong> " . $host . "</p>";
    echo "<p><strong>Usuario:</strong> " . $user . "</p>";
    echo "<p><strong>Nombre de la DB:</strong> " . $db . "</p>";
}
echo "</div>";
?>
