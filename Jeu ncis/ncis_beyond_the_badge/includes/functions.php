<?php
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function init_game($characters, $cases) {
    if (!isset($_SESSION['player'])) $_SESSION['player'] = ['name'=>'Nouvelle recrue'];
    if (!isset($_SESSION['relationships'])) {
        $_SESSION['relationships'] = [];
        foreach ($characters as $id=>$character) $_SESSION['relationships'][$id] = $character['starting_affinity'] ?? 10;
    }
    if (!isset($_SESSION['active_case'])) $_SESSION['active_case'] = array_key_first($cases);
    if (!isset($_SESSION['clues'])) $_SESSION['clues'] = [];
    if (!isset($_SESSION['messages'])) $_SESSION['messages'] = [];
}
function relationship_label($value) {
    if ($value >= 75) return 'Très proche';
    if ($value >= 50) return 'Confiance';
    if ($value >= 25) return 'Connaissance';
    return 'À découvrir';
}
function json_response($data, $status=200) {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
function require_post() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['error'=>'Méthode non autorisée'], 405);
    $input = json_decode(file_get_contents('php://input'), true);
    return is_array($input) ? $input : [];
}