<?php
$env = __DIR__ . '/../.env';
if (file_exists($env)) {
  $lines = file($env, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
  foreach ($lines as $line) {
    if (strpos(trim($line),'#')===0) continue;
    putenv($line);
  }
}
return [
  'app_url' => getenv('APP_URL') ?: 'http://localhost',
  'db_dsn' => getenv('DB_DSN') ?: 'mysql:host=127.0.0.1;dbname=telemed;charset=utf8mb4',
  'db_user' => getenv('DB_USER') ?: 'root',
  'db_pass' => getenv('DB_PASS') ?: '',
  'openai_key' => getenv('OPENAI_API_KEY') ?: '',
  'pusher' => ['app_id'=>getenv('PUSHER_APP_ID')?:'','key'=>getenv('PUSHER_KEY')?:'','secret'=>getenv('PUSHER_SECRET')?:'','cluster'=>getenv('PUSHER_CLUSTER')?:'mt1'],
  'chat_retention_days' => intval(getenv('CHAT_RETENTION_DAYS')?:30)
];
