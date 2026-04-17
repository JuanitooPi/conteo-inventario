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

// Primero, necesitas agregar la columna 'contado' a tu tabla productos
// ALTER TABLE productos ADD COLUMN contado TINYINT(1) DEFAULT 0;

if(!empty($data->id)) {
    $query = "UPDATE productos SET contado = :contado WHERE id = :id";
    $stmt = $db->prepare($query);
    
    $contado = isset($data->contado) ? $data->contado : 1;
    $stmt->bindParam(':contado', $contado);
    $stmt->bindParam(':id', $data->id);
    
    if($stmt->execute()) {
        echo json_encode(array('success' => true, 'message' => 'Estado de conteo actualizado'));
    } else {
        echo json_encode(array('success' => false, 'message' => 'Error al actualizar'));
    }
} else {
    echo json_encode(array('success' => false, 'message' => 'ID no proporcionado'));
}
?>