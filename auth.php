<?php
class Auth {
  private $user_storage;
  private $user = null;

  public function __construct(IStorage $user_storage) {
    $this->user_storage = $user_storage;
  
    if (isset($_SESSION['user'])) {
      $this->user = $_SESSION['user'];
    }
  }

  public function register($data) {
    $user = [
      'username' => $data['username'],
      'email' => $data['email'],
      'password' => password_hash($data['password'], PASSWORD_DEFAULT),
      'is_admin' => false,
    ];
    return $this->user_storage->add($user);
  }

  public function authenticate($username, $password) {
    $users = $this->user_storage->findMany(function ($user) use ($username, $password) {
      return $user["username"] === $username && password_verify($password, $user["password"]);
    });
    return count($users) === 1 ? array_shift($users) : NULL;
  }

  public function is_authenticated() {
    return !is_null($this->user);
  }

  public function is_admin() {
    return $this->is_authenticated() && !empty($this->user['is_admin']);
  }

  public function user() {
    return $this->user;
  }

  public function user_exists($username) {
    $users = $this->user_storage->findOne(['username' => $username]);
    return !is_null($users);
  }

  public function login(array $user) {
    $this->user = $user;
    $_SESSION['user'] = $user;
  }

  public function logout() {
    $this->user = null;
    unset($_SESSION['user']);
  }
}
