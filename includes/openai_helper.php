<?php
function openai_chat($messages){
  $cfg = require __DIR__ . '/config.php';
  $key = $cfg['openai_key'];
  if (!$key) return ['error'=>'no_openai_key'];
  $payload = ['model'=>'gpt-4o-mini','messages'=>$messages,'max_tokens'=>400];
  $ch = curl_init('https://api.openai.com/v1/chat/completions');
  curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json','Authorization: Bearer '.$key]);
  curl_setopt($ch, CURLOPT_POST, true); curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload)); curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); $res = curl_exec($ch); $err = curl_error($ch); curl_close($ch);
  if ($err) return ['error'=>$err];
  return json_decode($res, true);
}
