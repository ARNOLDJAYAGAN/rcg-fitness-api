<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

session_start();

if(isset($_SESSION['user'])){
    $user = $_SESSION['user'];
    include "../db.php";

    // Get membership status from DB
    $stmt = $conn->prepare("SELECT status FROM subscriptions WHERE userId = ?");
    $stmt->execute([$user['id']]);
    $sub = $stmt->fetch(PDO::FETCH_ASSOC);

    $membershipStatus = $sub['status'] ?? null;

    echo json_encode([
        "loggedIn" => true,
        "user" => [
            "id" => $user['id'],
            "email" => $user['email'],
            "role" => $user['role'],
            "membershipStatus" => $membershipStatus
        ]
    ]);
} else {
    echo json_encode([
        "loggedIn" => false,
        "user" => null
    ]);
}
?>
