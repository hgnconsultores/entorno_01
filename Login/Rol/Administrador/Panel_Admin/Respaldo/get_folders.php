<?php
$folderPath = '../Manuales/carpeta_principal';
$folders = array_filter(glob($folderPath . '/*'), 'is_dir');
echo json_encode($folders);
?>
