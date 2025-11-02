<?php
// Verificar si se ha enviado un nombre por POST
if (isset($_POST['nombre'])) {
    $nombreArchivo = $_POST['nombre'];

    // Ruta del archivo titulo.txt
    $rutaArchivo = 'titulo.txt';

    // Intentar abrir el archivo en modo escritura
    $archivo = fopen($rutaArchivo, 'w');

    if ($archivo) {
        // Escribir el nombre del archivo en el archivo titulo.txt
        fwrite($archivo, $nombreArchivo);

        // Cerrar el archivo
        fclose($archivo);

        // Responder con un mensaje de éxito
        echo "Nombre guardado exitosamente en titulo.txt";
    } else {
        // Responder con un mensaje de error si no se puede abrir el archivo
        echo "Error al abrir el archivo titulo.txt para escritura";
    }
} else {
    // Responder con un mensaje de error si no se ha enviado un nombre por POST
    echo "No se ha proporcionado un nombre de archivo";
}
?>
