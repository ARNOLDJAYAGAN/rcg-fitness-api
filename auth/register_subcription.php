<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

session_start();
include "../db.php";

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

if(!isset($_SESSION['user'])){
    echo json_encode(["success"=>false,"message"=>"Not logged in"]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$plan = $data['plan'] ?? '';
$price = $data['price'] ?? '';

if(!$plan || !$price){
    echo json_encode(["success"=>false,"message"=>"Plan and price required"]);
    exit;
}

try {
    $stmt = $conn->prepare("INSERT INTO subscriptions (userId,plan,price,status) VALUES (?,?,?, 'pending')");
    $stmt->execute([$_SESSION['user']['id'], $plan, $price]);
    echo json_encode(["success"=>true,"message"=>"Subscription pending"]);
} catch(PDOException $e){
    echo json_encode(["success"=>false,"message"=>$e->getMessage()]);
}
?>
