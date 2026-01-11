<?php
require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/userStorage.php';

session_start();
$auth = new Auth(new UserStorage());

if ($auth->is_authenticated()) redirect('index.php');

$errors = [];
$data = [
  'username' => '',
  'email' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $data['username'] = trim($_POST['username'] ?? '');
  $data['email'] = trim($_POST['email'] ?? '');
  $password = (string)($_POST['password'] ?? '');
  $password2 = (string)($_POST['password2'] ?? '');

  if ($data['username'] === '') $errors['username'] = 'Required.';
  if (preg_match('/\s/', $data['username']) === 1) {
    $errors['username'] = 'Cannot contain spaces.';
  }

  if ($data['email'] === '') $errors['email'] = 'Required.';
  if ($data['email'] !== '' && filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
    $errors['email'] = 'Invalid email.';
  }

  if ($password === '') $errors['password'] = 'Required.';
  if ($password !== '' && (mb_strlen($password) < 8 || preg_match('/[a-z]/', $password) !== 1 || preg_match('/[A-Z]/', $password) !== 1 || preg_match('/[0-9]/', $password) !== 1)) {
    $errors['password'] = 'At least 8 characters; must contain lowercase, uppercase letters and a digit.';
  }
  if ($password2 === '') $errors['password2'] = 'Required.';
  if ($password !== '' && $password2 !== '' && $password !== $password2) $errors['password2'] = 'The two passwords do not match.';

  if (!isset($errors['username']) && $data['username'] !== '' && $auth->user_exists($data['username'])) {
    $errors['username'] = 'Already taken.';
  }

  if (count($errors) === 0) {
    $auth->register([
      'username' => $data['username'],
      'email' => $data['email'],
      'password' => $password,
    ]);

    $user = $auth->authenticate($data['username'], $password);
    if ($user) $auth->login($user);

    redirect('index.php');
  }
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
  <p><a href="index.php">Home</a> | <a href="login.php">Login</a></p>
  <h1>Registration</h1>

  <form method="post" novalidate>
    <div>
      <label>Username</label><br>
      <input name="username" value="<?= $data['username'] ?>">
      <div><?= isset($errors['username']) ? $errors['username'] : '' ?></div>
    </div>

    <div>
      <label>Email</label><br>
      <input name="email" value="<?= $data['email'] ?>">
      <div><?= isset($errors['email']) ? $errors['email'] : '' ?></div>
    </div>

    <div>
      <label>Password</label><br>
      <input type="password" name="password">
      <div><?= isset($errors['password']) ? $errors['password'] : '' ?></div>
    </div>

    <div>
      <label>Confirm Password</label><br>
      <input type="password" name="password2">
      <div><?= isset($errors['password2']) ? $errors['password2'] : '' ?></div>
    </div>

    <button type="submit">Register</button>
  </form>
</body>
</html>