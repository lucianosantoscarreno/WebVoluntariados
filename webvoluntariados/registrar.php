<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

// Mostrar errores para debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "voluntariados");

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
// Recibir datos del formulario de voluntario
$nombre = $_POST['nombre'];
$voluntariado = $_POST['voluntariado'];
$departamento = $_POST['departamento'];
$contacto = $_POST['contacto'];

// Preparar y ejecutar la consulta de voluntario
$stmt = $conexion->prepare("INSERT INTO voluntarios (nombre, voluntariado, departamento, contacto) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $nombre, $voluntariado, $departamento, $contacto);

if ($stmt->execute()) {
    echo "<h2>¡Registro exitoso!</h2>";
    echo "<a href='index.html'>Volver al inicio</a>";
} else {
    echo "Error al registrar: " . $stmt->error;
}

$stmt->close();
$conexion->close();

} else {
    // Si alguien entra directo por URL
    echo "No se recibió ningún formulario.";
}
?>
