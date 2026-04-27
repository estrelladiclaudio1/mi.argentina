<?php
session_start();
include("conexion.php");

$cuil = trim($_POST['cuil'] ?? '');
$contrasena_ingresada = trim($_POST['contrasena'] ?? ''); // Limpiamos espacios aquí también

if (empty($cuil) || empty($contrasena_ingresada)) {
    echo "Todos los campos son obligatorios.";
    exit;
}

// Buscar usuario por CUIL
$sql = "SELECT nombre, apellido, password FROM usuarios WHERE cuil = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $cuil);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $usuario = $result->fetch_assoc();

    // COMPARAR CONTRASEÑA
    // password_verify es sensible a espacios, por eso usamos trim() arriba
    if (password_verify($contrasena_ingresada, $usuario['password'])) {

        // GUARDAR DATOS EN SESIÓN
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['apellido'] = $usuario['apellido'];

        echo "OK";
    } else {
        echo "Contraseña incorrecta.";
    }

} else {
    echo "El usuario no existe.";
}

$stmt->close();
$conn->close();
?>