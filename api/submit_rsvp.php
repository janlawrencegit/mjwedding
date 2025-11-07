<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get posted data
    $data = json_decode(file_get_contents("php://input"));

    // Validate required fields
    if (
        !empty($data->guest_name) &&
        !empty($data->email) &&
        !empty($data->attendance_status)
    ) {
        try {
            $query = "INSERT INTO rsvp
                     (guest_name, email, phone, attendance_status, number_of_guests, message)
                     VALUES
                     (:guest_name, :email, :phone, :attendance_status, :number_of_guests, :message)";

            $stmt = $db->prepare($query);

            // Sanitize and bind values
            $guest_name = htmlspecialchars(strip_tags($data->guest_name));
            $email = htmlspecialchars(strip_tags($data->email));
            $phone = htmlspecialchars(strip_tags($data->phone ?? ''));
            $attendance_status = htmlspecialchars(strip_tags($data->attendance_status));
            $number_of_guests = htmlspecialchars(strip_tags($data->number_of_guests ?? 1));
            $message = htmlspecialchars(strip_tags($data->message ?? ''));

            $stmt->bindParam(":guest_name", $guest_name);
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":phone", $phone);
            $stmt->bindParam(":attendance_status", $attendance_status);
            $stmt->bindParam(":number_of_guests", $number_of_guests);
            $stmt->bindParam(":message", $message);

            if ($stmt->execute()) {
                http_response_code(201);
                echo json_encode(array("message" => "RSVP submitted successfully. Thank you!"));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Unable to submit RSVP."));
            }
        } catch(Exception $e) {
            http_response_code(500);
            echo json_encode(array("message" => "Error: " . $e->getMessage()));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("message" => "Unable to submit RSVP. Required data is missing."));
    }
} else {
    http_response_code(405);
    echo json_encode(array("message" => "Method not allowed."));
}
?>
