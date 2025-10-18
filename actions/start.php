<?php
require_once __DIR__ . '/../includes/db.php';
$uuid = bin2hex(random_bytes(16));
$expires = date('Y-m-d H:i:s', strtotime('+30 days'));
$stmt = $pdo->prepare('INSERT INTO chats (uuid, expires_at) VALUES (?,?)');
$stmt->execute([$uuid,$expires]);
$chat_id = $pdo->lastInsertId();
header('Location: /chat/'.$chat_id);
