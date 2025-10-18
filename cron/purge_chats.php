<?php
// Run daily via cron: php /path/to/telemed/purge_chats.php
require __DIR__ . '/../includes/db.php';
$cfg = require __DIR__ . '/../includes/config.php';
$days = $cfg['chat_retention_days'] ?? 30;
$stmt = $pdo->prepare('SELECT id FROM chats WHERE expires_at < NOW()'); $stmt->execute(); $rows=$stmt->fetchAll();
foreach($rows as $r){ $pdo->prepare('DELETE FROM messages WHERE chat_id=?')->execute([$r['id']]); $pdo->prepare('DELETE FROM chats WHERE id=?')->execute([$r['id']]); }
echo 'purged: '.count($rows)."\n";
