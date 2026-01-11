<?php
require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/projectStorage.php';
require_once __DIR__ . '/voteStorage.php';
require_once __DIR__ . '/userStorage.php';

session_start();
$auth = new Auth(new UserStorage());
require_login($auth);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');

$pid = $_POST['project_id'];
if (!$pid) redirect('index.php');

$ps = new ProjectStorage();

$p = $ps->findById($pid);
if (!$p) redirect('index.php');

if (($p['status']) !== STATUS_APPROVED) redirect('index.php');

//2 week voting period
$approved = $p['approved'];
$dt = $approved ? DateTime::createFromFormat('Y-m-d H:i', $approved) : null;
if (!$dt) redirect('index.php');

$deadline = (clone $dt);
$deadline->modify('+' . VOTING_DAYS . ' days');
$now = new DateTime();
if ($now > $deadline) redirect('index.php');

$uid = $_SESSION['user']['id'];
$vs = new VoteStorage();

//1 vote per project
$already = $vs->findOne(['user' => $uid, 'project' => $pid]);
if ($already) redirect('index.php');

//max 3 votes per category
$cid = (int)($p['category'] ?? 0);
$userVotes = $vs->findMany(function ($v) use ($uid) {
  return is_array($v) && (($v['user']) === $uid);
});

$catCount = 0;
foreach ($userVotes as $v) {
  $vp = $ps->findById($v['project'] ?? '');
  if ($vp && (int)($vp['category'] ?? 0) === $cid) $catCount++;
}
if ($catCount >= 3) redirect('index.php');

$vs->add(['user' => $uid, 'project' => $pid]);

redirect('index.php');
