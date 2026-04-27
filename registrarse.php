<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro miArgentina</title>

  <!-- EL LINK SIEMPRE VA EN EL HEAD -->
  <link rel="stylesheet" href="styles.css">

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>

<form id="formulario">

  <div class="container">

    <div class="header">miArgentina</div>

    <div class="form-box">
      <h2>Crear cuenta</h2>

      <label>Cuil</label>
      <input type="number" id="cuil">

      <label>Nombre</label>
      <input type="text" id="nombre">

      <label>Apellido</label>
      <input type="text" id="apellido">

      <label>Sexo (según tu documento)</label>
      <select id="sexo">
        <option value="">Seleccionar</option>
        <option value="Masculino">Masculino</option>
        <option value="Femenino">Femenino</option>
      </select>
    </div>

    <div class="form-box">
      <label>Fecha de nacimiento</label>
      <input type="date" id="fecha_nacimiento">

      <label>País de residencia</label>
      <input type="text" id="pais_residencia">

      <label>Correo electrónico</label>
      <input type="text" id="correo_electronico">

      <label>Confirmar correo electrónico</label>
      <input type="text" id="confirmar_correo">

      <label>Creá una contraseña</label>
      <input type="password" id="contrasena">

      <button type="button" class="btn-primary enviar">Crear cuenta</button>
    </div>

  </div>

</form>

</body>
<script>
$(document).ready(function () {

  $(".enviar").click(function () {

    const cuil = $("#cuil").val();
    const nombre = $("#nombre").val();
    const apellido = $("#apellido").val();
    const sexo = $("#sexo").val();
    const fecha_nacimiento = $("#fecha_nacimiento").val();
    const pais_residencia = $("#pais_residencia").val();
    const correo_electronico = $("#correo_electronico").val();
    const confirmar_correo = $("#confirmar_correo").val();
    const contrasena = $("#contrasena").val();

    if (
      cuil === "" ||
      nombre === "" ||
      apellido === "" ||
      sexo === "" ||
      fecha_nacimiento === "" ||
      pais_residencia === "" ||
      correo_electronico === "" ||
      confirmar_correo === "" ||
      contrasena === ""
    ) {
      alert("Todos los campos son obligatorios.");
      return;
    }

    if (correo_electronico !== confirmar_correo) {
      alert("Los correos no coinciden.");
      return;
    }

    $.ajax({
      url: "vali_regis.php",
      type: "POST",
      data: {
        cuil,
        nombre,
        apellido,
        sexo,
        fecha_nacimiento,
        pais_residencia,
        correo_electronico,
        contrasena
      },
success: function (respuesta) {

  if (respuesta.trim() === "OK") {
    alert("Registro exitoso");
    window.location.href = "login.php";

  } else {
    alert(respuesta);
  }

}    });

  });

});
</script>
</html>