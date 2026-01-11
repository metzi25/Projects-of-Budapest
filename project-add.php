<?php
require_once __DIR__ . '/helper.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/projectStorage.php';
require_once __DIR__ . '/userStorage.php';

session_start();
$auth = new Auth(new UserStorage());
require_login($auth);

$errors = [];
$data = [
  'title' => '',
  'description' => '',
  'category' => '',
  'postal_code' => '',
  'image' => '',
];

function validate_project_add(&$data, &$errors) {
  $data['title'] = trim($_POST['title'] ?? '');
  $data['description'] = trim($_POST['description'] ?? '');
  $data['category'] = $_POST['category'] ?? '';
  $data['postal_code'] = trim($_POST['postal_code'] ?? '');
  $data['image'] = trim($_POST['image'] ?? '');

  if (mb_strlen($data['title']) < 10) $errors['title'] = 'Minimum 10 characters.';
  if (mb_strlen($data['description']) < 150) $errors['description'] = 'Minimum 150 characters.';

  if (!is_valid_category($data['category'])) $errors['category'] = 'Invalid category.';
  if (!validate_postal_code_bp($data['postal_code'])) $errors['postal_code'] = 'Invalid Budapest postal code.';
  if (!is_valid_optional_url($data['image'])) $errors['image'] = 'Invalid URL.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  validate_project_add($data, $errors);

  if (count($errors) === 0) {
    $ps = new ProjectStorage();

    $record = [
      'status' => STATUS_PENDING,
      'title' => $data['title'],
      'description' => $data['description'],
      'category' => (int)$data['category'],
      'postal_code' => (int)$data['postal_code'],
      'image' => ($data['image'] === '' ? null : $data['image']),
      'owner' => $_SESSION['user']['username'],
      'submitted' => now_str(),
      'approved' => null,
    ];

    $ps->add($record);
    redirect('projects-own.php');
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
  <p><a href="index.php">Home</a></p>
  <h1>Submit new project</h1>

  <form method="post" novalidate>
    <div>
      <label>Title</label><br>
      <input name="title" value="<?= $data['title'] ?>">
      <div><?= isset($errors['title']) ? $errors['title'] : '' ?></div>
    </div>

    <div>
      <label>Description</label><br>
      <textarea name="description" rows="8" cols="60"><?= $data['description'] ?></textarea>
      <div><?= isset($errors['description']) ? $errors['description'] : '' ?></div>
    </div>

    <div>
      <label>Category</label><br>
      <select name="category">
        <option value="">-- choose --</option>
        <?php foreach (CATEGORIES as $cid => $text): ?>
          <option value="<?= (int)$cid ?>" <?= ((string)$cid === (string)$data['category']) ? 'selected' : '' ?>>
            <?= $text ?>
          </option>
        <?php endforeach; ?>
      </select>
      <div><?= isset($errors['category']) ? $errors['category'] : '' ?></div>
    </div>

    <div>
      <label>Postal code</label><br>
      <input name="postal_code" value="<?= $data['postal_code'] ?>">
      <div><?= isset($errors['postal_code']) ? $errors['postal_code'] : '' ?></div>
    </div>

    <div>
      <label>Image URL (optional)</label><br>
      <input name="image" value="<?= $data['image'] ?>">
      <div><?= isset($errors['image']) ? $errors['image'] : '' ?></div>
    </div>

    <button type="submit">Submit</button>
  </form>
</body>
</html>