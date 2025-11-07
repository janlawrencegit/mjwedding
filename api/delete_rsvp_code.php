<?php
session_start();
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(["message" => "Unauthorized access."]);
    exit();
}

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $id = $_GET['id'] ?? null;

    if (!$id || !is_numeric($id)) {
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
            http_response_code(404);
            echo json_encode(["message" => "Code not found."]);
            exit();
        }

        $codeData = $checkStmt->fetch(PDO::FETCH_ASSOC);

        if ($codeData['is_used'] == 1) {
            http_response_code(400);
            echo json_encode(["message" => "Cannot delete used code."]);
            exit();
        }

        // Delete the code
        $deleteQuery = "DELETE FROM rsvp_codes WHERE id = :id";
        $deleteStmt = $db->prepare($deleteQuery);
        $deleteStmt->bindParam(":id", $id);

        if ($deleteStmt->execute()) {
            http_response_code(200);
            echo json_encode(["message" => "Code deleted successfully."]);
        } else {
            http_response_code(500);
            echo json_encode(["message" => "Unable to delete code."]);
        }
    } catch(Exception $e) {
        http_response_code(500);
        echo json_encode(["message" => "Error: " . $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(["message" => "Method not allowed."]);
}
