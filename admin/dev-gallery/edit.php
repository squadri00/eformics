<?php
require __DIR__ . '/../_bootstrap.php';
require_login();

$id   = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$item = $id > 0 ? dev_gallery_find($id) : null;

if ($id > 0 && !$item) {
    flash('err', 'That image was not found.');
    redirect(admin_url('dev-gallery/'));
}

$isEdit = $item !== null;
$errors = [];

$form = [
    'title'       => $item['title']       ?? '',
    'image_path'  => $item['image_path']  ?? '',
    'image_alt'   => $item['image_alt']   ?? '',
    'project_url' => $item['project_url'] ?? '',
    'client_name' => $item['client_name'] ?? '',
    'is_enabled'  => (int) ($item['is_enabled'] ?? 1),
];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_check()) {
        $errors[] = 'Your session expired — please try again.';
    } else {
        $form['title']       = trim((string) ($_POST['title'] ?? ''));
        $form['image_path']  = trim((string) ($_POST['image_path'] ?? ''));
        $form['image_alt']   = trim((string) ($_POST['image_alt'] ?? ''));
        $form['project_url'] = trim((string) ($_POST['project_url'] ?? ''));
        $form['client_name'] = trim((string) ($_POST['client_name'] ?? ''));
        $form['is_enabled']  = empty($_POST['is_enabled']) ? 0 : 1;

        [$up, $upErr] = admin_upload('image_file', 'image');
        if ($upErr) { $errors[] = 'Image ' . $upErr; } elseif ($up) { $form['image_path'] = $up; }

        if ($form['project_url'] !== '' && !preg_match('~^(https?:)?//~i', $form['project_url'])) {
            $form['project_url'] = 'https://' . ltrim($form['project_url'], '/');
        }

        if ($form['title'] === '') {
            $errors[] = 'A title is required.';
        }
        if ($form['image_path'] === '') {
            $errors[] = 'Upload an image or paste a URL.';
        }

        if (!$errors && !db()) {
            $errors[] = 'The database is not reachable. Check db-config.php.';
        }
        if (!$errors) {
            if ($isEdit) {
                dev_gallery_update($id, $form);
                flash('ok', 'Image saved.');
            } else {
                dev_gallery_create($form) ? flash('ok', 'Image added.') : $errors[] = 'Could not save. Please try again.';
            }
            if (!$errors) {
                redirect(admin_url('dev-gallery/'));
            }
        }
    }
}

$pageTitle = $isEdit ? 'Edit image' : 'Add image';
$navActive = 'dev-gallery';
require __DIR__ . '/../partials/head.php';
?>

<div class="adm-page-head">
  <h1><?= $isEdit ? 'Edit image' : 'Add image' ?></h1>
  <a class="btn btn-outline btn-sm" href="<?= admin_url('dev-gallery/') ?>">&larr; Back</a>
</div>

<?php foreach ($errors as $er): ?><div class="flash flash-err"><?= e($er) ?></div><?php endforeach; ?>

<form method="post" enctype="multipart/form-data" class="adm-form" id="dgForm">
  <?= csrf_field() ?>
  <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= $id ?>"><?php endif; ?>

  <div class="adm-card">
    <div class="adm-field">
      <label for="title">Title <span class="adm-req">*</span></label>
      <input type="text" id="title" name="title" maxlength="150" value="<?= e($form['title']) ?>" required>
    </div>
    <div class="adm-field" style="max-width:420px;">
      <label for="client_name">Client name <span class="adm-muted">(optional)</span></label>
      <input type="text" id="client_name" name="client_name" maxlength="150" value="<?= e($form['client_name']) ?>">
    </div>
    <div class="adm-field">
      <label for="project_url">Project URL <span class="adm-muted">(optional &mdash; opens in a new tab if set)</span></label>
      <input type="text" id="project_url" name="project_url" maxlength="500" value="<?= e($form['project_url']) ?>" placeholder="https://clientsite.com">
    </div>
  </div>

  <div class="adm-card">
    <h2>Image</h2>
    <div class="adm-field">
      <label for="image_path">Image</label>
      <?= adm_upload_field('image_path', $form['image_path'], [
        'kind' => 'image', 'id' => 'image_path',
        'placeholder' => url('/assets/uploads/example.webp'),
        'help' => 'Upload a screenshot or image, or paste any URL.',
      ]) ?>
    </div>
    <div class="adm-field">
      <label for="image_alt">Alt text</label>
      <input type="text" id="image_alt" name="image_alt" maxlength="255" value="<?= e($form['image_alt']) ?>" placeholder="Describes the image for screen readers">
    </div>

    <div id="dgPreview" class="folio-edit-preview"<?= $form['image_path'] === '' ? ' hidden' : '' ?>>
      <img src="<?= e($form['image_path']) ?>" alt="">
    </div>
  </div>

  <div class="adm-card">
    <label class="adm-check"><input type="checkbox" name="is_enabled" value="1" <?= $form['is_enabled'] ? 'checked' : '' ?>> Enabled <span class="adm-muted">&mdash; shown in the gallery</span></label>
  </div>

  <div class="adm-form-actions">
    <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Save image' : 'Add image' ?></button>
    <a class="btn btn-outline" href="<?= admin_url('dev-gallery/') ?>">Cancel</a>
  </div>
</form>

<script>
(function () {
  var input   = document.getElementById('image_path');
  var preview = document.getElementById('dgPreview');
  var pImg    = preview.querySelector('img');

  function show(url) {
    if (url) { pImg.src = url; preview.hidden = false; } else { preview.hidden = true; }
  }
  input.addEventListener('input', function () { show(input.value.trim()); });
})();
</script>

<?php require __DIR__ . '/../partials/foot.php'; ?>
