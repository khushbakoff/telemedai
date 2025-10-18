<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/openai_helper.php';
$chat_id = intval($_GET['chat']);
$input = json_decode(file_get_contents('php://input'), true);
$content = $input['content'] ?? null;
if (!$content) { http_response_code(400); echo json_encode(['error'=>'missing']); exit; }
$stmt = $pdo->prepare('INSERT INTO messages (chat_id,sender,content,content_type) VALUES (?,?,?,?)');
$stmt->execute([$chat_id,'patient',$content,'text']);
$messages = [['role'=>'system','content'=>'You are an assistant that helps route patients to appropriate doctors.'] , ['role'=>'user','content'=>$content]];
$resp = openai_chat($messages);
$ai_text = '(local-mock) We recommend consulting a specialist.';
if (is_array($resp) && isset($resp['choices'][0]['message']['content'])){
  $ai_text = $resp['choices'][0]['message']['content'];
}
$stmt2 = $pdo->prepare('INSERT INTO messages (chat_id,sender,content,content_type) VALUES (?,?,?,?)');
$stmt2->execute([$chat_id,'system',$ai_text,'text']);
echo json_encode(['status'=>'ok','ai'=>$ai_text]);
