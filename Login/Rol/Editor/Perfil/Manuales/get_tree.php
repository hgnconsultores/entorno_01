<?php
function listar_archivos($ruta, $nivel_actual, $nivel_maximo){
    $archivos = array();
    $directorio = opendir($ruta);
    while ($archivo = readdir($directorio)){
        if ($archivo != "." && $archivo != ".."){
            if (is_dir($ruta . '/' . $archivo)){
                if ($nivel_actual < $nivel_maximo) {
                    $archivos[] = array(
                        'text' => $archivo,
                        'children' => listar_archivos($ruta . '/' . $archivo, $nivel_actual + 1, $nivel_maximo),
                        'li_attr' => array('data-path' => $ruta . '/' . $archivo)  // Almacenar la ruta en li_attr
                    );
                } else {
                    $archivos[] = array(
                        'text' => $archivo,
                        'a_attr' => array('data-path' => $ruta . '/' . $archivo)  // Almacenar la ruta en a_attr
                    );
                }
            }
        }
    }
    closedir($directorio);
    return $archivos;
}

// Ruta de la carpeta principal
$ruta_carpeta_principal = '../../../Administrador/Panel_Admin/Manuales/carpeta_principal';

// Definir el nivel máximo que deseas mostrar (en este caso, hasta el nivel 3)
$nivel_maximo = 3;

// Obtener estructura de carpetas dinámicamente hasta el nivel máximo
$estructura_carpetas = listar_archivos($ruta_carpeta_principal, 1, $nivel_maximo);

echo json_encode($estructura_carpetas);
?>
