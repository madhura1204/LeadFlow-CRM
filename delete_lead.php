<?php

header("Content-Type: application/json");

require_once "../config/database.php";

session_start();

if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized access"]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "DELETE") {
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed"]);
    exit();
}

$id = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT);

if (!$id) {
    http_response_code(400);
    echo json_encode(["error" => "Valid lead ID is required"]);
    exit();
}

try {

    $stmt = $pdo->prepare("DELETE FROM leads WHERE id = ?");
    $stmt->execute([$id]);

    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(["error" => "Lead not found"]);
        exit();
    }

    echo json_encode([
        "success" => true,
        "message" => "Lead deleted successfully"
    ]);

} catch (PDOException $e) {

    http_response_code(500);
    echo json_encode(["error" => "Unable to delete lead"]);

}

?>