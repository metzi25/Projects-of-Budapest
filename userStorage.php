<?php
require_once __DIR__ . '/storage.php';

class UserStorage extends Storage {
  public function __construct() {
    parent::__construct(new JsonIO(__DIR__ . '/users.json'));
  }
}