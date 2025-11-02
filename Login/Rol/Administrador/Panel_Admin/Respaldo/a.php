<?php

function generarNombreCarpetaRespaldo() {
    $baseDir = __DIR__;
    $fechaHora = date('Y-m-d_H-i-s');
    return $baseDir . '/Respaldo_version_' . $fechaHora;
}

function hacerRespaldo($carpetaPrincipal) {
    $carpetaRespaldo = generarNombreCarpetaRespaldo();

    if (!file_exists($carpetaRespaldo)) {
        mkdir($carpetaRespaldo);
    }

    // Inicializar el progreso en 0
    $progreso = 0;

    // Escribir el progreso en Estado.txt antes de iniciar el respaldo
    actualizarProgreso($progreso);

    // Copia recursiva de la carpeta principal al respaldo
    $progreso = copiarCarpeta($carpetaPrincipal, $carpetaRespaldo, $progreso);

    // Comprimir el respaldo en un archivo .zip
    $progreso = comprimirRespaldo($carpetaRespaldo, $progreso);

    // Esperar 2 segundos antes de escribir "default"
    sleep(2);

    // Escribir "default" en Estado.txt para indicar que ha finalizado correctamente
    actualizarProgreso('default');

    echo 'Respaldo creado y comprimido en: ' . $carpetaRespaldo . '.zip' . PHP_EOL;
}

function copiarCarpeta($origen, $destino, $progreso) {
    if (is_dir($origen)) {
        @mkdir($destino);

        $archivos = scandir($origen);
        $totalArchivos = count($archivos);

        foreach ($archivos as $indice => $archivo) {
            if ($archivo != "." && $archivo != "..") {
                $progresoArchivo = ($indice + 1) / $totalArchivos * 100;
                $progreso = max($progreso, $progresoArchivo);

                // Actualizar el progreso durante la copia
                actualizarProgreso($progreso);

                copiarCarpeta("$origen/$archivo", "$destino/$archivo", $progreso);
            }
        }
    } else {
        copy($origen, $destino);
        $progreso = 100;
        // Actualizar el progreso después de copiar
        actualizarProgreso($progreso);
    }

    return $progreso;
}

function comprimirRespaldo($carpetaRespaldo, $progreso) {
    $zip = new ZipArchive();
    $zipFileName = $carpetaRespaldo . '.zip';

    if ($zip->open($zipFileName, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
        agregarCarpetaAlZip($zip, $carpetaRespaldo, basename($carpetaRespaldo), $progreso);
        $zip->close();
    } else {
        echo 'Error al crear el archivo zip.' . PHP_EOL;
    }

    $progreso = 100;
    // Actualizar el progreso después de comprimir
    actualizarProgreso($progreso);

    return $progreso;
}

function agregarCarpetaAlZip($zip, $carpeta, $nombreEnZip, $progreso) {
    $archivos = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($carpeta),
        RecursiveIteratorIterator::LEAVES_ONLY
    );

    $totalArchivos = iterator_count($archivos);

    foreach ($archivos as $archivo) {
        $nombreArchivo = $archivo->getRealPath();
        $nombreRelativo = substr($nombreArchivo, strlen($carpeta) + 1);

        $zip->addFile($nombreArchivo, $nombreEnZip . '/' . $nombreRelativo);

        // Calcular el progreso para cada archivo
        $progresoArchivo = $archivos->getInnerIterator()->key() / $totalArchivos * 100;
        $progreso = max($progreso, $progresoArchivo);

        // Actualizar el progreso durante la compresión
        actualizarProgreso($progreso);
    }
}

function actualizarProgreso($valor) {
    file_put_contents(__DIR__ . '/Estado.txt', $valor . PHP_EOL);

    // Dormir por un breve periodo para dar tiempo al sistema de actualizar el archivo
    usleep(10000);
}

// Ruta de la carpeta principal
$carpetaPrincipal = '../Manuales/carpeta_principal';

// Crear respaldo
hacerRespaldo($carpetaPrincipal);
// Obtener la URL de la página de referencia
$referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';

// Redirigir al usuario a la página de referencia
header("Location: $referer");
exit;