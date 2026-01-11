<?php
require_once __DIR__ . '/storage.php';

class ProjectStorage extends Storage {
  public function __construct() {
    parent::__construct(new JsonIO(__DIR__ . '/projects.json'));
  }
}