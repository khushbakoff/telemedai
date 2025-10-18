<?php
function json_response($data,$code=200){ header('Content-Type: application/json'); http_response_code($code); echo json_encode($data); exit; }
function view($path,$vars=[]){ extract($vars); require __DIR__ . '/../views/' . $path; }
function ensure_upload_dir(){ $d = __DIR__ . '/../storage/uploads'; if(!is_dir($d)) mkdir($d,0755,true); return $d; }
