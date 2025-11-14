<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['email'] !== 'admin@linuxhub.com') exit;

$id = (int)$_GET['id'];
$tools = json_decode(file_get_contents('tools.json'), true);
$tools = array_filter($tools, fn($t) => $t['id'] !== $id);
$tools = array_values($tools);
file_put_contents('tools.json', json_encode($tools, JSON_PRETTY_PRINT));
header('Location: admin.php');