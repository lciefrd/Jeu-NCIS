<?php
session_start();
require_once __DIR__ . '/../includes/functions.php';
$input = require_post();
$characters = require __DIR__ . '/../data/characters.php';
$id = $input['agent'] ?? '';
$message = trim($input['message'] ?? '');
if (!isset($characters[$id]) || $message === '' || mb_strlen($message) > 500) json_response(['error'=>'Message invalide.'], 422);
$agent = $characters[$id];
$lower = mb_strtolower($message);
$reply = $agent['replies'][array_rand($agent['replies'])];
if (str_contains($lower, 'affaire') || str_contains($lower, 'enquête') || str_contains($lower, 'indice')) $reply = $agent['replies'][0];
if (str_contains($lower, 'merci') || str_contains($lower, 'aide')) $reply = $agent['replies'][1];
$gain = 1;
if (str_contains($lower, 'bonjour') || str_contains($lower, 'salut') || str_contains($lower, 'merci') || str_contains($lower, 'confiance')) $gain = 2;
$_SESSION['relationships'][$id] = min(100, ($_SESSION['relationships'][$id] ?? 0) + $gain);
$_SESSION['messages'][$id][] = ['from'=>'player','text'=>$message,'time'=>date('H:i')];
$_SESSION['messages'][$id][] = ['from'=>'agent','text'=>$reply,'time'=>date('H:i')];
json_response(['reply'=>$reply,'affinity'=>$_SESSION['relationships'][$id],'label'=>relationship_label($_SESSION['relationships'][$id])]);