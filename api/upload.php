<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
$chat_id = intval($_GET['chat']);
if (!isset($_FILES['file'])) { http_response_code(400); echo json_encode(['error'=>'nofile']); exit; }
$dir = ensure_upload_dir();
$fn = basename($_FILES['file']['name']);
$target = $dir . '/' . time() . '_' . preg_replace('/[^A-Za-z0-9\._-]/','_', $fn);
if (!move_uploaded_file($_FILES['file']['tmp_name'], $target)) { http_response_code(500); echo json_encode(['error'=>'movefail']); exit; }
$stmt = $pdo->prepare('INSERT INTO messages (chat_id,sender,content,content_type) VALUES (?,?,?,?)');
$stmt->execute([$chat_id,'patient',$target,'file']);
echo json_encode(['status'=>'ok','path'=>$target]);
