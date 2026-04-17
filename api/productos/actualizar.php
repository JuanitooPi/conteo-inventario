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

if(!empty($data->id)) {
    $query = "UPDATE productos SET 
                codigo = :codigo,
                nombre = :nombre,
                categoria_id = :categoria_id,
                marca_id = :marca_id,
                precio_costo = :precio_costo,
                precio_venta = :precio_venta,
                stock = :stock
              WHERE id = :id";
    
    $stmt = $db->prepare($query);
    
    $stmt->bindParam(':codigo', $data->codigo);
    $stmt->bindParam(':nombre', $data->nombre);
    $stmt->bindParam(':categoria_id', $data->categoria_id);
    $stmt->bindParam(':marca_id', $data->marca_id);
    $stmt->bindParam(':precio_costo', $data->precio_costo);
    $stmt->bindParam(':precio_venta', $data->precio_venta);
    $stmt->bindParam(':stock', $data->stock);
    $stmt->bindParam(':id', $data->id);
    
    if($stmt->execute()) {
        echo json_encode(array('success' => true, 'message' => 'Producto actualizado'));
    } else {
        echo json_encode(array('success' => false, 'message' => 'Error al actualizar'));
    }
} else {
    echo json_encode(array('success' => false, 'message' => 'ID no proporcionado'));
}
?>