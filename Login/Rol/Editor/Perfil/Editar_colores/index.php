<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
  <title>Mi Página</title>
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

<!-- Barra de navegación -->
<ul class="nav nav-tabs" id="myTabs">
  <li class="nav-item">
    <a class="nav-link active" id="login-tab" data-toggle="tab" href="#login">Login</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" id="consultor-tab" data-toggle="tab" href="#consultor">Consultor</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" id="admin-panel-tab" data-toggle="tab" href="#admin-panel">Admin Panel</a>
  </li>
</ul>

<!-- Contenido de las pestañas -->
<div class="tab-content">
  <!-- Pestaña Login -->
  <div class="tab-pane fade show active" id="login">
    <div class="container mt-4">
    <iframe src="../../../../editor.php" width="600" height="400" frameborder="0"></iframe>
    </div>
  </div>

  <!-- Pestaña Consultor -->
  <div class="tab-pane fade" id="consultor">
    <div class="container mt-4">
    <iframe src="../Manuales/colores.php" width="600" height="700" frameborder="0" scrolling="no"></iframe>

      <!-- Agrega tu contenido para la pestaña de consultor aquí -->
    </div>
  </div>

  <!-- Pestaña Admin Panel -->
  <div class="tab-pane fade" id="admin-panel">
    <div class="container mt-4">
      <h2>Admin Panel</h2>
      <!-- Agrega tu contenido para la pestaña de Admin Panel aquí -->
    </div>
  </div>
</div>

<!-- Scripts de Bootstrap y jQuery (asegúrate de incluir jQuery antes de Bootstrap) -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

</body>
</html>
