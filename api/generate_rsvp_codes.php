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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"));

    // Single code generation
    if (isset($data->guest_name) && !empty($data->guest_name)) {
        $guestName = htmlspecialchars(strip_tags($data->guest_name));
        $email = htmlspecialchars(strip_tags($data->email ?? ''));
        $notes = htmlspecialchars(strip_tags($data->notes ?? ''));
        $allowedGuests = isset($data->allowed_guests) ? intval($data->allowed_guests) : 1;

        // Validate allowed_guests range
        if ($allowedGuests < 1) $allowedGuests = 1;
        if ($allowedGuests > 10) $allowedGuests = 10; // Max 10 guests per code

        // Generate unique code
        $code = generateUniqueCode($db);

        try {
            $query = "INSERT INTO rsvp_codes (code, guest_name, email, notes, allowed_guests)
                     VALUES (:code, :guest_name, :email, :notes, :allowed_guests)";

            $stmt = $db->prepare($query);
            $stmt->bindParam(":code", $code);
            $stmt->bindParam(":guest_name", $guestName);
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":notes", $notes);
            $stmt->bindParam(":allowed_guests", $allowedGuests);

            if ($stmt->execute()) {
                http_response_code(201);
                echo json_encode([
                    "message" => "RSVP code generated successfully.",
                    "code" => $code,
                    "guest_name" => $guestName
                ]);
            } else {
                http_response_code(500);
                echo json_encode(["message" => "Unable to generate code."]);
            }
        } catch(Exception $e) {
            http_response_code(500);
            echo json_encode(["message" => "Error: " . $e->getMessage()]);
        }
    }
    // Bulk code generation
    elseif (isset($data->guests) && is_array($data->guests)) {
        $generatedCodes = [];
        $errors = [];

        try {
            $db->beginTransaction();

            foreach ($data->guests as $guest) {
                if (empty($guest->name)) {
                    $errors[] = "Skipped guest with empty name.";
                    continue;
                }

                $guestName = htmlspecialchars(strip_tags($guest->name));
                $email = htmlspecialchars(strip_tags($guest->email ?? ''));
                $notes = htmlspecialchars(strip_tags($guest->notes ?? ''));
                $allowedGuests = isset($guest->allowed_guests) ? intval($guest->allowed_guests) : 1;

                // Validate allowed_guests range
                if ($allowedGuests < 1) $allowedGuests = 1;
                if ($allowedGuests > 10) $allowedGuests = 10;

                $code = generateUniqueCode($db);

                $query = "INSERT INTO rsvp_codes (code, guest_name, email, notes, allowed_guests)
                         VALUES (:code, :guest_name, :email, :notes, :allowed_guests)";

                $stmt = $db->prepare($query);
                $stmt->bindParam(":code", $code);
                $stmt->bindParam(":guest_name", $guestName);
                $stmt->bindParam(":email", $email);
                $stmt->bindParam(":notes", $notes);
                $stmt->bindParam(":allowed_guests", $allowedGuests);

                if ($stmt->execute()) {
                    $generatedCodes[] = [
                        "code" => $code,
                        "guest_name" => $guestName,
                        "email" => $email
                    ];
                } else {
                    $errors[] = "Failed to generate code for: " . $guestName;
                }
            }

            $db->commit();

            http_response_code(201);
            echo json_encode([
                "message" => "Bulk codes generated successfully.",
                "generated_count" => count($generatedCodes),
                "codes" => $generatedCodes,
                "errors" => $errors
            ]);
        } catch(Exception $e) {
            $db->rollBack();
            http_response_code(500);
            echo json_encode(["message" => "Error: " . $e->getMessage()]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["message" => "Invalid request data."]);
    }
} else {
    http_response_code(405);
    echo json_encode(["message" => "Method not allowed."]);
}

// Helper function to generate unique code
function generateUniqueCode($db) {
    $attempts = 0;
    $maxAttempts = 10;

    do {
        // Generate format: MJWED-XXXYYY (X = letters, Y = numbers)
        $letters = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 3));
        $numbers = substr(str_shuffle('0123456789'), 0, 3);
        $code = 'MJWED-' . $letters . $numbers;

        // Check if code exists
        $checkQuery = "SELECT id FROM rsvp_codes WHERE code = :code LIMIT 1";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->bindParam(":code", $code);
        $checkStmt->execute();

        if ($checkStmt->rowCount() === 0) {
            return $code;
        }

        $attempts++;
    } while ($attempts < $maxAttempts);

    // Fallback: use uniqid if random generation fails
    return 'MJWED-' . strtoupper(substr(uniqid(), -6));
}
