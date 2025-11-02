<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procesar Registro</title>
    <!-- Agrega la referencia a SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
</head>
<body>

<?php
// Verificar si se recibieron datos del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener datos del formulario
    $nombreUsuario = $_POST["Nombre_de_usuario"];
    $contrasena = $_POST["Contrasena"];
    $rol = $_POST["Rol"];
    $nivelPermiso = $_POST["Nivel_de_Permiso"];

    // Generar un identificador único para el usuario
    $idUsuario = uniqid();

    // Crear un array asociativo con los datos
    $datosUsuario = array(
        "ID" => $idUsuario,
        "Nombre_de_usuario" => $nombreUsuario,
        "Contrasena" => $contrasena,
        "Rol" => $rol,
        "Nivel_de_Permiso" => $nivelPermiso
    );

    // Ruta del archivo JSON, siete carpetas más atrás
    $rutaArchivo = "../../../UandP.json";

    // Verificar si el archivo ya existe
    if (!file_exists($rutaArchivo)) {
        // Crear el archivo con un array vacío si no existe
        file_put_contents($rutaArchivo, json_encode(array()));
    }

    // Obtener los datos actuales del archivo
    $datosActuales = json_decode(file_get_contents($rutaArchivo), true);

    // Agregar los nuevos datos al array existente
    $datosActuales[] = $datosUsuario;

    // Convertir el array a formato JSON
    $datosJSON = json_encode($datosActuales, JSON_PRETTY_PRINT);

    // Guardar los datos en el archivo UandP.json
    file_put_contents($rutaArchivo, $datosJSON);

    // Mensaje para el usuario
    $mensaje = "Registro exitoso. El ID del usuario es: $idUsuario";

    // Llamada a SweetAlert2 para mostrar el modal de éxito
    echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Éxito',
                text: '$mensaje',
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirigir al usuario a la página anterior
                    window.history.back();
                }
            });
          </script>";

} else {
    // Mensaje para el usuario en caso de error
    $mensajeError = "Error en el registro. Inténtalo de nuevo.";

    // Llamada a SweetAlert2 para mostrar el modal de error
    echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: '$mensajeError',
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirigir al usuario a la página anterior
                    window.history.back();
                }
            });
          </script>";
    exit();
}
?>

</body>
</html>
