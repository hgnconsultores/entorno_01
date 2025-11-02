<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["id"])) {
    // Recibir el ID del usuario a eliminar
    $id = $_GET["id"];

    // Actualizar el archivo JSON
    $ruta_json = __DIR__ . '/../../../UandP.json';

    if (file_exists($ruta_json)) {
        $json_data = file_get_contents($ruta_json);
        $usuarios_contraseñas = json_decode($json_data, true);

        foreach ($usuarios_contraseñas as $key => $usuario) {
            if ($usuario["ID"] === $id) {
                // Eliminar el usuario del array
                unset($usuarios_contraseñas[$key]);
                break;
            }
        }

        // Guardar cambios en el archivo JSON
        file_put_contents($ruta_json, json_encode(array_values($usuarios_contraseñas), JSON_PRETTY_PRINT));
    }
}

// Redireccionar a la página principal
header("Location: Tabla_admin_users.php");
exit();
?>
