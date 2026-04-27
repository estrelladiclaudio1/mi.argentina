<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Login miArgentina</title>

  <link rel="stylesheet" href="styles.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>

<div class="container">

  <div class="header">miArgentina</div>

  <div class="form-box">
    <h2>Ingresá a tu cuenta</h2>

    <label>Cuil</label>
    <input type="text" id="cuil">

    <label>Contraseña</label>
    <input type="password" id="contrasena">

    <!-- BOTÓN PRINCIPAL -->
    <button type="button" class="btn-primary" id="login">Ingresar</button>

    <p class="text">¿No tenés cuenta?</p>

    <!-- LINK COMO BOTÓN (ARREGLADO) -->
    <a href="registrarse.php" class="btn-secondary">Creá tu cuenta</a>

  </div>

</div>

<script>
$(document).ready(function () {

  $("#login").click(function () {

    const cuil = $("#cuil").val();
    const contrasena = $("#contrasena").val();

    if (cuil === "" || contrasena === "") {
      alert("Todos los campos son obligatorios.");
      return;

    } else if (isNaN(cuil)) {
      alert("El CUIL debe ser numérico.");
      return;

    } else {

      $.ajax({
        url: "vali_login.php",
        type: "POST",
        data: {
          cuil: cuil,
          contrasena: contrasena
        },
        success: function (respuesta) {

if (respuesta.trim() === "OK") {         
     alert("Login correcto");
            window.location.href = "inicio.php"; 
          } else {
            alert(respuesta);
          }

        }
      });

    }

  });

});
</script>

</body>
</html>