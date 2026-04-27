<?php
session_start();

// 👇 PROTECCIÓN (si no hay sesión, vuelve al login)
if (!isset($_SESSION['nombre'])) {
  header("Location: login.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Inicio miArgentina</title>
  <link rel="stylesheet" href="styles.css">
</head>

<body>

<div class="container">

  <div class="header">miArgentina</div>

  <div class="form-box">
    <h2>Bienvenido</h2>

    <p>
      Hola <?php echo $_SESSION['nombre'] . " " . $_SESSION['apellido']; ?> 👋
    </p>

    <a href="logout.php" class="btn-secondary">Cerrar sesión</a>
  </div>

</div>

</body>
</html>