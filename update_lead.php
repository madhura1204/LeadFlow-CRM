<?php

header("Content-Type: application/json");

require_once "../config/database.php";

session_start();

if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized access"]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "PUT") {
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed"]);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);

$id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);
$name = trim($data["full_name"] ?? "");
$email = trim($data["email"] ?? "");
$phone = trim($data["phone"] ?? "");
$company = trim($data["company_name"] ?? "");
$source = trim($data["lead_source"] ?? "");
$status = trim($data["lead_status"] ?? "");

if (!$id || $name === "" || $email === "" ||
    $phone === "" || $source === "" || $status === "") {

    http_response_code(400);
    echo json_encode(["error" => "Please provide all required fields"]);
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

    $sql = "UPDATE leads SET
            full_name = ?,
            email = ?,
            phone = ?,
            company_name = ?,
            lead_source = ?,
            lead_status = ?
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $name,
        $email,
        $phone,
        $company,
        $source,
        $status,
        $id
    ]);

    if ($stmt->rowCount() === 0) {
        $check = $pdo->prepare("SELECT id FROM leads WHERE id = ?");
        $check->execute([$id]);

        if (!$check->fetch()) {
            http_response_code(404);
            echo json_encode(["error" => "Lead not found"]);
            exit();
        }
    }

    echo json_encode([
        "success" => true,
        "message" => "Lead updated successfully"
    ]);

} catch (PDOException $e) {

    http_response_code(500);
    echo json_encode(["error" => "Unable to update lead"]);

}

?>