<?php
// Configura el manejo de errores
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Ruta de la carpeta principal
$carpetaPrincipal = '../Manuales/carpeta_principal';

// Ruta de la carpeta de respaldo (ahora en el mismo nivel que el index.php)
$carpetaRespaldo = 'Respaldo';

try {
    // Verifica si la carpeta de respaldo existe, si no, la crea
    if (!file_exists($carpetaRespaldo)) {
        mkdir($carpetaRespaldo, 0777, true);
    }

    // Obtiene la fecha y hora actual para distinguir la carpeta de respaldo
    $fechaHoraActual = date('Y-m-d_H-i-s');
    
    // Crea la carpeta adicional con la fecha y hora actual
    $carpetaAdicional = $carpetaRespaldo . '/' . $fechaHoraActual;
    mkdir($carpetaAdicional, 0777, true);

    // Copia los archivos y directorios
    copiarContenido($carpetaPrincipal, $carpetaAdicional);

    // Muestra SweetAlert si todo fue exitoso
    echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>';
    echo '<script>
            Swal.fire({
                icon: "success",
                title: "Respaldo completado",
                text: "Se ha realizado un respaldo con éxito.",
            });
          </script>';
} catch (Exception $e) {
    // Muestra SweetAlert en caso de error
    echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>';
    echo '<script>
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "Se produjo un error durante el respaldo. Por favor, inténtalo de nuevo.",
            });
          </script>';
}

// Restaura el manejo de errores predeterminado al final del script
restore_error_handler();

/**
 * Función para copiar archivos y directorios recursivamente
 *
 * @param string $fuente      Ruta de la carpeta principal
 * @param string $destino     Ruta de la carpeta de respaldo
 */
function copiarContenido($fuente, $destino) {
    $dir = opendir($fuente);

    // Verifica si la carpeta fuente existe
    if (!$dir) {
        throw new Exception("No se pudo abrir la carpeta fuente.");
    }

    // Recorre los archivos y directorios
    while (false !== ($archivo = readdir($dir))) {
        if (($archivo != '.') && ($archivo != '..')) {
            $origen = $fuente . '/' . $archivo;
            $destinoArchivo = $destino . '/' . $archivo;

            // Si es un directorio, crea la carpeta en el destino y copia su contenido
            if (is_dir($origen)) {
                if (!file_exists($destinoArchivo)) {
                    mkdir($destinoArchivo, 0777, true); // Añadido el tercer parámetro para crear directorios recursivamente
                }
                copiarContenido($origen, $destinoArchivo);
            } else {
                // Si es un archivo, copia el archivo al destino
                copy($origen, $destinoArchivo);
            }
        }
    }

    closedir($dir);
}
?>
