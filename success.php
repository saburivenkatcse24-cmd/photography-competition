<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$submissionId = (int)($_SESSION['last_submission_id'] ?? 0);
if ($submissionId < 1) {
    header('Location: index.php');
    exit;
}
require __DIR__ . '/config.php';
$statement = $pdo->prepare('SELECT * FROM submissions WHERE id = :id LIMIT 1');
$statement->execute([':id' => $submissionId]);
$submission = $statement->fetch();
unset($_SESSION['last_submission_id']);
if (!$submission) {
    header('Location: index.php');
    exit;
}
$pageTitle = 'Entry received | Open Frame';
$activePage = '';
require __DIR__ . '/includes/header.php';
$genres = json_decode($submission['genres_json'], true) ?: [];
?>
<section class="success-section"><div class="container success-wrap">
  <div class="success-mark" aria-hidden="true">✓</div>
  <p class="eyebrow justify-content-center"><span class="eyebrow-dot"></span> ENTRY RECEIVED</p>
  <h1>Your frame is<br><em>in the running.</em></h1>
  <p class="success-lead">Thanks, <?= e($submission['full_name']) ?>. Your competition entry has been saved.</p>
  <div class="submission-preview row g-0">
    <div class="col-md-6"><img src="<?= e($submission['photo_path']) ?>" alt="Submitted photo: <?= e($submission['photo_title']) ?>" class="success-photo"></div>
    <div class="col-md-6 submission-info"><span class="section-kicker">YOUR ENTRY</span><h2><?= e($submission['photo_title']) ?></h2><p><?= e($submission['caption']) ?></p><dl><dt>Category</dt><dd><?= e($submission['category']) ?></dd><dt>Capture device</dt><dd><?= e($submission['camera_type']) ?></dd><dt>Tags</dt><dd><?= $genres ? e(implode(' · ', $genres)) : 'None selected' ?></dd><dt>Entry number</dt><dd>#<?= (int)$submission['id'] ?></dd></dl></div>
  </div>
  <div class="success-actions"><a href="gallery.php" class="btn btn-dark btn-rounded">Visit the photo wall <span aria-hidden="true">↗</span></a><a href="index.php" class="simple-link">Back to the competition</a></div>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
