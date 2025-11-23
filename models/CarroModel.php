<?php
require_once __DIR__ . '/Database.php';

class CarroModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        $sql = "SELECT c.*, m.nombre as marca, co.nombre as color, co.hex as color_hex 
                FROM carros c 
                INNER JOIN marcas m ON c.marca_id = m.id 
                INNER JOIN colores co ON c.color_id = co.id 
                ORDER BY c.`año` DESC, c.nombre ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT c.*, m.nombre as marca, co.nombre as color, co.hex as color_hex 
                FROM carros c 
                INNER JOIN marcas m ON c.marca_id = m.id 
                INNER JOIN colores co ON c.color_id = co.id 
                WHERE c.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO carros (nombre, marca_id, `año`, color_id, piloto, descripcion, imagen) 
                VALUES (:nombre, :marca_id, :ano, :color_id, :piloto, :descripcion, :imagen)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'nombre' => $data['nombre'],
            'marca_id' => $data['marca_id'],
            'ano' => $data['año'],
            'color_id' => $data['color_id'],
            'piloto' => $data['piloto'] ?? null,
            'descripcion' => $data['descripcion'] ?? null,
            'imagen' => $data['imagen'] ?? null
        ]);
    }

    public function update($id, $data) {
        // Si hay una nueva imagen, actualizarla; si no, mantener la existente
        if (isset($data['imagen'])) {
            $sql = "UPDATE carros 
                    SET nombre = :nombre, marca_id = :marca_id, `año` = :ano, 
                        color_id = :color_id, piloto = :piloto, descripcion = :descripcion, imagen = :imagen 
                    WHERE id = :id";
            $params = [
                'id' => $id,
                'nombre' => $data['nombre'],
                'marca_id' => $data['marca_id'],
                'ano' => $data['año'],
                'color_id' => $data['color_id'],
                'piloto' => $data['piloto'] ?? null,
                'descripcion' => $data['descripcion'] ?? null,
                'imagen' => $data['imagen']
            ];
        } else {
            $sql = "UPDATE carros 
                    SET nombre = :nombre, marca_id = :marca_id, `año` = :ano, 
                        color_id = :color_id, piloto = :piloto, descripcion = :descripcion 
                    WHERE id = :id";
            $params = [
                'id' => $id,
                'nombre' => $data['nombre'],
                'marca_id' => $data['marca_id'],
                'ano' => $data['año'],
                'color_id' => $data['color_id'],
                'piloto' => $data['piloto'] ?? null,
                'descripcion' => $data['descripcion'] ?? null
            ];
        }
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete($id) {
        $sql = "DELETE FROM carros WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function getList($start, $length, $search = '') {
        $sql = "SELECT c.*, m.nombre as marca, co.nombre as color 
                FROM carros c 
                INNER JOIN marcas m ON c.marca_id = m.id 
                INNER JOIN colores co ON c.color_id = co.id 
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($search)) {
            $sql .= " AND (c.nombre LIKE :search OR m.nombre LIKE :search OR CAST(c.`año` AS CHAR) LIKE :search OR co.nombre LIKE :search OR c.piloto LIKE :search)";
            $params['search'] = "%" . trim($search) . "%";
        }
        
        $sql .= " ORDER BY c.`año` DESC, c.nombre ASC LIMIT :start, :length";
        
        $stmt = $this->db->prepare($sql);
        
        // Bindear parámetros de búsqueda
        foreach ($params as $key => $value) {
            $stmt->bindValue(":$key", $value, PDO::PARAM_STR);
        }
        
        // Bindear parámetros de paginación
        $stmt->bindValue(':start', (int)$start, PDO::PARAM_INT);
        $stmt->bindValue(':length', (int)$length, PDO::PARAM_INT);
        
        $stmt->execute();
        
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Asegurar que siempre devolvemos un array
        return $result ? $result : [];
    }

    public function getTotal($search = '') {
        $sql = "SELECT COUNT(*) as total 
                FROM carros c 
                INNER JOIN marcas m ON c.marca_id = m.id 
                INNER JOIN colores co ON c.color_id = co.id 
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($search)) {
            $sql .= " AND (c.nombre LIKE :search OR m.nombre LIKE :search OR CAST(c.`año` AS CHAR) LIKE :search OR co.nombre LIKE :search OR c.piloto LIKE :search)";
            $params['search'] = "%" . trim($search) . "%";
        }
        
        $stmt = $this->db->prepare($sql);
        
        // Bindear parámetros
        foreach ($params as $key => $value) {
            $stmt->bindValue(":$key", $value, PDO::PARAM_STR);
        }
        
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result ? intval($result['total']) : 0;
    }
}

