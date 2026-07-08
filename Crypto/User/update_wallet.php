<?php
session_start();
include '../../Backend/db.php';  // Adjust path as needed

header('Content-Type: application/json');

if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode(['error' => 'User not authenticated']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['wallet_address']) || !preg_match('/^0x[a-fA-F0-9]{40}$/', $data['wallet_address'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid or missing wallet address']);
        exit;
    }

    if (!isset($data['balance']) || !is_numeric($data['balance'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid or missing balance']);
        exit;
    }

    $wallet_address = $data['wallet_address'];
    $balance = $data['balance'];
    $user_id = $_SESSION["user_id"];

    $stmt = $conn->prepare("UPDATE users SET wallet_address = ?, balance = ? WHERE id = ?");
    $stmt->bind_param('sdi', $wallet_address, $balance, $user_id);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Database update failed']);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Invalid request method']);
}
?>
