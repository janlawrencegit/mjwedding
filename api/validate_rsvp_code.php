<?php
// Suppress all errors from being displayed
ini_set('display_errors', 0);
error_reporting(0);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

try {
    $db = new Database();
    $conn = $db->getConnection();

    // Get the RSVP code from request
    $code = isset($_GET['code']) ? strtoupper(trim($_GET['code'])) : '';

    if (empty($code)) {
        echo json_encode([
            'success' => false,
            'message' => 'Please enter an RSVP code'
        ]);
        exit;
    }

    // Check if code exists in database
    $sql = "SELECT
                code,
                guest_name,
                email,
                is_used,
                allowed_guests,
                used_at,
                rsvp_id
            FROM rsvp_codes
            WHERE code = :code";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':code', $code);
    $stmt->execute();

    $rsvpCode = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$rsvpCode) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid RSVP code. Please check your code and try again.'
        ]);
        exit;
    }

    // Check if code has already been used
    if ($rsvpCode['is_used']) {
        echo json_encode([
            'success' => false,
            'message' => 'This RSVP code has already been used on ' . date('F j, Y', strtotime($rsvpCode['used_at'])),
            'is_used' => true
        ]);
        exit;
    }

    // Code is valid and available
    echo json_encode([
        'success' => true,
        'message' => 'RSVP code validated successfully!',
        'data' => [
            'code' => $rsvpCode['code'],
            'guest_name' => $rsvpCode['guest_name'],
            'email' => $rsvpCode['email'],
            'allowed_guests' => (int)$rsvpCode['allowed_guests']
        ]
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
