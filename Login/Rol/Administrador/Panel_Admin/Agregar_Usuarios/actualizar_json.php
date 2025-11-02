<?php

// Ruta al archivo JSON
$ruta_json = dirname(__FILE__) . '/../../../../../UandP.json';

// Verificar si se reciben datos POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener el contenido JSON desde la solicitud POST
    $json_data = file_get_contents('php://input');

    // Verificar si el JSON es válido
    if ($json_data !== false) {
        // Decodificar el JSON
        $nuevos_datos = json_decode($json_data, true);

        // Verificar si el JSON se decodificó correctamente
        if ($nuevos_datos !== null) {
            // Leer el archivo JSON actual
            $json_actual = file_get_contents($ruta_json);
            $datos_actuales = json_decode($json_actual, true);

            // Verificar si se pudieron leer los datos actuales
            if ($datos_actuales !== null) {
                // Iterar sobre los nuevos datos y actualizar los existentes
                foreach ($nuevos_datos as $nuevo_dato) {
                    $indice = array_search($nuevo_dato['ID'], array_column($datos_actuales, 'ID'));

                    if ($indice !== false) {
                        $datos_actuales[$indice] = $nuevo_dato;
                    }
                }

                // Codificar el JSON con formato y guardarlo en el archivo
                $json_actualizado = json_encode($datos_actuales, JSON_PRETTY_PRINT);
                file_put_contents($ruta_json, $json_actualizado);

                // Respondemos con un mensaje de éxito
                echo json_encode(['mensaje' => 'Datos actualizados correctamente']);
            } else {
                // Respondemos con un mensaje de error si no se pudieron leer los datos actuales
                http_response_code(500);
                echo json_encode(['error' => 'Error al leer los datos actuales']);
            }
        } else {
            // Respondemos con un mensaje de error si no se pudo decodificar el JSON
            http_response_code(400);
            echo json_encode(['error' => 'Error al decodificar el JSON']);
        }
    } else {
        // Respondemos con un mensaje de error si no se pudo obtener el JSON desde la solicitud POST
        http_response_code(400);
        echo json_encode(['error' => 'Error al obtener datos JSON desde la solicitud POST']);
    }
} else {
    // Respondemos con un mensaje de error si la solicitud no es de tipo POST
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
}

?>
