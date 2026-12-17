<?php
session_start();
require_once __DIR__ . '/../includes/functions.php';
$input = require_post();
$cases = require __DIR__ . '/../data/cases.php';
$caseId = $_SESSION['active_case'] ?? 'last_call';
$case = $cases[$caseId];
$action = $input['action'] ?? '';
if ($action === 'clue') {
    $id = $input['clue'] ?? '';
    if (!isset($case['clues'][$id])) json_response(['error'=>'Indice introuvable.'], 404);
    $_SESSION['clues'][$id] = true;
    json_response(['title'=>$case['clues'][$id]['title'],'detail'=>$case['clues'][$id]['detail'],'count'=>count($_SESSION['clues'])]);
}
if ($action === 'theory') {
    $theory = $input['theory'] ?? '';
    if (!isset($case['theories'][$theory])) json_response(['error'=>'Théorie invalide.'], 422);
    $enough = count($_SESSION['clues']) >= 2;
    $correct = $theory === $case['correct'];
    $message = !$enough ? 'Il te manque des éléments. Examine au moins deux indices avant de conclure.' : ($correct ? 'Bonne déduction, agent. Les éléments pointent vers une dissimulation interne. Gibbs veut te voir pour la suite.' : 'Cette piste ne correspond pas à tous les éléments. Reprends les indices et confronte les témoignages.');
    json_response(['message'=>$message,'correct'=>$enough && $correct,'unlocked'=>$enough && $correct]);
}
if ($action === 'profile') {
    $name = trim($input['name'] ?? '');
    if ($name === '' || mb_strlen($name)>24) json_response(['error'=>'Nom invalide.'], 422);
    $_SESSION['player']['name'] = $name;
    json_response(['name'=>$name]);
}
json_response(['error'=>'Action inconnue.'], 400);