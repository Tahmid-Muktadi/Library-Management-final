<?php
$currentUser = TaLmsAuth::user();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= ta_lms_h($title ?? 'Library Management System') ?></title>
  <link rel="stylesheet" href="assets/ta_lms_Library.css">
  <meta name="csrf-token" content="<?= ta_lms_h(ta_lms_csrf_token()) ?>">
  <style>
    .notice{padding:10px 14px;background:#e7f4e9;border-left:4px solid #27823b;margin:12px 0}
    .error-box{padding:10px;background:#ffeded;color:#9d2020;margin:10px 0}
    .inline{display:inline}.nav-user{color:#fff;padding:8px}
    .actions{display:flex;gap:7px;flex-wrap:wrap}
    .form-panel{padding:20px;background:#fff;border-radius:8px;margin:20px 0}
    .muted{color:#666}
  </style>
</head>
<body>
<header id="header">
  <h2>Library Management System</h2>
  <nav id="navbar">
    <?php if ($currentUser): ?>
      <a href="?page=dashboard">Home</a>
      <a href="?page=catalog">Book Catalog</a>
      <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
        <a href="?page=manage">Manage Books</a>
      <?php endif; ?>
      <a href="?page=loans">Borrow &amp; Return</a>
      <span class="nav-user"><?= ta_lms_h($currentUser['name']) ?> (<?= ta_lms_h($currentUser['role']) ?>)</span>
      <a href="?page=logout">Logout</a>
    <?php else: ?>
      <a href="?page=login">Login</a>
      <a href="?page=register">Register</a>
    <?php endif; ?>
  </nav>
</header>
<main id="main">
