<?php
require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/projectStorage.php';
require_once __DIR__ . '/voteStorage.php';
require_once __DIR__ . '/userStorage.php';

session_start();
$auth = new Auth(new UserStorage());
$ps = new ProjectStorage();
$vs = new VoteStorage();

$VOTE_LIMIT_PER_CATEGORY = 3;

// Category filter
$cat = $_GET['cat'] ?? '';
$cat = ($cat === '') ? '' : (int)$cat;
if ($cat !== '' && !is_valid_category($cat)) $cat = '';

// Fetch approved projects
$projects = $ps->findMany(function ($p) use ($cat) {
  $st = $p['status'];
  if ($st !== STATUS_APPROVED) return false;
  if ($cat !== '' && (int)($p['category'] ?? 0) !== (int)$cat) return false;
  return true;
});

// Load all votes
$voteCounts = [];
$allVotes = $vs->findAll();
foreach ($allVotes as $v) {
  $pid = $v['project'];
  if ($pid === null) continue;
  $voteCounts[$pid] = ($voteCounts[$pid] ?? 0) + 1;
}

// Logged in user's votes
$userVotesByProject = [];
$userVotesByCategory = [];
$remainingVotesByCategory = [];
if ($auth->is_authenticated()) {
  $uid = $_SESSION['user']['id'];

  foreach ($allVotes as $v) {
    if (($v['user']) !== $uid) continue;
    $pid = $v['project'];
    if ($pid === null) continue;

    $userVotesByProject[$pid] = true;

    $proj = $ps->findById($pid);
    if ($proj) {
      $cid = (int)($proj['category'] ?? 0);
      $userVotesByCategory[$cid] = ($userVotesByCategory[$cid] ?? 0) + 1;
    }
  }
}

// Calculate remaining votes per category
foreach (CATEGORIES as $cid => $_) {
  $used = $userVotesByCategory[(int)$cid] ?? 0;
  $left = $VOTE_LIMIT_PER_CATEGORY - $used;
  if ($left < 0) $left = 0;
  if ($left > $VOTE_LIMIT_PER_CATEGORY) $left = $VOTE_LIMIT_PER_CATEGORY;
  $remainingVotesByCategory[(int)$cid] = $left;
}

// Check if voting is open for a project
function voting_open_for_project($p) {
  $approved = $p['approved'];
  if (!$approved) return false;

  $dt = DateTime::createFromFormat('Y-m-d H:i', $approved);
  if (!$dt) return false;

  $dt->modify('+' . VOTING_DAYS . ' days');
  $now = new DateTime();
  return $now <= $dt;
}

// Group by category
$grouped = [];
foreach ($projects as $p) {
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
  <p>
    <?php if ($auth->is_authenticated()): ?>
      Logged in as: <?= $_SESSION['user']['username'] ?? '' ?>
      | <a href="projects-own.php">My Projects</a>
      | <a href="project-add.php">Submit Project</a>
      | <a href="logout.php">Logout</a>
      <?php if ($auth->is_admin()): ?>
        | <a href="projects-admin.php">Admin Panel</a>
        | <a href="statistics.php">Statistics</a>
      <?php endif; ?>
    <?php else: ?>
      <a href="login.php">Login</a> | <a href="register.php">Registration</a>
    <?php endif; ?>
  </p>

  <h1>Budapest Community Budget</h1>

  <form method="get">
    <label>Category:</label>
    <select name="cat">
      <option value="" <?= ($cat === '') ? 'selected' : '' ?>>All</option>
      <?php foreach (CATEGORIES as $cid => $name): ?>
        <option value="<?= (int)$cid ?>" <?= ((string)$cat === (string)$cid) ? 'selected' : '' ?>>
          <?= $name ?>
        </option>
      <?php endforeach; ?>
    </select>
    <button type="submit">Filter</button>
  </form>

  <?php foreach (CATEGORIES as $cid => $name): ?>
    <?php if ($cat !== '' && (int)$cat !== (int)$cid) continue; ?>
    <h2>
      <?= $name ?>
      <?php if ($auth->is_authenticated()): ?>
        [<?= (int)($remainingVotesByCategory[(int)$cid] ?? $VOTE_LIMIT_PER_CATEGORY) ?>]
      <?php endif; ?>
    </h2>

    <ul>
      <?php foreach (($grouped[$cid] ?? []) as $p): ?>
        <?php
          $pid = $p['id'];
          $count = $voteCounts[$pid] ?? 0;

          $isOpen = voting_open_for_project($p);

          $hasVoted = !empty($userVotesByProject[$pid]);
          $catRemaining = $remainingVotesByCategory[(int)$cid] ?? $VOTE_LIMIT_PER_CATEGORY;
          $catLimitReached = $catRemaining <= 0;
        ?>
        <li>
          <a href="project.php?id=<?= $pid ?>"><?= $p['title'] ?></a>
          — votes: <?= (int)$count ?>

          <?php if ($auth->is_authenticated()): ?>
            <?php if ($hasVoted): ?>
              <?php if ($isOpen): ?>
                <form method="post" action="vote-remove.php" style="display:inline">
                  <input type="hidden" name="project_id" value="<?= $pid ?>">
                  <button type="submit">Withdraw vote</button>
                </form>
              <?php endif; ?>
            <?php else: ?>
              <?php if ($isOpen && !$catLimitReached): ?>
                <form method="post" action="vote-add.php" style="display:inline">
                  <input type="hidden" name="project_id" value="<?= $pid ?>">
                  <button type="submit">Vote</button>
                </form>
              <?php elseif ($isOpen && $catLimitReached): ?>
                (no more votes left in this category)
              <?php else: ?>
                (voting closed)
              <?php endif; ?>  
            <?php endif; ?>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endforeach; ?>
</body>
</html>