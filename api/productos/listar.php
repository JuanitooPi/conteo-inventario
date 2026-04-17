<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Obtener parámetros
$search = isset($_GET['search']) ? $_GET['search'] : '';
$categoria_id = isset($_GET['categoria_id']) ? $_GET['categoria_id'] : '';
$marca_id = isset($_GET['marca_id']) ? $_GET['marca_id'] : '';
$conteo = isset($_GET['conteo']) ? $_GET['conteo'] : '';

// Construir query
$query = "SELECT p.*, c.nombre as categoria_nombre, m.nombre as marca_nombre 
          FROM productos p 
          LEFT JOIN categorias c ON p.categoria_id = c.id 
          LEFT JOIN marcas m ON p.marca_id = m.id 
          WHERE 1=1";

$params = array();

if(!empty($search)) {
    $query .= " AND (p.codigo LIKE :search OR p.nombre LIKE :search)";
    $params[':search'] = "%$search%";
}

if(!empty($categoria_id)) {
    $query .= " AND p.categoria_id = :categoria_id";
    $params[':categoria_id'] = $categoria_id;
}

if(!empty($marca_id)) {
    $query .= " AND p.marca_id = :marca_id";
    $params[':marca_id'] = $marca_id;
}

if($conteo === 'contados') {
    $query .= " AND p.contado = 1";
} elseif($conteo === 'pendientes') {
    $query .= " AND (p.contado = 0 OR p.contado IS NULL)";
}

$query .= " ORDER BY p.nombre ASC";

$stmt = $db->prepare($query);

foreach($params as $key => $value) {
    $stmt->bindValue($key, $value);
}

$stmt->execute();

$productos = array();
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $producto = array(
        'id' => $row['id'],
        'codigo' => $row['codigo'],
        'nombre' => $row['nombre'],
        'categoria_id' => $row['categoria_id'],
        'categoria_nombre' => $row['categoria_nombre'],
        'marca_id' => $row['marca_id'],
        'marca_nombre' => $row['marca_nombre'],
        'precio_costo' => $row['precio_costo'],
        'precio_venta' => $row['precio_venta'],
        'stock' => $row['stock'],
        'contado' => (int)$row['contado']
    );
    array_push($productos, $producto);
}

echo json_encode(array(
    'success' => true,
    'data' => $productos,
    'total' => count($productos)
));
?>