<?php
require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/projectStorage.php';
require_once __DIR__ . '/userStorage.php';

session_start();
$auth = new Auth(new UserStorage());
require_login($auth);

$ps = new ProjectStorage();
$my = $ps->findAll(['owner' => $_SESSION['user']['username']]);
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
  <h1>My Projects</h1>

  <ul>
    <?php foreach ($my as $p): ?>
      <li>
        <a href="project.php?id=<?= $p['id'] ?>"><?= $p['title'] ?></a>
        (<?= status_hu($p['status']) ?>)
      </li>
    <?php endforeach; ?>
  </ul>
</body>
</html>