<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

session_start();
include "../db.php";

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin'){
    echo json_encode(["success"=>false,"message"=>"Unauthorized"]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'] ?? null;
if(!$id){
    echo json_encode(["success"=>false,"message"=>"Subscription ID required"]);
    exit;
}

try{
    $stmt = $conn->prepare("UPDATE subscriptions SET status='active' WHERE id=?");
    $stmt->execute([$id]);
    echo json_encode(["success"=>true,"message"=>"Subscription approved"]);
}catch(PDOException $e){
    echo json_encode(["success"=>false,"message"=>$e->getMessage()]);
}
?>
