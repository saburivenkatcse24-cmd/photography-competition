<?php
$pageTitle = $pageTitle ?? 'Open Frame | Photography Competition';
$activePage = $activePage ?? '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f7f5ef">
  <title><?= e($pageTitle) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg site-nav">
  <div class="container">
    <a class="navbar-brand" href="index.php"><span class="brand-icon">OF</span> OPEN FRAME<span class="brand-period">.</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="mainNav">
      <div class="navbar-nav ms-auto align-items-lg-center gap-lg-4">
        <a class="nav-link <?= $activePage === 'home' ? 'active' : '' ?>" href="index.php">Register</a>
        <a class="nav-link <?= $activePage === 'gallery' ? 'active' : '' ?>" href="gallery.php">Photo wall</a>
        <a class="nav-link nav-cta" href="index.php#entry-form">Submit a photo <span aria-hidden="true">↗</span></a>
      </div>
    </div>
  </div>
</nav>
<main>
