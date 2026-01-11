<?php
require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/projectStorage.php';
require_once __DIR__ . '/voteStorage.php';
require_once __DIR__ . '/userStorage.php';

session_start();
$auth = new Auth(new UserStorage());
require_admin($auth);

$ps = new ProjectStorage();
$vs = new VoteStorage();

$projects = $ps->findMany(function ($p) {
  $st = $p['status'];
  return $st === STATUS_APPROVED;
});

$voteCounts = [];
foreach ($vs->findAll() as $v) {
  $pid = $v['project'];
  if ($pid === null) continue;
  $voteCounts[$pid] = ($voteCounts[$pid] ?? 0) + 1;
}

// Most voted project
$topProject = null;
$topVotes = -1;
foreach ($projects as $p) {
  $c = $voteCounts[$p['id']] ?? 0;
  if ($c > $topVotes) {
    $topVotes = $c;
    $topProject = $p;
  }
}

// Top 3 per category
$byCat = [];
foreach ($projects as $p) {
  $cid = (int)($p['category'] ?? 0);
  $byCat[$cid][] = $p;
}
foreach ($byCat as $cid => &$list) {
  usort($list, function ($a, $b) use ($voteCounts) {
    $ca = $voteCounts[$a['id']] ?? 0;
    $cb = $voteCounts[$b['id']] ?? 0;
    return $cb <=> $ca;
  });
  $list = array_slice($list, 0, 3);
}
unset($list);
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
  <h1>Statistics</h1>

  <h2>Total most votes</h2>
  <?php if ($topProject): ?>
    <p>
      <a href="project.php?id=<?= $topProject['id'] ?>"><?= $topProject['title'] ?></a>
      — <?= (int)$topVotes ?> votes
    </p>
  <?php else: ?>
    <p>No projects found.</p>
  <?php endif; ?>

  <h2>Top 3 per category</h2>
  <?php foreach (CATEGORIES as $cid => $name): ?>
    <h3><?= $name ?></h3>
    <ol>
      <?php foreach (($byCat[$cid] ?? []) as $p): ?>
        <li>
          <a href="project.php?id=<?= $p['id'] ?>"><?= $p['title'] ?></a>
          — <?= (int)($voteCounts[$p['id']] ?? 0) ?> votes
        </li>
      <?php endforeach; ?>
    </ol>
  <?php endforeach; ?>
</body>
</html>