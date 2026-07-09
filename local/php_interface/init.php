<?php
require_once __DIR__ . '/config.php';

function getDB() {
    global $CONFIG;
    $db = new PDO('sqlite:' . $CONFIG['db']);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $db;
}

function h($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
