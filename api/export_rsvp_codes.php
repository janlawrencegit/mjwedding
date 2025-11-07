<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(401);
    echo "Unauthorized access.";
    exit();
}

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Fetch all codes
$sql = "SELECT code, guest_name, email, is_used, used_at, created_at, notes
        FROM rsvp_codes
        ORDER BY created_at DESC";
$result = $db->query($sql);
$codes = $result->fetchAll(PDO::FETCH_ASSOC);

// Set headers for CSV download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=rsvp_codes_' . date('Y-m-d') . '.csv');

// Create output stream
$output = fopen('php://output', 'w');

// Add CSV headers
fputcsv($output, ['Code', 'Guest Name', 'Email', 'Status', 'Used At', 'Created At', 'Notes']);

// Add data rows
foreach ($codes as $code) {
    fputcsv($output, [
        $code['code'],
        $code['guest_name'],
        $code['email'] ?? '',
        $code['is_used'] ? 'Used' : 'Unused',
        $code['used_at'] ?? '',
        $code['created_at'],
        $code['notes'] ?? ''
    ]);
}

fclose($output);
