<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verifica si se ha enviado un archivo y si no hay errores en la carga
    if (isset($_FILES["archivo"]) && $_FILES["archivo"]["error"] == UPLOAD_ERR_OK) {
        $nombre_archivo = $_FILES["archivo"]["name"];
        $nombre_temporal = $_FILES["archivo"]["tmp_name"];
        $carpeta_destino = "../Manuales/carpeta_principal/";

        // Verifica la extensión del archivo
        $extension = pathinfo($nombre_archivo, PATHINFO_EXTENSION);
        if ($extension != "zip") {
            echo "Error: El archivo no es un archivo ZIP válido.";
            // Puedes considerar salir del script aquí para evitar operaciones innecesarias.
            exit;
        }

        // Verifica si hubo errores en la carga del archivo
        if ($_FILES["archivo"]["error"] != UPLOAD_ERR_OK) {
            echo "Error al cargar el archivo. Código de error: " . $_FILES["archivo"]["error"];
            exit;
        }

        // Mover el archivo a la carpeta de destino
        $ruta_destino = $carpeta_destino . $nombre_archivo;
        move_uploaded_file($nombre_temporal, $ruta_destino);

        // Descomprimir el archivo ZIP
        $zip = new ZipArchive;
        if ($zip->open($ruta_destino) === TRUE) {
            // Verifica si la descompresión fue exitosa
            if ($zip->extractTo($carpeta_destino)) {
                $zip->close();
                echo "Archivo ZIP cargado y descomprimido con éxito en $carpeta_destino";
            } else {
                echo "Error al descomprimir el archivo ZIP. Verifica los permisos de escritura en la carpeta destino.";
            }
        } else {
            echo "Error al abrir el archivo ZIP. Verifica que el archivo sea un archivo ZIP válido.";
        }
    } else {
        echo "Error al subir el archivo.";
    }
} else {
    echo "Acceso denegado.";
}
?>
