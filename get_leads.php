<?php

header("Content-Type: application/json; charset=UTF-8");

session_start();

if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "error" => "Unauthorized access"
    ]);
    exit();
}

require_once "../config/database.php";

try {

    // Get search and filter values
    $search = trim($_GET["search"] ?? "");
    $status = trim($_GET["status"] ?? "");

    // Fetch leads
    $sql = "SELECT * FROM leads WHERE 1=1";
    $params = [];

    if ($search !== "") {

        $sql .= " AND (
            full_name LIKE ?
            OR email LIKE ?
            OR company_name LIKE ?
        )";

        $keyword = "%" . $search . "%";

        $params[] = $keyword;
        $params[] = $keyword;
        $params[] = $keyword;
    }

    $allowedStatuses = [
        "New",
        "Contacted",
        "Interested",
        "Converted",
        "Lost"
    ];

    if ($status !== "") {

        if (!in_array($status, $allowedStatuses, true)) {
            http_response_code(400);

            echo json_encode([
                "success" => false,
                "error" => "Invalid status"
            ]);

            exit();
        }

        $sql .= " AND lead_status = ?";
        $params[] = $status;
    }

    $sql .= " ORDER BY created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $leads = $stmt->fetchAll();

    // Get overall dashboard statistics
    $statsQuery = $pdo->query("
        SELECT
            COUNT(*) AS total,
            COALESCE(SUM(lead_status = 'New'), 0) AS new_leads,
            COALESCE(SUM(lead_status = 'Contacted'), 0) AS contacted_leads,
            COALESCE(SUM(lead_status = 'Converted'), 0) AS converted_leads
        FROM leads
    ");

    $stats = $statsQuery->fetch();

    // Send one JSON response
    echo json_encode([
        "success" => true,
        "total" => count($leads),
        "leads" => $leads,
        "stats" => $stats
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "error" => "Unable to retrieve leads"
    ]);

}