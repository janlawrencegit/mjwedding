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

// POST - Add new color
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"));

    if (!empty($data->color_hex) && !empty($data->gender)) {
        try {
            $query = "INSERT INTO color_palette (color_hex, color_name, gender, display_order)
                     VALUES (:color_hex, :color_name, :gender, :display_order)";

            $stmt = $db->prepare($query);

            $color_hex = htmlspecialchars(strip_tags($data->color_hex));
            $color_name = htmlspecialchars(strip_tags($data->color_name ?? ''));
            $gender = htmlspecialchars(strip_tags($data->gender));
            $display_order = intval($data->display_order ?? 0);

            $stmt->bindParam(":color_hex", $color_hex);
            $stmt->bindParam(":color_name", $color_name);
            $stmt->bindParam(":gender", $gender);
            $stmt->bindParam(":display_order", $display_order);

            if ($stmt->execute()) {
                http_response_code(201);
                echo json_encode(["message" => "Color added successfully."]);
            } else {
                http_response_code(500);
                echo json_encode(["message" => "Unable to add color."]);
            }
        } catch(Exception $e) {
            http_response_code(500);
            echo json_encode(["message" => "Error: " . $e->getMessage()]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["message" => "Missing required fields."]);
    }
}

// DELETE - Remove color
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $id = $_GET['id'] ?? null;

    if ($id && is_numeric($id)) {
        try {
            $query = "DELETE FROM color_palette WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(":id", $id);

            if ($stmt->execute()) {
                http_response_code(200);
                echo json_encode(["message" => "Color deleted successfully."]);
            } else {
                http_response_code(500);
                echo json_encode(["message" => "Unable to delete color."]);
            }
        } catch(Exception $e) {
            http_response_code(500);
            echo json_encode(["message" => "Error: " . $e->getMessage()]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["message" => "Invalid ID."]);
    }
}

else {
    http_response_code(405);
    echo json_encode(["message" => "Method not allowed."]);
}
?>
