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
    $stmt = $conn->prepare("SELECT id,email,password,role FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password,$user['password'])) {
        echo json_encode(["success"=>false,"message"=>"Invalid credentials"]);
        exit;
    }

    $_SESSION['user'] = ["id"=>$user['id'],"email"=>$user['email'],"role"=>$user['role']];
    echo json_encode(["success"=>true,"message"=>"Logged in successfully"]);
} catch(PDOException $e){
    echo json_encode(["success"=>false,"message"=>$e->getMessage()]);
}
?>
