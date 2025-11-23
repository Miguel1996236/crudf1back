<?php
// Archivo de prueba del API
header('Content-Type: application/json');

echo json_encode([
    'success' => true,
    'message' => 'API funcionando',
    'method' => $_SERVER['REQUEST_METHOD'],
    'uri' => $_SERVER['REQUEST_URI'],
    'post' => $_POST,
    'files' => $_FILES,
    'get' => $_GET
]);

