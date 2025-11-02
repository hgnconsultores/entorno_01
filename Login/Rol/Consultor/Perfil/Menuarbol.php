<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Árbol de Carpetas</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jstree/3.3.11/themes/default/style.min.css" />
  <style>
    #jstree {
      color: white;
      font-family: 'Open Sans', sans-serif;
      font-size: 10px;
    }
  </style>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" />
  <style>
    /* Estilos para bordes redondeados en FancyBox */
    .custom-fancybox-content {
      border-radius: 10px;
      overflow: hidden;
    }
  </style>
</head>
<body>

<div id="jstree"></div>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jstree/3.3.11/jstree.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>

<script>
$(document).ready(function () {
  const tituloFilePath = 'titulo.txt'; // Ruta del archivo para almacenar el nombre

  // Obtener estructura de carpetas mediante PHP
  $.ajax({
    url: 'get_tree.php',
    type: 'GET',
    dataType: 'json',
    success: function (data) {
      // Construir jstree
      $('#jstree').jstree({
        'core': {
          'data': data
        }
      }).on('select_node.jstree', function (e, data) {
        // Verificar si el nodo seleccionado es un archivo (hoja)
        if (data.node.children.length === 0) {
          // Obtener el nombre del archivo
          const fileName = data.node.text;

          // Guardar el nombre en el archivo "titulo.txt" mediante la API File System Access
          writeFile(tituloFilePath, fileName).then(() => {
            console.log('Nombre guardado con éxito en titulo.txt');
          }).catch((error) => {
            console.error('Error al intentar guardar el nombre en titulo.txt:', error);
          });

          // Resto del código para abrir el modal con FancyBox...
        }
      });
    }
  });

  async function writeFile(filePath, content) {
    try {
      const fileHandle = await window.showOpenFilePicker();
      const writable = await fileHandle.createWritable();
      await writable.write(content);
      await writable.close();
    } catch (error) {
      throw error;
    }
  }
});
</script>

</body>
</html>
