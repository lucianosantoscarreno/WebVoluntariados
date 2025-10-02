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
// Recibir datos del formulario de organización
$nombre = $_POST['nombre_org'];
$departamento = $_POST['departamento_org'];
$tipo = $_POST['tipo_org'];
$descripcion = $_POST['descripcion_org'];

// Preparar y ejecutar la consulta de organización
$stmt = $conexion->prepare("INSERT INTO organizacion (nombre, departamento, tipo, descripcion) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $nombre, $departamento, $tipo, $descripcion);

if ($stmt->execute()) {
    echo "<h2>¡ONG registrada exitosamente!</h2>";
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