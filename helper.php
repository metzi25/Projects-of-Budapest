<?php
//helper functions
function redirect($page) { 
  header("Location: {$page}"); 
  exit(); 
}

function require_login($auth) {
  if (!$auth->is_authenticated()) redirect('login.php');
}

function require_admin($auth) {
  if (!$auth->is_authenticated() || !$auth->is_admin()) redirect('index.php');
}

function now_str() {
  return (new DateTime())->format('Y-m-d H:i');
}

function is_valid_category($id) {
  $id = (int)$id;
  return array_key_exists($id, CATEGORIES);
}

function validate_postal_code_bp($pc) {
  $pc = trim((string)$pc);
  if (!preg_match('/^\d{4}$/', $pc)) return false;
  if ($pc === '1007') return true;

  if ($pc[0] !== '1') return false;

  $district = (int)substr($pc, 1, 2); //01..23
  if ($district < 1 || $district > 23) return false;

  $last = (int)$pc[3]; //1..9
  return $last >= 1 && $last <= 9;
}

function is_valid_optional_url($url) {
  $url = trim((string)$url);
  if ($url === '') return true;
  return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

function status_hu($status) {
  $status = (string)($status ?? '');
  if ($status === STATUS_PENDING)  return 'Pending';
  if ($status === STATUS_APPROVED) return 'Approved';
  if ($status === STATUS_REJECTED) return 'Rejected';
  return $status;
}