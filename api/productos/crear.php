<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if(
    !empty($data->codigo) &&
    !empty($data->nombre) &&
    !empty($data->precio_costo) &&
    !empty($data->precio_venta)
) {
    $query = "INSERT INTO productos 
              (codigo, nombre, categoria_id, marca_id, precio_costo, precio_venta, stock, contado) 
              VALUES 
              (:codigo, :nombre, :categoria_id, :marca_id, :precio_costo, :precio_venta, :stock, 0)";
    
    $stmt = $db->prepare($query);
    
    // Sanitizar y bindear parámetros
    $codigo = htmlspecialchars(strip_tags($data->codigo));
    $nombre = htmlspecialchars(strip_tags($data->nombre));
    $categoria_id = !empty($data->categoria_id) ? $data->categoria_id : null;
    $marca_id = !empty($data->marca_id) ? $data->marca_id : null;
    $precio_costo = floatval($data->precio_costo);
    $precio_venta = floatval($data->precio_venta);
    $stock = !empty($data->stock) ? intval($data->stock) : 0;
    
    $stmt->bindParam(':codigo', $codigo);
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':categoria_id', $categoria_id);
    $stmt->bindParam(':marca_id', $marca_id);
    $stmt->bindParam(':precio_costo', $precio_costo);
    $stmt->bindParam(':precio_venta', $precio_venta);
    $stmt->bindParam(':stock', $stock);
    
    if($stmt->execute()) {
        echo json_encode(array(
            'success' => true,
            'id' => $db->lastInsertId(),
            'message' => 'Producto creado correctamente'
        ));
    } else {
        echo json_encode(array(
            'success' => false,
            'message' => 'Error al crear el producto'
        ));
    }
} else {
    echo json_encode(array(
        'success' => false,
        'message' => 'Faltan datos requeridos (código, nombre, precios)'
    ));
}
?>