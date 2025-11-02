<?php
$directorioBase = 'Users';

session_start(); // Iniciar la sesión

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contraseña'];

    $rutaJson = "Rol/UandP.json";

    // Verificar si existe el archivo JSON
    if (file_exists($rutaJson)) {
        // Leer el archivo JSON y decodificarlo
        $usuariosData = json_decode(file_get_contents($rutaJson), true);

        // Buscar al usuario con el nombre de usuario y contraseña proporcionados
        $userFound = false;
        foreach ($usuariosData as $userData) {
            if ($userData['Nombre_de_usuario'] == $usuario && $userData['Contrasena'] == $contrasena) {
                $userFound = true;
                $rol = $userData['Rol'];

                // Obtener la dirección IP específica del cliente
                $ip = $_SERVER['REMOTE_ADDR'];

                // Verificar si estamos detrás de un proxy
                if (isset($_SERVER['HTTP_X_FORWARDED_FOR']) && filter_var($_SERVER['HTTP_X_FORWARDED_FOR'], FILTER_VALIDATE_IP)) {
                    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
                }

                // Obtener la dirección IP pública del cliente
                $publicIP = file_get_contents('https://api64.ipify.org?format=json');
                $publicIPData = json_decode($publicIP, true);
                $publicIP = $publicIPData['ip'];

                // Guardar la información en el archivo i_lash_p.txt
                $ipLogFile = "i_lash_p.txt";
                $logEntry = "Usuario: $usuario - IP: $ip - IP Pública: $publicIP - Hora: " . date("Y-m-d H:i:s") . "\n";
                file_put_contents($ipLogFile, $logEntry, FILE_APPEND);

                // Obtener el dominio del servidor
                $serverEmailDomain = $_SERVER['SERVER_NAME'];

                // Generar un token único
                $token = bin2hex(random_bytes(32)); // Ajusta la longitud según tus requisitos de seguridad

                // Almacenar la información del usuario y el token en la sesión
                $_SESSION['usuario'] = $usuario;
                $_SESSION['rol'] = $rol;
                $_SESSION['token'] = $token;

                break;
            }
        }

        if ($userFound) {
            // Redirigir según el rol del usuario
            switch ($rol) {
                case 'Administrador':
                    header("Location: Rol/Administrador/Panel_Admin/index.php");
                    exit();
                case 'Auditor':
                    header("Location: Rol/Auditor/Consultor/index.php");
                    exit();
                case 'Consultor':
                    header("Location: Rol/Consultor/Perfil/index.php");
                    exit();
                case 'Editor':
                    header("Location: Rol/Editor/Perfil/index.php");
                    exit();
                default:
                    // Si el rol no se reconoce, buscar la carpeta del rol y abrir cualquier index.php dentro de ella
                    $rolFolder = "Rol/$rol";
                    $subfolders = scandir($rolFolder);
                    foreach ($subfolders as $subfolder) {
                        if ($subfolder != '.' && $subfolder != '..' && is_dir("$rolFolder/$subfolder")) {
                            header("Location: $rolFolder/$subfolder/index.php");
                            exit();
                        }
                    }
            }
        } else {
            echo "Contraseña incorrecta para el usuario: $usuario";
        }
    } else {
        echo "Usuario no encontrado: $usuario";
    }

    // Si no se encuentra coincidencia
    header("Location: error404.php");
    exit();
}
?>
