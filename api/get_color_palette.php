<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

try {
    $query = "SELECT * FROM color_palette WHERE is_active = 1 ORDER BY display_order ASC";
    $stmt = $db->prepare($query);
    $stmt->execute();

    $colors = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Group by gender
    $result = [
        'male' => [],
        'female' => [],
        'both' => []
    ];

    foreach ($colors as $color) {
        $result[$color['gender']][] = $color;
    }

    http_response_code(200);
    echo json_encode($result);

} catch(Exception $e) {
    http_response_code(500);
    echo json_encode(["message" => "Error: " . $e->getMessage()]);
}
?>
