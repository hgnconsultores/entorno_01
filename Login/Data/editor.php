<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        #submitBtn {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <div class="container">
        <?php
        $datosJson = json_decode(file_get_contents('datos.json'), true);

        // Procesar el formulario cuando se envía
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Obtener los datos del formulario
            $background = $_FILES['background']['name'];
            $color = isset($_POST['color']) ? $_POST['color'] : $datosJson['color'];

            // Subir la imagen de fondo y obtener la ruta relativa
            $rutaBackground = 'imagenes_subidas_inicio/' . $background;

            // Verificar y crear la carpeta si no existe
            if (!is_dir('imagenes_subidas_inicio')) {
                mkdir('imagenes_subidas_inicio');
            }

            move_uploaded_file($_FILES['background']['tmp_name'], $rutaBackground);

            // Subir la imagen y obtener la ruta relativa
            $imagenSubida = $_FILES['imagen']['name'];
            $rutaImagen = 'imagenes_subidas_inicio/' . $imagenSubida;

            move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaImagen);

            // Actualizar el campo 'background' con la ruta relativa
            // y el campo 'image' con la ruta relativa de la imagen
            $nuevosDatos = array(
                'background' => $rutaBackground,
                'color' => $color,
                'image' => $rutaImagen
            );

            // Convertir el array a formato JSON
            $nuevosDatosJSON = json_encode($nuevosDatos, JSON_PRETTY_PRINT);

            // Escribir los datos en el archivo datos.json
            file_put_contents('datos.json', $nuevosDatosJSON);

            echo '<p class="alert alert-success mt-3">Datos actualizados correctamente.</p>';
        }
        ?>

        <form action="" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="background" class="form-label">Subir imagen de fondo:</label>
                <input type="file" id="background" name="background" class="form-control">
            </div>

            <div class="mb-3">
                <label for="color" class="form-label">Color:</label>
                <input type="color" id="color" name="color" class="form-control" value="<?php echo $datosJson['color']; ?>">
            </div>

            <div class="mb-3">
                <label for="imagen" class="form-label">Seleccionar imagen:</label>
                <input type="file" id="imagen" name="imagen" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary" id="submitBtn" style="background-color: rgb(0, 41, 138);">Subir Fondo</button>
        </form>
    </div>

    <!-- Bootstrap JS and Popper.js (required for Bootstrap) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
