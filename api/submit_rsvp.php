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

    // Debug: Log received data (remove in production)
    error_log("Received RSVP data: " . json_encode($data));

    // Validate required fields including RSVP code
    if (
        !empty($data->rsvp_code) &&
        !empty($data->guest_name) &&
        isset($data->email) &&
        !empty($data->attendance_status)
    ) {
        // First, validate the RSVP code
        $code = strtoupper(htmlspecialchars(strip_tags($data->rsvp_code)));

        $codeQuery = "SELECT id, is_used, guest_name FROM rsvp_codes WHERE code = :code LIMIT 1";
        $codeStmt = $db->prepare($codeQuery);
        $codeStmt->bindParam(":code", $code);
        $codeStmt->execute();

        if ($codeStmt->rowCount() === 0) {
            http_response_code(400);
            echo json_encode(array("message" => "Invalid RSVP code. Please check your invitation card."));
            exit();
        }

        $codeData = $codeStmt->fetch(PDO::FETCH_ASSOC);

        if ($codeData['is_used'] == 1) {
            http_response_code(400);
            echo json_encode(array("message" => "This RSVP code has already been used. Contact us if you need to update your response."));
            exit();
        }
        try {
            // Start transaction
            $db->beginTransaction();

            // Calculate total number of guests (primary + additional)
            $additional_guests = isset($data->additional_guests) ? $data->additional_guests : array();
            $total_guests = 1 + count($additional_guests);

            // Insert primary RSVP with code
            $query = "INSERT INTO rsvp
                     (rsvp_code, guest_name, email, phone, attendance_status, number_of_guests, message)
                     VALUES
                     (:rsvp_code, :guest_name, :email, :phone, :attendance_status, :number_of_guests, :message)";

            $stmt = $db->prepare($query);

            // Sanitize and bind values
            $guest_name = htmlspecialchars(strip_tags($data->guest_name));
            $email = htmlspecialchars(strip_tags($data->email));
            $phone = htmlspecialchars(strip_tags($data->phone ?? ''));
            $attendance_status = htmlspecialchars(strip_tags($data->attendance_status));
            $message = htmlspecialchars(strip_tags($data->message ?? ''));

            $stmt->bindParam(":rsvp_code", $code);
            $stmt->bindParam(":guest_name", $guest_name);
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":phone", $phone);
            $stmt->bindParam(":attendance_status", $attendance_status);
            $stmt->bindParam(":number_of_guests", $total_guests);
            $stmt->bindParam(":message", $message);

            if ($stmt->execute()) {
                $rsvp_id = $db->lastInsertId();

                // Insert additional guests if any
                if (!empty($additional_guests)) {
                    $guestQuery = "INSERT INTO rsvp_additional_guests
                                  (rsvp_id, guest_name, age_group, email, phone, attendance_status)
                                  VALUES
                                  (:rsvp_id, :guest_name, :age_group, :email, :phone, :attendance_status)";

                    $guestStmt = $db->prepare($guestQuery);

                    foreach ($additional_guests as $guest) {
                        $add_guest_name = htmlspecialchars(strip_tags($guest->guest_name ?? ''));
                        $add_age_group = htmlspecialchars(strip_tags($guest->age_group ?? 'adult'));
                        $add_email = htmlspecialchars(strip_tags($guest->email ?? ''));
                        $add_phone = htmlspecialchars(strip_tags($guest->phone ?? ''));
                        $add_attendance = htmlspecialchars(strip_tags($guest->attendance_status ?? 'attending'));

                        if (!empty($add_guest_name)) {
                            $guestStmt->bindParam(":rsvp_id", $rsvp_id);
                            $guestStmt->bindParam(":guest_name", $add_guest_name);
                            $guestStmt->bindParam(":age_group", $add_age_group);
                            $guestStmt->bindParam(":email", $add_email);
                            $guestStmt->bindParam(":phone", $add_phone);
                            $guestStmt->bindParam(":attendance_status", $add_attendance);
                            $guestStmt->execute();
                        }
                    }
                }

                // Mark the code as used
                $updateCodeQuery = "UPDATE rsvp_codes
                                   SET is_used = 1, used_at = NOW(), rsvp_id = :rsvp_id
                                   WHERE code = :code";
                $updateStmt = $db->prepare($updateCodeQuery);
                $updateStmt->bindParam(":rsvp_id", $rsvp_id);
                $updateStmt->bindParam(":code", $code);
                $updateStmt->execute();

                // Commit transaction
                $db->commit();

                $successMessage = "RSVP submitted successfully! Thank you for confirming";
                if ($total_guests > 1) {
                    $successMessage .= " for you and your " . ($total_guests - 1) . " guest(s)";
                }
                $successMessage .= ".";

                http_response_code(201);
                echo json_encode(array(
                    "success" => true,
                    "message" => $successMessage,
                    "rsvp_id" => $rsvp_id,
                    "total_guests" => $total_guests
                ));
            } else {
                $db->rollBack();
                http_response_code(503);
                echo json_encode(array(
                    "success" => false,
                    "message" => "Unable to submit RSVP."
                ));
            }
        } catch(Exception $e) {
            $db->rollBack();
            http_response_code(500);
            echo json_encode(array(
                "success" => false,
                "message" => "Error: " . $e->getMessage()
            ));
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
