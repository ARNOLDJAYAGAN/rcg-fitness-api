<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

session_start();
include "../db.php";

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

if(!isset($_SESSION['user'])){
    echo json_encode(["success"=>false,"message"=>"Not logged in"]);
    exit;
}

try {
    $stmt = $conn->prepare("SELECT * FROM subscriptions WHERE userId=? ORDER BY subscribedAt DESC LIMIT 1");
    $stmt->execute([$_SESSION['user']['id']]);
    $sub = $stmt->fetch(PDO::FETCH_ASSOC);
    echo json_encode(["success"=>true,"subscription"=>$sub]);
} catch(PDOException $e){
    echo json_encode(["success"=>false,"message"=>$e->getMessage()]);
}
?>
