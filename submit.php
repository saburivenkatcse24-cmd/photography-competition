<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$errors = [];
$postedToken = (string)($_POST['csrf_token'] ?? '');
if (!hash_equals(csrf_token(), $postedToken)) {
    $errors[] = 'Your form session expired. Please try again.';
}

$fields = [
    'full_name' => trim((string)($_POST['full_name'] ?? '')),
    'usn' => strtoupper(trim((string)($_POST['usn'] ?? ''))),
    'email' => trim((string)($_POST['email'] ?? '')),
    'phone' => trim((string)($_POST['phone'] ?? '')),
    'branch' => trim((string)($_POST['branch'] ?? '')),
    'semester' => trim((string)($_POST['semester'] ?? '')),
    'photo_title' => trim((string)($_POST['photo_title'] ?? '')),
    'category' => trim((string)($_POST['category'] ?? '')),
    'camera_type' => trim((string)($_POST['camera_type'] ?? '')),
    'caption' => trim((string)($_POST['caption'] ?? '')),
];

$_SESSION['form_old'] = $fields;
$_SESSION['form_old']['genres'] = is_array($_POST['genres'] ?? null) ? $_POST['genres'] : [];
$_SESSION['form_old']['rules_accepted'] = isset($_POST['rules_accepted']);

foreach (['full_name', 'usn', 'email', 'phone', 'branch', 'semester', 'photo_title', 'category', 'camera_type', 'caption'] as $required) {
    if ($fields[$required] === '') {
        $errors[] = 'Please fill in all required fields.';
        break;
    }
}
if ($fields['email'] !== '' && !filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Enter a valid email address.';
}
if ($fields['phone'] !== '' && !preg_match('/^[0-9+()\-\s]{7,30}$/', $fields['phone'])) {
    $errors[] = 'Enter a valid phone number.';
}
if (mb_strlen($fields['full_name']) > 120 || mb_strlen($fields['photo_title']) > 140 || mb_strlen($fields['caption']) > 700) {
    $errors[] = 'One or more text fields are longer than allowed.';
}
$semester = filter_var($fields['semester'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 8]]);
if ($semester === false) {
    $errors[] = 'Choose a valid semester.';
}
$categories = ['Nature', 'People', 'Travel', 'Architecture', 'Wildlife', 'Street', 'Sports', 'Events', 'Abstract', 'Other'];
$devices = ['Mobile phone', 'DSLR / mirrorless camera', 'Point-and-shoot camera', 'Film camera', 'Other'];
if (!in_array($fields['category'], $categories, true)) {
    $errors[] = 'Choose a valid photo category.';
}
if (!in_array($fields['camera_type'], $devices, true)) {
    $errors[] = 'Choose a valid capture device.';
}

$genres = $_POST['genres'] ?? [];
if (!is_array($genres)) {
    $genres = [];
}
$genres = array_values(array_unique(array_filter($genres, static fn($genre) => is_string($genre) && in_array($genre, allowed_genres(), true))));
if (!isset($_POST['rules_accepted'])) {
    $errors[] = 'Please confirm the photo submission terms.';
}

$file = $_FILES['photo'] ?? null;
$allowedMimeTypes = ['image/jpeg' => '.jpg', 'image/png' => '.png', 'image/webp' => '.webp'];
$extension = null;
if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
    $errors[] = 'Please select a photograph to upload.';
} elseif ($file['error'] !== UPLOAD_ERR_OK) {
    $errors[] = 'The photo could not be uploaded. Please choose it again.';
} elseif ((int)$file['size'] > 5 * 1024 * 1024) {
    $errors[] = 'The photo must be 5 MB or smaller.';
} elseif (!is_uploaded_file($file['tmp_name'])) {
    $errors[] = 'The uploaded file could not be verified.';
} else {
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    if (!isset($allowedMimeTypes[$mimeType])) {
        $errors[] = 'Upload a JPEG, PNG or WebP image.';
    } else {
        $extension = $allowedMimeTypes[$mimeType];
    }
}

if ($errors) {
    $_SESSION['form_errors'] = array_values(array_unique($errors));
    header('Location: index.php#entry-form');
    exit;
}

$uploadDirectory = __DIR__ . '/uploads';
if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
    $_SESSION['form_errors'] = ['The upload folder is not available.'];
    header('Location: index.php#entry-form');
    exit;
}

$storedName = bin2hex(random_bytes(16)) . $extension;
$destination = $uploadDirectory . '/' . $storedName;
if (!move_uploaded_file($file['tmp_name'], $destination)) {
    $_SESSION['form_errors'] = ['The photo could not be saved. Check write access to the uploads folder.'];
    header('Location: index.php#entry-form');
    exit;
}

try {
    require __DIR__ . '/config.php';
    $statement = $pdo->prepare(
        'INSERT INTO submissions (full_name, usn, email, phone, branch, semester, photo_title, category, camera_type, caption, genres_json, photo_path, rules_accepted)
         VALUES (:full_name, :usn, :email, :phone, :branch, :semester, :photo_title, :category, :camera_type, :caption, :genres_json, :photo_path, 1)'
    );
    $statement->execute([
        ':full_name' => $fields['full_name'],
        ':usn' => $fields['usn'],
        ':email' => $fields['email'],
        ':phone' => $fields['phone'],
        ':branch' => $fields['branch'],
        ':semester' => $semester,
        ':photo_title' => $fields['photo_title'],
        ':category' => $fields['category'],
        ':camera_type' => $fields['camera_type'],
        ':caption' => $fields['caption'],
        ':genres_json' => json_encode($genres, JSON_THROW_ON_ERROR),
        ':photo_path' => 'uploads/' . $storedName,
    ]);
    $_SESSION['last_submission_id'] = (int)$pdo->lastInsertId();
    unset($_SESSION['form_old'], $_SESSION['form_errors']);
    header('Location: success.php');
    exit;
} catch (Throwable $exception) {
    if (is_file($destination)) {
        unlink($destination);
    }
    error_log('Photography competition submission failed: ' . $exception->getMessage());
    $_SESSION['form_errors'] = ['Your entry could not be saved. Check that the database is set up, then try again.'];
    header('Location: index.php#entry-form');
    exit;
}
