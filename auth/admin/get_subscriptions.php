<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

session_start();
include "../db.php";

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin'){
    echo json_encode(["success"=>false,"message"=>"Unauthorized"]);
    exit;
}

try {
    $stmt = $conn->prepare("SELECT s.*, u.email FROM subscriptions s JOIN users u ON s.userId=u.id ORDER BY subscribedAt DESC");
    $stmt->execute();
    $subs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(["success"=>true,"subscriptions"=>$subs]);
} catch(PDOException $e){
    echo json_encode(["success"=>false,"message"=>$e->getMessage()]);
}
?>
