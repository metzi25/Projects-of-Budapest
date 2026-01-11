<?php
require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/projectStorage.php';
require_once __DIR__ . '/userStorage.php';

session_start();
$auth = new Auth(new UserStorage());

$ps = new ProjectStorage();
$id = $_GET['id'];
$p = $ps->findById($id);

$status = $p['status'];
$isPublic = ($status === STATUS_APPROVED);

$isOwner = $auth->is_authenticated() && (($_SESSION['user']['username']) === ($p['owner']));
$isAdmin = $auth->is_authenticated() && $auth->is_admin();

if (!$isPublic && !$isOwner && !$isAdmin) redirect('index.php');

$catText = CATEGORIES[(int)$p['category']];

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
  <p><a href="index.php">Home</a> | <a href="projects-own.php">My Projects</a></p>

  <h1><?= $p['title'] ?></h1>
  <p><b>Status:</b> <?= status_hu($status) ?></p>
  <p><b>Category:</b> <?= $catText ?></p>
  <p><b>Postal code:</b> <?= $p['postal_code'] ?></p>
  <p><b>Description:</b><br><?= nl2br($p['description']) ?></p>
  <p><b>Submitted:</b> <?= $p['submitted'] ?? '' ?></p>
  <p><b>Approved:</b> <?= $p['approved'] ?? '' ?></p>
  <p><b>Owner:</b> <?= $p['owner'] ?? '' ?></p>

  <?php if (!empty($p['image'])): ?>
    <p><img src="<?= $p['image'] ?>" style="max-width: 300px;"></p>
  <?php endif; ?>

  <?php if ($isAdmin && $status === STATUS_PENDING): ?>
    <hr>
    <form method="post" action="project-approve.php">
      <input type="hidden" name="id" value="<?= $id ?>">
      <button type="submit">Approve</button>
    </form>
    <br>
    <form method="post" action="project-reject.php">
      <input type="hidden" name="id" value="<?= $id ?>">
      <button type="submit">Reject</button>
    </form>
  <?php endif; ?>

</body>
</html>