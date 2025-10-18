<?php
function pusher_trigger($channel,$event,$data){
  $cfg = require __DIR__ . '/config.php';
  $app_id=$cfg['pusher']['app_id']; $key=$cfg['pusher']['key']; $secret=$cfg['pusher']['secret']; $cluster=$cfg['pusher']['cluster'];
  if (!$app_id || !$key || !$secret) return false;
  $body = json_encode(['name'=>$event,'channels'=>[$channel],'data'=>json_encode($data)]);
  $path="/apps/{$app_id}/events"; $body_md5=md5($body); $timestamp=time();
  $string="POST\n{$path}\n{$timestamp}\n{$body_md5}"; $sig=hash_hmac('sha256',$string,$secret);
  $url = "https://api-{$cluster}.pusher.com{$path}";
  $ch = curl_init($url); curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json','X-Pusher-Key: '.$key,'X-Pusher-Timestamp: '.$timestamp,'X-Pusher-Signature: '.$sig]); curl_setopt($ch, CURLOPT_POST,true); curl_setopt($ch, CURLOPT_POSTFIELDS,$body); curl_setopt($ch, CURLOPT_RETURNTRANSFER,true);
  $res = curl_exec($ch); $err = curl_error($ch); curl_close($ch); return $res !== false && !$err;
}
