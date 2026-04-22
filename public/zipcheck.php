<?php

header('Content-Type: application/json');

echo json_encode([
    'php_ini_loaded_file' => php_ini_loaded_file(),
    'zip_loaded' => extension_loaded('zip'),
    'ziparchive_exists' => class_exists('ZipArchive'),
    'extensions' => get_loaded_extensions(),
], JSON_PRETTY_PRINT);
