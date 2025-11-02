<?php
$folderPath = '../Manuales/carpeta_principal';
$backupPath = 'backups/';

if (!file_exists($backupPath)) {
    mkdir($backupPath, 0777, true);
}

$zipFilename = 'backup_' . date('Ymd_His') . '.zip';
$zip = new ZipArchive();
$zip->open($backupPath . $zipFilename, ZipArchive::CREATE | ZipArchive::OVERWRITE);

// Agregar todo el contenido de la carpeta y subcarpetas
$files = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($folderPath, RecursiveDirectoryIterator::SKIP_DOTS),
    RecursiveIteratorIterator::SELF_FIRST
);
foreach ($files as $file) {
    $file = realpath($file);
    if (is_dir($file)) {
        $zip->addEmptyDir(str_replace($folderPath . '/', '', $file . '/'));
    } else {
        $zip->addFile($file, str_replace($folderPath . '/', '', $file));
    }
}

$zip->close();

echo json_encode(['message' => 'Backup completed successfully.']);
?>
