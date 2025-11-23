<?php
// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'formula1_db');

// Configuración de la aplicación
define('API_URL', 'http://localhost/crudf1Back/');
define('TIMEZONE', 'America/Mexico_City');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', 'http://localhost/crudf1Back/uploads/');

// Establecer zona horaria
date_default_timezone_set(TIMEZONE);

// Incluir archivos necesarios
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/CarroModel.php';
require_once __DIR__ . '/../models/MarcaModel.php';
require_once __DIR__ . '/../models/ColorModel.php';

