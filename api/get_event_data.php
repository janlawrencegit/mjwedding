<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$response = array();

try {
    // Get Event Info
    $query = "SELECT * FROM event_info ORDER BY id DESC LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $response['event_info'] = $stmt->fetch(PDO::FETCH_ASSOC);

    // Get Attire Info
    $query = "SELECT * FROM attire ORDER BY id DESC LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $response['attire'] = $stmt->fetch(PDO::FETCH_ASSOC);

    // Get Location
    $query = "SELECT * FROM location ORDER BY id DESC LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $response['location'] = $stmt->fetch(PDO::FETCH_ASSOC);

    // Get Gallery Images
    $query = "SELECT * FROM gallery WHERE is_active = 1 ORDER BY display_order ASC";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $gallery = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $response['gallery'] = $gallery ? $gallery : array(); // Ensure it's always an array

    // Get Timeline
    $query = "SELECT * FROM timeline ORDER BY display_order ASC";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $response['timeline'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get Guests
    $query = "SELECT * FROM guests WHERE is_visible = 1 ORDER BY display_order ASC";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $response['guests'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    http_response_code(200);
    echo json_encode($response);
} catch(Exception $e) {
    http_response_code(500);
    echo json_encode(array("message" => "Error: " . $e->getMessage()));
}
?>
