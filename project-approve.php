<?php
require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/projectStorage.php';
require_once __DIR__ . '/userStorage.php';

session_start();
$auth = new Auth(new UserStorage());
require_admin($auth);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');

$id = $_POST['id'];
if (!$id) redirect('index.php');

$ps = new ProjectStorage();
$p = $ps->findById($id);
if (!$p) redirect('index.php');

if (($p['status']) === STATUS_PENDING) {
  $p['status'] = STATUS_APPROVED;
  $p['approved'] = now_str();
  $ps->update($id, $p);
}

redirect('project.php?id=' . urlencode($id));
