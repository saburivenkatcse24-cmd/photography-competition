<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/config.php';

$category = trim((string)($_GET['category'] ?? ''));
$categories = ['Nature', 'People', 'Travel', 'Architecture', 'Wildlife', 'Street', 'Sports', 'Events', 'Abstract', 'Other'];
if ($category !== '' && !in_array($category, $categories, true)) {
    $category = '';
}
if ($category !== '') {
    $statement = $pdo->prepare('SELECT id, full_name, photo_title, category, caption, genres_json, photo_path, created_at FROM submissions WHERE category = :category ORDER BY created_at DESC LIMIT 100');
    $statement->execute([':category' => $category]);
} else {
    $statement = $pdo->query('SELECT id, full_name, photo_title, category, caption, genres_json, photo_path, created_at FROM submissions ORDER BY created_at DESC LIMIT 100');
}
$entries = $statement->fetchAll();
$pageTitle = 'Photo wall | Open Frame';
$activePage = 'gallery';
require __DIR__ . '/includes/header.php';
?>
<section class="gallery-header"><div class="container"><p class="eyebrow"><span class="eyebrow-dot"></span> THE COMMUNITY PHOTO WALL</p><div class="gallery-title-row"><div><h1>Different eyes.<br><em>One open frame.</em></h1><p>Selected entries from the General Purpose Photography Competition.</p></div><form method="get" class="filter-form"><label for="categoryFilter" class="form-label">FILTER BY CATEGORY</label><select class="form-select" id="categoryFilter" name="category" onchange="this.form.submit()"><option value="">All categories</option><?php foreach ($categories as $option): ?><option value="<?= e($option) ?>" <?= $category === $option ? 'selected' : '' ?>><?= e($option) ?></option><?php endforeach; ?></select></form></div></div></section>
<section class="gallery-section"><div class="container">
  <?php if (!$entries): ?>
    <div class="empty-gallery"><span class="empty-icon">◎</span><h2>The photo wall is waiting.</h2><p>No entries <?= $category !== '' ? 'in this category ' : '' ?>yet. Be the first to share a frame.</p><a href="index.php#entry-form" class="btn btn-dark btn-rounded">Submit your photo <span aria-hidden="true">↗</span></a></div>
  <?php else: ?>
    <div class="gallery-grid">
      <?php foreach ($entries as $entry): $entryGenres = json_decode($entry['genres_json'], true) ?: []; ?>
        <article class="gallery-card">
          <div class="gallery-photo-wrap"><img src="<?= e($entry['photo_path']) ?>" alt="<?= e($entry['photo_title']) ?> by <?= e($entry['full_name']) ?>" loading="lazy"><span class="gallery-category"><?= e($entry['category']) ?></span></div>
          <div class="gallery-card-body"><div class="gallery-card-top"><h2><?= e($entry['photo_title']) ?></h2><span>#<?= (int)$entry['id'] ?></span></div><p><?= e($entry['caption']) ?></p><div class="gallery-card-bottom"><span>BY <?= e(mb_strtoupper($entry['full_name'])) ?></span><span><?= e(implode(' · ', $entryGenres)) ?></span></div></div>
        </article>
      <?php endforeach; ?>
    </div>
    <p class="gallery-disclaimer">Personal contact details are not displayed here. Entries shown are the latest 100 submissions.</p>
  <?php endif; ?>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
