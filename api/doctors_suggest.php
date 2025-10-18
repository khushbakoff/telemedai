<?php
// For MVP: mocked doctor suggestions. In production use AI to generate list.
$doctors = [
  ['id'=>1,'name'=>'Dr. Azizova','specialty'=>'General','price'=>10],
  ['id'=>2,'name'=>'Dr. Karimov','specialty'=>'Dermatology','price'=>15],
  ['id'=>3,'name'=>'Dr. Xolmatov','specialty'=>'OB/GYN','price'=>12]
];
header('Content-Type: application/json'); echo json_encode(['doctors'=>$doctors]);
