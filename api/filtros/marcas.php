<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$query = "SELECT id, nombre FROM marcas ORDER BY nombre ASC";
$stmt = $db->prepare($query);
$stmt->execute();

$marcas = array();
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    array_push($marcas, $row);
}

echo json_encode(array(
    'success' => true, 
    'data' => $marcas
));
?>