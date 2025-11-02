<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los valores del formulario
    $barraColor = $_POST["barraColor"];
    $principalColor = $_POST["principalColor"];
    $secundariaColor = $_POST["secundariaColor"];
    $lateralColor = $_POST["lateralColor"];

    // Guardar los valores en archivos .txt
    file_put_contents("Colores_consultor/Barra.txt", $barraColor);
    file_put_contents("Colores_consultor/Hoja_Principal.txt", $principalColor);
    file_put_contents("Colores_consultor/Hoja_Secundaria.txt", $secundariaColor);
    file_put_contents("Colores_consultor/Lateral.txt", $lateralColor);

    // Procesar la subida de la imagen
    if ($_FILES["imagen"]["error"] == UPLOAD_ERR_OK) {
        $nombreArchivo = $_FILES["imagen"]["name"];
        $rutaTempArchivo = $_FILES["imagen"]["tmp_name"];
        $rutaDestino = "uploads_imagenes_consultor/" . $nombreArchivo;

        // Mover el archivo a la carpeta de destino
        move_uploaded_file($rutaTempArchivo, $rutaDestino);

        // Crear la ruta relativa y guardarla en imagen_logo.txt
        $rutaRelativa = "uploads_imagenes_consultor/" . $nombreArchivo;
        file_put_contents("Colores_consultor/imagen_logo.txt", $rutaRelativa);
    }

    echo "Cambios guardados correctamente.";
} else {
    echo "Acceso no autorizado.";
}
?>
