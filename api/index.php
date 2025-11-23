<?php
// Evitar cualquier output antes del JSON
ob_start();

// Headers CORS para permitir peticiones desde el frontend
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Content-Type: application/json; charset=utf-8');

// Manejar preflight OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    ob_end_clean();
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../config/config.php';

// Función para subir imagen
function subirImagen($archivo, $carroId = 0) {
    $uploadDir = UPLOAD_DIR;
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    // Crear directorio si no existe
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    // Validar tipo
    if (!in_array($archivo['type'], $allowedTypes)) {
        return false;
    }
    
    // Validar tamaño
    if ($archivo['size'] > $maxSize) {
        return false;
    }
    
    // Generar nombre único
    $extension = pathinfo($archivo['name'], PATHINFO_EXTENSION);
    $nombreArchivo = 'carro_' . ($carroId > 0 ? $carroId . '_' : '') . time() . '_' . uniqid() . '.' . $extension;
    $rutaCompleta = $uploadDir . $nombreArchivo;
    
    // Mover archivo
    if (move_uploaded_file($archivo['tmp_name'], $rutaCompleta)) {
        return UPLOAD_URL . $nombreArchivo;
    }
    
    return false;
}

// Obtener método HTTP y ruta
$method = $_SERVER['REQUEST_METHOD'];
$request_uri = $_SERVER['REQUEST_URI'];
$path = parse_url($request_uri, PHP_URL_PATH);
$path_parts = array_filter(explode('/', trim($path, '/')));

// Determinar el endpoint - buscar 'carros', 'marcas' o 'colores' en la URL
$endpoint = '';
foreach ($path_parts as $part) {
    if (in_array($part, ['carros', 'marcas', 'colores'])) {
        $endpoint = $part;
        break;
    }
}

// Si no se encontró endpoint específico o es index.php, asumir 'carros' por defecto
if (empty($endpoint) || end($path_parts) === 'index.php') {
    $endpoint = 'carros';
}

// Manejar carros
if ($endpoint === 'carros') {
    $carroModel = new CarroModel();
    
    switch ($method) {
        case 'GET':
            // GET /api/carros - Listar todos
            // GET /api/carros?id=1 - Obtener uno
            $id = $_GET['id'] ?? 0;
            
            if ($id > 0) {
                $carro = $carroModel->getById($id);
                if ($carro) {
                    echo json_encode([
                        'success' => true,
                        'data' => $carro
                    ]);
                } else {
                    http_response_code(404);
                    echo json_encode([
                        'success' => false,
                        'message' => 'Carro no encontrado'
                    ]);
                }
            } else {
                $carros = $carroModel->getAll();
                echo json_encode([
                    'success' => true,
                    'data' => $carros
                ]);
            }
            break;
            
        case 'POST':
            // POST /api/carros - Crear o listar para DataTables
            $action = $_POST['action'] ?? $_REQUEST['action'] ?? '';
            
            // Detectar si es una petición de DataTables (tiene el parámetro 'draw')
            if (isset($_POST['draw'])) {
                // Limpiar buffer de salida
                while (ob_get_level()) {
                    ob_end_clean();
                }
                
                $start = intval($_POST['start'] ?? 0);
                $length = intval($_POST['length'] ?? 5);
                
                // Manejar el parámetro de búsqueda correctamente
                $search = '';
                if (isset($_POST['search']) && is_array($_POST['search']) && isset($_POST['search']['value'])) {
                    $search = trim($_POST['search']['value']);
                } elseif (isset($_POST['search'])) {
                    $search = trim($_POST['search']);
                }
                
                try {
                    $carros = $carroModel->getList($start, $length, $search);
                    $total = $carroModel->getTotal();
                    $totalFiltered = $carroModel->getTotal($search);
                    
                    // Asegurar que $carros sea un array
                    if (!is_array($carros)) {
                        $carros = [];
                    }
                    
                    // Convertir los datos a formato compatible con JSON
                    $data = [];
                    foreach ($carros as $carro) {
                        $data[] = [
                            'id' => isset($carro['id']) ? intval($carro['id']) : 0,
                            'nombre' => isset($carro['nombre']) ? $carro['nombre'] : '',
                            'marca' => isset($carro['marca']) ? $carro['marca'] : '',
                            'marca_id' => isset($carro['marca_id']) ? intval($carro['marca_id']) : 0,
                            'año' => isset($carro['año']) ? intval($carro['año']) : 0,
                            'color' => isset($carro['color']) ? $carro['color'] : '',
                            'color_id' => isset($carro['color_id']) ? intval($carro['color_id']) : 0,
                            'piloto' => isset($carro['piloto']) ? $carro['piloto'] : '',
                            'descripcion' => isset($carro['descripcion']) ? $carro['descripcion'] : '',
                            'imagen' => isset($carro['imagen']) ? $carro['imagen'] : null
                        ];
                    }
                    
                    $response = [
                        'draw' => intval($_POST['draw']),
                        'recordsTotal' => intval($total),
                        'recordsFiltered' => intval($totalFiltered),
                        'data' => $data
                    ];
                    
                    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                    exit;
                } catch (Throwable $e) {
                    while (ob_get_level()) {
                        ob_end_clean();
                    }
                    http_response_code(500);
                    $errorResponse = [
                        'draw' => intval($_POST['draw'] ?? 1),
                        'recordsTotal' => 0,
                        'recordsFiltered' => 0,
                        'data' => [],
                        'error' => 'Error al cargar los datos: ' . $e->getMessage()
                    ];
                    echo json_encode($errorResponse, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                    exit;
                }
            } elseif ($action === 'listar') {
                // Para DataTables (método alternativo)
                ob_end_clean(); // Limpiar cualquier output previo
                
                $start = intval($_POST['start'] ?? 0);
                $length = intval($_POST['length'] ?? 5);
                $search = $_POST['search']['value'] ?? '';
                
                try {
                    $carros = $carroModel->getList($start, $length, $search);
                    $total = $carroModel->getTotal();
                    $totalFiltered = $carroModel->getTotal($search);
                    
                    echo json_encode([
                        'draw' => intval($_POST['draw'] ?? 1),
                        'recordsTotal' => intval($total),
                        'recordsFiltered' => intval($totalFiltered),
                        'data' => $carros ? $carros : []
                    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                    exit;
                } catch (Exception $e) {
                    http_response_code(500);
                    echo json_encode([
                        'draw' => intval($_POST['draw'] ?? 1),
                        'recordsTotal' => 0,
                        'recordsFiltered' => 0,
                        'data' => [],
                        'error' => 'Error al cargar los datos: ' . $e->getMessage()
                    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                    exit;
                }
            } elseif ($action === 'obtener') {
                // Obtener un carro
                $id = $_POST['id'] ?? 0;
                $carro = $carroModel->getById($id);
                
                if ($carro) {
                    echo json_encode([
                        'success' => true,
                        'data' => $carro
                    ]);
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Carro no encontrado'
                    ]);
                }
            } elseif ($action === 'guardar') {
                // Crear o actualizar
                $id = $_POST['id'] ?? 0;
                $data = [
                    'nombre' => $_POST['nombre'] ?? '',
                    'marca_id' => $_POST['marca_id'] ?? 0,
                    'año' => $_POST['año'] ?? 0,
                    'color_id' => $_POST['color_id'] ?? 0,
                    'piloto' => $_POST['piloto'] ?? '',
                    'descripcion' => $_POST['descripcion'] ?? ''
                ];
                
                // Validaciones básicas
                if (empty($data['nombre']) || empty($data['marca_id']) || empty($data['año']) || empty($data['color_id'])) {
                    http_response_code(400);
                    echo json_encode([
                        'success' => false,
                        'message' => 'Todos los campos requeridos deben ser completados'
                    ]);
                    exit;
                }
                
                // Manejar subida de imagen
                $imagenRuta = null;
                if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
                    $imagenRuta = subirImagen($_FILES['imagen'], $id);
                    if ($imagenRuta === false) {
                        http_response_code(400);
                        echo json_encode([
                            'success' => false,
                            'message' => 'Error al subir la imagen. Verifique el formato y tamaño.'
                        ]);
                        exit;
                    }
                    $data['imagen'] = $imagenRuta;
                } elseif ($id > 0 && isset($_POST['imagen_actual'])) {
                    // Si estamos editando y no se subió nueva imagen, mantener la actual
                    $data['imagen'] = $_POST['imagen_actual'];
                }
                
                try {
                    if ($id > 0) {
                        // Si hay nueva imagen, eliminar la anterior
                        if ($imagenRuta !== null) {
                            $carroAnterior = $carroModel->getById($id);
                            if ($carroAnterior && !empty($carroAnterior['imagen'])) {
                                $imagenPath = str_replace(UPLOAD_URL, UPLOAD_DIR, $carroAnterior['imagen']);
                                if (file_exists($imagenPath)) {
                                    unlink($imagenPath);
                                }
                            }
                        }
                        // Actualizar
                        $result = $carroModel->update($id, $data);
                        $message = 'Carro actualizado correctamente';
                    } else {
                        // Crear
                        $result = $carroModel->create($data);
                        $message = 'Carro creado correctamente';
                    }
                    
                    if ($result) {
                        echo json_encode([
                            'success' => true,
                            'message' => $message
                        ]);
                    } else {
                        http_response_code(500);
                        echo json_encode([
                            'success' => false,
                            'message' => 'Error al guardar el carro'
                        ]);
                    }
                } catch (Exception $e) {
                    http_response_code(500);
                    echo json_encode([
                        'success' => false,
                        'message' => 'Error: ' . $e->getMessage()
                    ]);
                }
            } elseif ($action === 'eliminar') {
                // Eliminar
                $id = $_POST['id'] ?? 0;
                
                if ($id <= 0) {
                    http_response_code(400);
                    echo json_encode([
                        'success' => false,
                        'message' => 'ID inválido'
                    ]);
                    exit;
                }
                
                try {
                    // Obtener información del carro para eliminar la imagen
                    $carro = $carroModel->getById($id);
                    if ($carro && !empty($carro['imagen'])) {
                        $imagenPath = str_replace(UPLOAD_URL, UPLOAD_DIR, $carro['imagen']);
                        if (file_exists($imagenPath)) {
                            unlink($imagenPath);
                        }
                    }
                    
                    $result = $carroModel->delete($id);
                    
                    if ($result) {
                        echo json_encode([
                            'success' => true,
                            'message' => 'Carro eliminado correctamente'
                        ]);
                    } else {
                        http_response_code(500);
                        echo json_encode([
                            'success' => false,
                            'message' => 'Error al eliminar el carro'
                        ]);
                    }
                } catch (Exception $e) {
                    http_response_code(500);
                    echo json_encode([
                        'success' => false,
                        'message' => 'Error: ' . $e->getMessage()
                    ]);
                }
            } else {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Acción no válida: ' . $action,
                    'debug' => [
                        'post' => $_POST,
                        'files' => array_keys($_FILES),
                        'method' => $method,
                        'endpoint' => $endpoint
                    ]
                ]);
            }
            break;
            
        default:
            http_response_code(405);
            echo json_encode([
                'success' => false,
                'message' => 'Método no permitido'
            ]);
            break;
    }
} elseif ($endpoint === 'marcas') {
    // Endpoint de marcas
    $marcaModel = new MarcaModel();
    
    if ($method === 'GET') {
        $marcas = $marcaModel->getAll();
        echo json_encode([
            'success' => true,
            'data' => $marcas
        ]);
    } else {
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'Método no permitido'
        ]);
    }
} elseif ($endpoint === 'colores') {
    // Endpoint de colores
    $colorModel = new ColorModel();
    
    if ($method === 'GET') {
        $colores = $colorModel->getAll();
        echo json_encode([
            'success' => true,
            'data' => $colores
        ]);
    } else {
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'Método no permitido'
        ]);
    }
} else {
    ob_end_clean();
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'message' => 'Endpoint no encontrado'
    ], JSON_UNESCAPED_UNICODE);
}

// Limpiar cualquier output no deseado al final
ob_end_flush();

