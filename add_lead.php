<?php

header("Content-Type: application/json");

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed"]);
    exit();
}

// Check login session
session_start();

if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode(["error" => "Please login first"]);
    exit();
}

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid JSON data"]);
    exit();
}

// Get form values
$name = trim($data["full_name"] ?? "");
$email = trim($data["email"] ?? "");
$phone = trim($data["phone"] ?? "");
$company = trim($data["company_name"] ?? "");
$source = trim($data["lead_source"] ?? "");
$status = trim($data["lead_status"] ?? "New");

// Validate required fields
if ($name === "" || $email === "" || $phone === "" || $source === "") {
    http_response_code(400);
    echo json_encode(["error" => "Please fill all required fields"]);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid email address"]);
    exit();
}

$allowedStatuses = [
    "New", "Contacted", "Interested", "Converted", "Lost"
];

if (!in_array($status, $allowedStatuses, true)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid lead status"]);
    exit();
}

try {

    $sql = "INSERT INTO leads
            (full_name, email, phone, company_name, lead_source, lead_status)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $name,
        $email,
        $phone,
        $company,
        $source,
        $status
    ]);

    http_response_code(201);

    echo json_encode([
        "success" => true,
        "message" => "Lead added successfully",
        "lead_id" => $pdo->lastInsertId()
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "error" => "Unable to add lead"
    ]);

}

?>