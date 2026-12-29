<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Open Frame | Register';
$activePage = 'home';
$errors = $_SESSION['form_errors'] ?? [];
$old = $_SESSION['form_old'] ?? [];
unset($_SESSION['form_errors'], $_SESSION['form_old']);
require __DIR__ . '/includes/header.php';
?>
<section class="hero-section">
  <div class="container hero-grid">
    <div class="hero-copy">
      <p class="eyebrow"><span class="eyebrow-dot"></span> CMRIT · OPEN THEME · 2026</p>
      <h1>See the world<br><em>your way.</em></h1>
      <p class="hero-lead">A photograph can turn an ordinary moment into a story. Share your perspective in the General Purpose Photography Competition.</p>
      <div class="hero-buttons">
        <a class="btn btn-dark btn-rounded" href="#entry-form">Enter the competition <span aria-hidden="true">↘</span></a>
        <a class="simple-link" href="gallery.php">Explore the photo wall <span aria-hidden="true">↗</span></a>
      </div>
      <div class="hero-meta"><span>01</span><span class="meta-line"></span><span>ONE PHOTO · YOUR POINT OF VIEW</span></div>
    </div>
    <div class="hero-image-wrap">
      <img class="hero-image" src="assets/camera-still-life.svg" alt="Illustration of a camera and a mountain landscape">
      <div class="image-caption"><span>OPEN THEME</span><span>NO WRONG ANGLE</span></div>
      <span class="image-stamp">FRAME<br>YOUR<br>STORY</span>
    </div>
  </div>
</section>

<section class="intro-band">
  <div class="container intro-grid">
    <span class="section-kicker">THE BRIEF</span>
    <p>Pick a subject that matters to you. Nature, people, travel, architecture, everyday life — the theme is open. Bring one original photograph and tell us what’s behind it.</p>
    <a href="#entry-form" class="arrow-link" aria-label="Go to registration form">↓</a>
  </div>
</section>

<section class="register-section" id="entry-form">
  <div class="container form-layout">
    <aside class="form-sidebar">
      <p class="section-kicker">YOUR ENTRY</p>
      <h2>Make it<br><em>count.</em></h2>
      <p>Fill in your details, upload one photo, and share a short caption. You can review your entry before it joins the photo wall.</p>
      <div class="side-note"><strong>01</strong><span>One original photo<br>JPG, PNG or WebP · up to 5 MB</span></div>
      <div class="side-note"><strong>02</strong><span>Open theme<br>Choose the category that fits best</span></div>
      <div class="side-note"><strong>03</strong><span>Keep it yours<br>Submit a photo you took yourself</span></div>
    </aside>

    <div class="form-card">
      <div class="form-card-heading"><div><p class="section-kicker">REGISTRATION FORM</p><h3>Tell us about you.</h3></div><span class="required-note">* REQUIRED</span></div>
      <?php if ($errors): ?>
        <div class="alert alert-danger" role="alert"><strong>Please fix these items:</strong><ul class="mb-0 mt-2"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div>
      <?php endif; ?>
      <form id="entryForm" action="submit.php" method="post" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="form-section-label"><span>01</span> STUDENT DETAILS</div>
        <div class="row g-3">
          <div class="col-md-6"><label for="full_name" class="form-label">Full name <b>*</b></label><input class="form-control" id="full_name" name="full_name" maxlength="120" required value="<?= e($old['full_name'] ?? '') ?>" autocomplete="name"></div>
          <div class="col-md-6"><label for="usn" class="form-label">USN <b>*</b></label><input class="form-control text-uppercase" id="usn" name="usn" maxlength="30" required value="<?= e($old['usn'] ?? '') ?>" placeholder="e.g. 1CR24CS000"></div>
          <div class="col-md-6"><label for="email" class="form-label">College email <b>*</b></label><input class="form-control" id="email" name="email" type="email" maxlength="190" required value="<?= e($old['email'] ?? '') ?>" autocomplete="email"></div>
          <div class="col-md-6"><label for="phone" class="form-label">Phone number <b>*</b></label><input class="form-control" id="phone" name="phone" type="tel" maxlength="30" required value="<?= e($old['phone'] ?? '') ?>" autocomplete="tel"></div>
          <div class="col-md-6"><label for="branch" class="form-label">Branch <b>*</b></label><select class="form-select" id="branch" name="branch" required><option value="">Choose your branch</option><?php foreach (['Computer Science and Engineering', 'Information Science and Engineering', 'Electronics and Communication Engineering', 'Electrical and Electronics Engineering', 'Mechanical Engineering', 'Civil Engineering', 'Other'] as $branch): ?><option value="<?= e($branch) ?>" <?= ($old['branch'] ?? '') === $branch ? 'selected' : '' ?>><?= e($branch) ?></option><?php endforeach; ?></select></div>
          <div class="col-md-6"><label for="semester" class="form-label">Current semester <b>*</b></label><select class="form-select" id="semester" name="semester" required><option value="">Choose semester</option><?php for ($semester = 1; $semester <= 8; $semester++): ?><option value="<?= $semester ?>" <?= (int)($old['semester'] ?? 0) === $semester ? 'selected' : '' ?>>Semester <?= $semester ?></option><?php endfor; ?></select></div>
        </div>

        <div class="form-section-label mt-5"><span>02</span> PHOTO DETAILS</div>
        <div class="row g-3">
          <div class="col-md-7"><label for="photo_title" class="form-label">Photo title <b>*</b></label><input class="form-control" id="photo_title" name="photo_title" maxlength="140" required value="<?= e($old['photo_title'] ?? '') ?>" placeholder="Give your photo a name"></div>
          <div class="col-md-5"><label for="category" class="form-label">Main category <b>*</b></label><select class="form-select" id="category" name="category" required><option value="">Choose one</option><?php foreach (['Nature', 'People', 'Travel', 'Architecture', 'Wildlife', 'Street', 'Sports', 'Events', 'Abstract', 'Other'] as $category): ?><option value="<?= e($category) ?>" <?= ($old['category'] ?? '') === $category ? 'selected' : '' ?>><?= e($category) ?></option><?php endforeach; ?></select></div>
          <div class="col-12"><label for="camera_type" class="form-label">What did you shoot with? <b>*</b></label><select class="form-select" id="camera_type" name="camera_type" required><option value="">Select device</option><?php foreach (['Mobile phone', 'DSLR / mirrorless camera', 'Point-and-shoot camera', 'Film camera', 'Other'] as $device): ?><option value="<?= e($device) ?>" <?= ($old['camera_type'] ?? '') === $device ? 'selected' : '' ?>><?= e($device) ?></option><?php endforeach; ?></select></div>
          <div class="col-12"><span class="form-label d-block">Choose extra tags <span class="optional-label">(optional, select any)</span></span><div class="genre-options"><?php foreach (allowed_genres() as $genre): ?><label class="genre-chip"><input type="checkbox" name="genres[]" value="<?= e($genre) ?>" <?= in_array($genre, $old['genres'] ?? [], true) ? 'checked' : '' ?>><span><?= e($genre) ?></span></label><?php endforeach; ?></div></div>
          <div class="col-12"><label for="caption" class="form-label">The story behind it <b>*</b></label><textarea class="form-control" id="caption" name="caption" rows="4" maxlength="700" required placeholder="What caught your eye? What should we notice?"><?= e($old['caption'] ?? '') ?></textarea><div class="form-text"><span id="captionCount">0</span>/700 characters</div></div>
          <div class="col-12"><label for="photo" class="form-label">Upload your photograph <b>*</b></label><input class="form-control" id="photo" name="photo" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required><div class="form-text">JPG, PNG or WebP. Maximum file size: 5 MB. Original photos only.</div><div id="photoPreview" class="photo-preview d-none"><img id="previewImage" src="" alt="Selected photo preview"><span id="previewName"></span></div></div>
        </div>

        <div class="consent-box mt-4"><label class="consent-label"><input class="form-check-input" type="checkbox" name="rules_accepted" value="1" required <?= !empty($old['rules_accepted']) ? 'checked' : '' ?>><span>I confirm this is my original photograph, I have permission to submit it, and I agree that the photo and caption may appear on the competition photo wall. <b>*</b></span></label></div>
        <button class="btn btn-dark btn-rounded submit-button" type="submit">Submit my entry <span aria-hidden="true">↗</span></button>
        <p class="privacy-note">Your email, phone and USN are used for registration and are not shown on the public photo wall.</p>
      </form>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
