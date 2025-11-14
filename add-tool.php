<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['email'] !== 'admin@linuxhub.com') exit;

$tools = json_decode(file_get_contents('tools.json'), true);
$new_id = count($tools) ? max(array_column($tools, 'id')) + 1 : 1;

$tool = [
  'id' => $new_id,
  'name' => $_POST['name'],
  'description' => $_POST['desc'],
  'github' => $_POST['github'],
  'tags' => array_map('trim', explode(',', $_POST['tags'])),
  'stars' => (int)$_POST['stars']
];

$tools[] = $tool;
file_put_contents('tools.json', json_encode($tools, JSON_PRETTY_PRINT));
header('Location: admin.php');