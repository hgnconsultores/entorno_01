<link rel="icon" href="Favicon/1.png" type="image/png">





















<?php
// Nombre del archivo JSON
$jsonFile = 'datos.json';

// Verifica si el archivo JSON existe
if (!file_exists($jsonFile)) {
    // Crea el archivo JSON con datos predeterminados
    $datosPredeterminados = [
        'background' => 'ruta_a_la_imagen_predeterminada.jpg',
        'color' => '#ffffff',
        'image' => 'ruta_a_la_imagen_predeterminada.jpg'
    ];
    
    // Convierte el array a formato JSON y guarda en el archivo
    file_put_contents($jsonFile, json_encode($datosPredeterminados));
}

// Función para obtener datos desde el archivo JSON
function obtenerDatosDesdeJSON() {
    global $jsonFile;
    // Lee el contenido del archivo JSON y lo convierte a un array asociativo
    $datos = json_decode(file_get_contents($jsonFile), true);
    return $datos;
}

// Función para obtener la URL de fondo desde el archivo JSON
function obtenerFondo() {
    $datos = obtenerDatosDesdeJSON();
    return $datos['background'];
}

// Función para obtener el valor hexadecimal de color desde el archivo JSON
function obtenerColorDeFormulario() {
    $datos = obtenerDatosDesdeJSON();
    return $datos['color'];
}

// Función para obtener la ruta de la imagen desde el archivo JSON
function obtenerRutaDeImagen() {
    $datos = obtenerDatosDesdeJSON();
    return $datos['image'];
}
function listarDirectorio($directorio, $nivel = 0) {
  $resultado = [];

  // Verificar si el directorio es válido
  if (is_dir($directorio)) {
      // Obtener el contenido del directorio
      $contenido = scandir($directorio);

      // Iterar sobre los elementos del directorio
      foreach ($contenido as $elemento) {
          // Ignorar directorios . y ..
          if ($elemento != '.' && $elemento != '..') {
              // Construir la ruta completa del elemento
              $rutaCompleta = $directorio . '/' . $elemento;

              // Verificar si es un directorio
              if (is_dir($rutaCompleta)) {
                  // Recursivamente obtener la lista de subdirectorios
                  $subdirectorios = listarDirectorio($rutaCompleta, $nivel + 1);

                  // Agregar el directorio actual y sus subdirectorios al resultado
                  $resultado[] = [
                      'nombre' => $elemento,
                      'tipo' => 'directorio',
                      'subdirectorios' => $subdirectorios,
                      'nivel' => $nivel,
                  ];
              } else {
                  // Agregar el archivo al resultado
                  $resultado[] = [
                      'nombre' => $elemento,
                      'tipo' => 'archivo',
                      'nivel' => $nivel,
                  ];
              }
          }
      }
  }

  return $resultado;
}

// Directorio inicial
$directorioInicial = __DIR__ . '/Users';

// Obtener la lista de directorios y archivos
$estructura = listarDirectorio($directorioInicial);

// Convertir la estructura a formato JSON
$json = json_encode($estructura, JSON_PRETTY_PRINT);

// Nombre del archivo JSON
$archivoJson = 'Cuerpo.json';

// Verificar si el archivo ya existe
if (!file_exists($archivoJson)) {
  // Crear el archivo JSON
  file_put_contents($archivoJson, $json);
  echo 'Archivo Cuerpo.json creado correctamente.';
} else {
  echo '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<link rel="icon" href="http://consultor/favicon/4.png" type="image/png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Agrega la referencia a Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.5.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Estilos personalizados para el fondo y el contenedor */
        body {
            background-image: url('<?php echo obtenerFondo(); ?>');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            margin: 0;
            height: 100vh; /* Establece la altura al 100% de la ventana */
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .contenedor {
            background-color: rgba(255, 255, 255, 0.8); /* Fondo semitransparente */
            padding: 30px;
            border-radius: 10px;
            text-align: center;
        }

        /* Estilos personalizados para la imagen en el formulario */
        .imagen-formulario {
            max-width: 150px;
            height: auto;
            margin-bottom: 20px; /* Espacio entre la imagen y el formulario */
        }

        /* Estilos personalizados para el formulario */
        .formulario {
            max-width: 300px;
            margin: 0 auto;
        }

        /* Estilos personalizados para los campos de entrada */
        .form-control {
            border: 2px solid <?php echo obtenerColorDeFormulario(); ?>;
            border-radius: 5px;
            padding: 10px;
            margin-bottom: 15px;
            width: 90%; /* Ancho ligeramente reducido */
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            border-color: #0056b3;
        }

        /* Estilo personalizado para el botón "Acceder" */
        .btn-primary {
            background-color: <?php echo obtenerColorDeFormulario(); ?>;
            border: none;
            border-radius: 5px;
            color: #fff;
            padding: 10px;
            width: 100%;
            font-size: 18px;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="contenedor">
            <img src="<?php echo obtenerRutaDeImagen(); ?>" alt="Imagen en el formulario" class="imagen-formulario">
            <form action="procesar_login.php" method="POST" class="formulario">
                <div class="mb-3">
                    <input type="text" name="usuario" id="usuario" class="form-control" placeholder="Usuario" required>
                </div>
                <div class="mb-3">
                    <input type="password" name="contraseña" id="contraseña" class="form-control" placeholder="Contraseña" required>
                </div>
                <button type="submit" class="btn btn-primary">Acceder</button>
            </form>
        </div>
    </div>

    <!-- Agrega la referencia a Bootstrap JS y jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.5.0/dist/js/bootstrap.min.js"></script>
</body>
</html>




<div>



<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inicio GuideGenius</title>

  <!-- Incluir jQuery y Kendo UI CSS y JS -->
  <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
  <link rel="stylesheet" href="https://kendo.cdn.telerik.com/2022.1.119/styles/kendo.common.min.css" />
  <link rel="stylesheet" href="https://kendo.cdn.telerik.com/2022.1.119/styles/kendo.default.min.css" />
  <script src="https://kendo.cdn.telerik.com/2022.1.119/js/kendo.all.min.js"></script>
</head>
<body>
  <!-- Contenido de tu página -->

  <!-- Contenido del modal -->
  <div id="modal">
   



  <style>
  .responsive-iframe-container {
    position: relative;
    width: 100%;
    padding-bottom: 56.25%; /* Adjust this value based on the aspect ratio (height/width) of your content */
  }

  .responsive-iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
  }
</style>

<div class="responsive-iframe-container">
  <iframe class="responsive-iframe" src="editor.php" frameborder="0"></iframe>
</div>









  
  </div>

  <!-- Tu script personalizado -->
  <script>
    $(document).ready(function () {
      // Inicializar el modal de Kendo UI
      $("#modal").kendoWindow({
        title: "Editar",
        visible: false,
        modal: true,
        width: 764,
        height: 494,
        actions: ["Close"]
      });

      // Manejar el evento de teclado para abrir el modal cuando se presiona F1
      $(document).keydown(function (e) {
        // Código de la tecla F1 es 112
        if (e.which === 18) {
          var modal = $("#modal").data("kendoWindow");
          modal.center().open();
        }
      });

      // Puedes agregar más personalización o funcionalidades aquí
    });
  </script>
</body>
</html>




</div>




