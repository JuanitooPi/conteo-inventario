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
    $query = "DELETE FROM productos WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $data->id);
    
    if($stmt->execute()) {
        echo json_encode(array(
            'success' => true, 
            'message' => 'Producto eliminado correctamente'
        ));
    } else {
        echo json_encode(array(
            'success' => false, 
            'message' => 'Error al eliminar el producto'
        ));
    }
} else {
    echo json_encode(array(
        'success' => false, 
        'message' => 'ID no proporcionado'
    ));
}
?>