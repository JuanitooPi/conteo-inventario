<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$response = array(
    'success' => true,
    'data' => array(
        'anios' => array()
    )
);

try {
    // Verificar si la conexión es exitosa
    if (!$db) {
        throw new Exception("Error de conexión a la base de datos");
    }

    // Obtener años únicos de todas las fuentes
    $query = "SELECT DISTINCT anio FROM (
                SELECT YEAR(fecha) as anio FROM ventas WHERE estado = 'ACTIVA'
                UNION
                SELECT YEAR(fecha) as anio FROM compras
                UNION
                SELECT YEAR(fecha_conteo) as anio FROM conteos_inventario
                UNION
                SELECT YEAR(CURDATE()) as anio
              ) as años
              WHERE anio IS NOT NULL
              ORDER BY anio DESC";
    
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $anios = array();
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $anios[] = (int)$row['anio'];
    }
    
    // Si no hay años en las tablas, al menos mostrar años recientes
    if(empty($anios)) {
        $anio_actual = (int)date('Y');
        $anios = array($anio_actual, $anio_actual - 1, $anio_actual - 2);
    }
    
    $response['data']['anios'] = $anios;
    
} catch(Exception $e) {
    $response['success'] = false;
    $response['message'] = 'Error: ' . $e->getMessage();
    
    // Fallback a años básicos
    $anio_actual = (int)date('Y');
    $response['data']['anios'] = array($anio_actual, $anio_actual - 1);
}

echo json_encode($response);
?>