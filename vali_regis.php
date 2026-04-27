<?php
include("conexion.php");

// Obtener datos y limpiar espacios
$cuil = trim($_POST['cuil'] ?? '');
$nombre = trim($_POST['nombre'] ?? '');
$apellido = trim($_POST['apellido'] ?? '');
$sexo = $_POST['sexo'] ?? '';
$fecha_nacimiento = $_POST['fecha_nacimiento'] ?? '';
$pais_residencia = trim($_POST['pais_residencia'] ?? '');
$email = trim($_POST['correo_electronico'] ?? '');
$password_plana = trim($_POST['contrasena'] ?? ''); 

// VALIDACIONES básicas
if (empty($cuil) || empty($nombre) || empty($apellido) || empty($email) || empty($password_plana)) {
    echo "Todos los campos son obligatorios.";
    exit;
}

// 1. Verificar si el cuil ya existe
$sql_check_cuil = "SELECT id FROM usuarios WHERE cuil = ?";
$stmt = $conn->prepare($sql_check_cuil);
$stmt->bind_param("i", $cuil);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    echo "El CUIL ya está registrado.";
    exit;
}

// 2. ENCRIPTAR LA CONTRASEÑA
// Se usa trim() arriba para asegurar que no se hasheen espacios invisibles
$password_encriptada = password_hash($password_plana, PASSWORD_DEFAULT);

// 3. Insertar usuario
$sql = "INSERT INTO usuarios 
(cuil, nombre, apellido, sexo, fecha_nacimiento, pais_residencia, email, password, created_at) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "isssssss",
    $cuil,
    $nombre,
    $apellido,
    $sexo,
    $fecha_nacimiento,
    $pais_residencia,
    $email,
    $password_encriptada
);

if ($stmt->execute()) {
    echo "OK";
} else {
    echo "Error al registrar.";
}

$stmt->close();
$conn->close();
?>