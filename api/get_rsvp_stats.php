<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$response = array();

try {
    // Get statistics
    $query = "SELECT
                COUNT(*) as total,
                SUM(CASE WHEN attendance_status = 'attending' THEN 1 ELSE 0 END) as attending,
                SUM(CASE WHEN attendance_status = 'not_attending' THEN 1 ELSE 0 END) as not_attending,
                SUM(CASE WHEN attendance_status = 'maybe' THEN 1 ELSE 0 END) as maybe,
                SUM(CASE WHEN attendance_status = 'attending' THEN number_of_guests ELSE 0 END) as total_guests
              FROM rsvp";

    $stmt = $db->prepare($query);
    $stmt->execute();
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);

    $response['stats'] = array(
        'total' => (int)$stats['total'],
        'attending' => (int)$stats['attending'],
        'not_attending' => (int)$stats['not_attending'],
        'maybe' => (int)$stats['maybe'],
        'total_guests' => (int)$stats['total_guests']
    );

    // Get recent RSVPs
    $query = "SELECT * FROM rsvp ORDER BY submitted_at DESC LIMIT 10";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $response['recent'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    http_response_code(200);
    echo json_encode($response);
} catch(Exception $e) {
    http_response_code(500);
    echo json_encode(array("message" => "Error: " . $e->getMessage()));
}
?>
