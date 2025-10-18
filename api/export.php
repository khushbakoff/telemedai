<?php
require_once __DIR__ . '/../includes/db.php';
$chat_id = intval($_GET['chat']);
$stmt = $pdo->prepare('SELECT * FROM chats WHERE id=?'); $stmt->execute([$chat_id]); $chat=$stmt->fetch();
if (!$chat) { http_response_code(404); echo 'Chat not found'; exit; }
$stmt = $pdo->prepare('SELECT * FROM messages WHERE chat_id=? ORDER BY created_at ASC'); $stmt->execute([$chat_id]); $msgs=$stmt->fetchAll();
?><!doctype html><html><head><meta charset='utf-8'><title>Chat Export</title></head><body><h2>Chat Export - <?php echo htmlspecialchars($chat['uuid']);?></h2><?php foreach($msgs as $m){ echo '<div><strong>'.htmlspecialchars($m['sender']).':</strong> '.nl2br(htmlspecialchars($m['content'])).'</div>'; } ?></body></html>
