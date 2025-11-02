<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "login_imagen";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Consulta para obtener todos los datos de la tabla usuarios
$sql = "SELECT * FROM usuarios";
$result = $conn->query($sql);

if (!$result) {
    die("Error al ejecutar la consulta: " . $conn->error);
}

// Cerrar la conexión a la base de datos
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contenido de Usuarios</title>
</head>
<body>

<h1>Contenido de la Tabla Usuarios</h1>

<?php
// Mostrar los datos en formato de texto
if ($result->num_rows > 0) {
    echo "<ul>";
    while ($row = $result->fetch_assoc()) {
        echo "<li>ID: " . $row["ID"] . " - Usuario: " . $row["Usuario"] . " - Contraseña: " . $row["Contraseña"] . " - Enlace: " . $row["Enlace"] . "</li>";
    }
    echo "</ul>";
} else {
    echo "No hay datos en la tabla Usuarios.";
}
?>

</body>
</html>
