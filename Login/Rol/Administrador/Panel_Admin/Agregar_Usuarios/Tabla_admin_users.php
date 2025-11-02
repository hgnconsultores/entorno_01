<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10">
    <title>CRUD de Usuarios y Contraseñas</title>
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Usuarios y Contraseñas</h2>
        <?php
            $ruta_json = dirname(__FILE__) . '/../../../UandP.json';

            if (file_exists($ruta_json)) {
                $json_data = file_get_contents($ruta_json);
                $usuarios_contraseñas = json_decode($json_data, true);

                if (!empty($usuarios_contraseñas)) {
                    echo '<table id="tablaUsuarios" class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre de Usuario</th>
                                    <th>Contraseña</th>
                                    <th>Rol</th>
                                    <th>Nivel de Permiso</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>';

                    foreach ($usuarios_contraseñas as $usuario) {
                        echo '<tr id="fila-' . $usuario['ID'] . '">
                                <td>' . $usuario['ID'] . '</td>
                                <td class="editable" data-campo="Nombre_de_usuario">' . $usuario['Nombre_de_usuario'] . '</td>
                                <td class="editable" data-campo="Contrasena">' . $usuario['Contrasena'] . '</td>
                                <td class="editable" data-campo="Rol">' . $usuario['Rol'] . '</td>
                                <td class="editable" data-campo="Nivel_de_Permiso">' . $usuario['Nivel_de_Permiso'] . '</td>
                                <td>
                                    <button class="btn btn-primary btn-sm" onclick="editarUsuario(\'' . $usuario['ID'] . '\')">Editar</button>
                                    <button class="btn btn-danger btn-sm" onclick="eliminarUsuario(\'' . $usuario['ID'] . '\')">Eliminar</button>
                                </td>
                              </tr>';
                    }

                    echo '</tbody></table>';
                } else {
                    echo '<p>No hay datos disponibles.</p>';
                }
            } else {
                echo '<p>El archivo JSON no existe.</p>';
            }
        ?>

        <!-- Include SweetAlert2 library -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

        <script>
            // Función para editar usuario
            function editarUsuario(id) {
                // Redirigir a editar.php con el ID del usuario
                window.location.href = 'editar.php?id=' + id;
            }

            // Función para eliminar usuario
            function eliminarUsuario(id) {
                // Redirigir a eliminar.php con el ID del usuario
                window.location.href = 'eliminar.php?id=' + id;
            }
        </script>
    </div>
</body>
</html>
