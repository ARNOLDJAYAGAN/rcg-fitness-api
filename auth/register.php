<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

session_start();
include "../db.php";

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

$data = json_decode(file_get_contents('php://input'), true);
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';

if (!$email || !$password) {
    echo json_encode(["success"=>false,"message"=>"Email and password required"]);
    exit;
}

try {
    $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) { echo json_encode(["success"=>false,"message"=>"Email exists"]); exit; }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (email,password,role) VALUES (?,?,'user')");
    $stmt->execute([$email,$hash]);

    $_SESSION['user'] = ["id"=>$conn->lastInsertId(),"email"=>$email,"role"=>"user"];
    echo json_encode(["success"=>true,"message"=>"Registered successfully"]);
} catch(PDOException $e) {
    echo json_encode(["success"=>false,"message"=>$e->getMessage()]);
}
?>
