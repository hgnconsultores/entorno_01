
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Colores</title>
    <!-- Agrega el enlace al archivo de estilo de Bootstrap -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            overflow: hidden; /* Esto oculta la barra de desplazamiento */
        }

        /* Agrega estilos adicionales según sea necesario */
    </style>
<body>
    <div class="container mt-5">
        <form action="procesar_formulario.php" method="post" enctype="multipart/form-data">
            <?php
                // Obtener los valores actuales de los archivos .txt
                $barraColorActual = file_get_contents("Colores_consultor/Barra.txt");
                $principalColorActual = file_get_contents("Colores_consultor/Hoja_Principal.txt");
                $secundariaColorActual = file_get_contents("Colores_consultor/Hoja_Secundaria.txt");
                $lateralColorActual = file_get_contents("Colores_consultor/Lateral.txt");
            ?>

            <div class="form-group">
                <label for="barraColor">Barra</label>
                <input type="color" class="form-control" id="barraColor" name="barraColor" value="<?php echo $barraColorActual; ?>">
            </div>

            <div class="form-group">
                <label for="principalColor">Hoja_Principal</label>
                <input type="color" class="form-control" id="principalColor" name="principalColor" value="<?php echo $principalColorActual; ?>">
            </div>

            <div class="form-group">
                <label for="secundariaColor">Hoja_Secundaria</label>
                <input type="color" class="form-control" id="secundariaColor" name="secundariaColor" value="<?php echo $secundariaColorActual; ?>">
            </div>

            <div class="form-group">
                <label for="imagen">Subir imagen (formatos: jpg, png, svg)</label>
                <input type="file" class="form-control" id="imagen" name="imagen">
            </div>

            <div class="form-group">
                <label for="lateralColor">Lateral</label>
                <input type="color" class="form-control" id="lateralColor" name="lateralColor" value="<?php echo $lateralColorActual; ?>">
            </div>

            <button type="submit" class="btn btn-primary">Guardar cambios</button>
        </form>
    </div>

    <!-- Agrega el enlace al archivo de script de Bootstrap -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
