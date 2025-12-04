<?php
// Prevent any output before JSON
ob_start();
error_reporting(0);
ini_set('display_errors', 0);

session_start();
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    ob_clean();
    http_response_code(401);
    echo json_encode(["message" => "Unauthorized access."]);
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Accept both DELETE and POST methods for compatibility
if ($_SERVER['REQUEST_METHOD'] === 'DELETE' || $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get ID from GET parameter (DELETE) or POST body (POST)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = json_decode(file_get_contents("php://input"), true);
        $id = $data['id'] ?? $_GET['id'] ?? null;
    } else {
        $id = $_GET['id'] ?? null;
    }

    if (!$id || !is_numeric($id)) {
        ob_clean();
        http_response_code(400);
        echo json_encode(["message" => "Invalid ID."]);
        exit();
    }

    try {
        // Check if code is already used
        $checkQuery = "SELECT is_used FROM rsvp_codes WHERE id = :id LIMIT 1";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->bindParam(":id", $id);
        $checkStmt->execute();

        if ($checkStmt->rowCount() === 0) {
            ob_clean();
            http_response_code(404);
            echo json_encode(["message" => "Code not found."]);
            exit();
        }

        $codeData = $checkStmt->fetch(PDO::FETCH_ASSOC);

        // Delete the code (allow deletion of used codes)
        $deleteQuery = "DELETE FROM rsvp_codes WHERE id = :id";
        $deleteStmt = $db->prepare($deleteQuery);
        $deleteStmt->bindParam(":id", $id);

        if ($deleteStmt->execute()) {
            ob_clean();
            http_response_code(200);
            echo json_encode(["success" => true, "message" => "Code deleted successfully."]);
        } else {
            ob_clean();
            http_response_code(500);
            echo json_encode(["success" => false, "message" => "Unable to delete code."]);
        }
    } catch(Exception $e) {
        ob_clean();
        http_response_code(500);
        echo json_encode(["message" => "Error: " . $e->getMessage()]);
    }
} else {
    ob_clean();
    http_response_code(405);
    echo json_encode(["message" => "Method not allowed."]);
}

// End output buffering and send output
ob_end_flush();
