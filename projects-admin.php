<?php
require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/projectStorage.php';
require_once __DIR__ . '/userStorage.php';

session_start();
$auth = new Auth(new UserStorage());
require_admin($auth);

$ps = new ProjectStorage();
$pending = $ps->findAll(['status' => STATUS_PENDING]);

$grouped = [];
foreach ($pending as $p) {
  $cid = (int)($p['category'] ?? 0);
  $grouped[$cid][] = $p;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="style.css">
  <title>Projects of Budapest</title>
</head>
<body>
  <p><a href="index.php">Home</a></p>
  <h1>Pending projects</h1>

  <?php foreach (CATEGORIES as $cid => $name): ?>
    <h2><?= $name ?></h2>
    <ul>
      <?php foreach (($grouped[$cid] ?? []) as $p): ?>
        <li><a href="project.php?id=<?= $p['id'] ?>"><?= $p['title'] ?></a></li>
      <?php endforeach; ?>
    </ul>
  <?php endforeach; ?>
</body>
</html>