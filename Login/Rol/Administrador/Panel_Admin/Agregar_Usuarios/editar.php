<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Recibir datos del formulario de edición
    $id = $_POST["id"];
    $nombreUsuario = $_POST["nombreUsuario"];
    $contrasena = $_POST["contrasena"];
    $rol = $_POST["rol"];
    $nivelPermiso = $_POST["nivelPermiso"];

    // Actualizar el archivo JSON
    $ruta_json = dirname(__FILE__) . '/../../../UandP.json';

    if (file_exists($ruta_json)) {
        $json_data = file_get_contents($ruta_json);
        $usuarios_contraseñas = json_decode($json_data, true);

        foreach ($usuarios_contraseñas as &$usuario) {
            if ($usuario["ID"] === $id) {
                $usuario["Nombre_de_usuario"] = $nombreUsuario;
                $usuario["Contrasena"] = $contrasena;
                $usuario["Rol"] = $rol;
                $usuario["Nivel_de_Permiso"] = $nivelPermiso;
                break;
            }
        }

        // Guardar cambios en el archivo JSON
        file_put_contents($ruta_json, json_encode($usuarios_contraseñas, JSON_PRETTY_PRINT));
    }

    // Redireccionar a la página principal
    header("Location: Tabla_admin_users.php");
    exit();
} else {
    // Mostrar formulario de edición si se proporciona un ID en la URL
    if (isset($_GET["id"])) {
        $id = $_GET["id"];

        // Obtener datos del usuario
        $ruta_json = dirname(__FILE__) . '/../../../UandP.json';

        if (file_exists($ruta_json)) {
            $json_data = file_get_contents($ruta_json);
            $usuarios_contraseñas = json_decode($json_data, true);

            foreach ($usuarios_contraseñas as $usuario) {
                if ($usuario["ID"] === $id) {
                    $nombreUsuario = $usuario["Nombre_de_usuario"];
                    $contrasena = $usuario["Contrasena"];
                    $rol = $usuario["Rol"];
                    $nivelPermiso = $usuario["Nivel_de_Permiso"];
                    break;
                }
            }
        }
    } else {
        // Redireccionar a la página principal si no se proporciona un ID
        header("Location: Tabla_admin_users.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <title>Editar Usuario</title>
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Editar Usuario</h2>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <div class="form-group">
                <label for="nombreUsuario">Nombre de Usuario:</label>
                <input type="text" class="form-control" id="nombreUsuario" name="nombreUsuario" value="<?php echo $nombreUsuario; ?>" required>
            </div>
            <div class="form-group">
                <label for="contrasena">Contraseña:</label>
                <input type="password" class="form-control" id="contrasena" name="contrasena" value="<?php echo $contrasena; ?>" required>
            </div>
            <div class="form-group">
                <label for="rol">Rol:</label>
                <input type="text" class="form-control" id="rol" name="rol" value="<?php echo $rol; ?>" required>
            </div>
            <div class="form-group">
                <label for="nivelPermiso">Nivel de Permiso:</label>
                <input type="text" class="form-control" id="nivelPermiso" name="nivelPermiso" value="<?php echo $nivelPermiso; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
            <a href="Tabla_admin_users.php" class="btn btn-secondary">Volver</a>
        </form>
    </div>
</body>
</html>
