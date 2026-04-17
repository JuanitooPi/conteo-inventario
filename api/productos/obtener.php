<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

if(isset($_GET['id'])) {
    $query = "SELECT p.*, c.nombre as categoria_nombre, m.nombre as marca_nombre 
              FROM productos p 
              LEFT JOIN categorias c ON p.categoria_id = c.id 
              LEFT JOIN marcas m ON p.marca_id = m.id 
              WHERE p.id = :id";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $_GET['id']);
    $stmt->execute();
    
    if($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo json_encode(array(
            'success' => true,
            'data' => $row
        ));
    } else {
        echo json_encode(array('success' => false, 'message' => 'Producto no encontrado'));
    }
} else {
    echo json_encode(array('success' => false, 'message' => 'ID no proporcionado'));
}
?>