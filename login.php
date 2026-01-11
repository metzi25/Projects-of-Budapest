<?php
require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/userStorage.php';

session_start();
$auth = new Auth(new UserStorage());

if ($auth->is_authenticated()) redirect('index.php');

$errors = [];
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = (string)($_POST['password'] ?? '');

  if ($username === '') $errors['username'] = 'Required.';
  if ($password === '') $errors['password'] = 'Required.';

  if (count($errors) === 0) {
    $user = $auth->authenticate($username, $password);
    if ($user) {
      $auth->login($user);
      redirect('index.php');
    } else {
      $errors['general'] = 'Invalid username or password.';
    }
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
  
  <p><a href="index.php">Home</a> | <a href="register.php">Registration</a></p>
  <h1>Login</h1>

  <?php if (isset($errors['general'])): ?>
    <p><?= $errors['general'] ?></p>
  <?php endif; ?>

  <form method="post" novalidate>
    <div>
      <label>Username</label><br>
      <input name="username" value="<?= $username ?>">
      <div><?= isset($errors['username']) ? $errors['username'] : '' ?></div>
    </div>

    <div>
      <label>Password</label><br>
      <input type="password" name="password">
      <div><?= isset($errors['password']) ? $errors['password'] : '' ?></div>
    </div>

    <button type="submit">Login</button>
  </form>
</body>
</html>