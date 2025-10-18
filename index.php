<?php
// Simple router for TeleMedAI self-contained app
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($uri === '/' || $uri === '/index.php') { require __DIR__ . '/views/index.php'; exit; }
if ($uri === '/start' && $_SERVER['REQUEST_METHOD']==='POST') { require __DIR__ . '/actions/start.php'; exit; }
if (preg_match('#^/chat/(\d+)$#', $uri, $m)) { $_GET['chat'] = $m[1]; require __DIR__ . '/views/chat.php'; exit; }
if (preg_match('#^/api/chat/(\d+)/message$#', $uri, $m) && $_SERVER['REQUEST_METHOD']==='POST') { $_GET['chat'] = $m[1]; require __DIR__ . '/api/chat_message.php'; exit; }
if (preg_match('#^/api/doctors/suggest$#', $uri)) { require __DIR__ . '/api/doctors_suggest.php'; exit; }
if (preg_match('#^/api/chat/(\d+)/upload$#', $uri, $m) && $_SERVER['REQUEST_METHOD']==='POST') { $_GET['chat'] = $m[1]; require __DIR__ . '/api/upload.php'; exit; }
if (preg_match('#^/api/chat/(\d+)/export$#', $uri, $m)) { $_GET['chat'] = $m[1]; require __DIR__ . '/api/export.php'; exit; }
http_response_code(404); echo 'Not found';