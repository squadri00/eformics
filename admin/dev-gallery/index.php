<?php
require __DIR__ . '/../_bootstrap.php';
require_login();
require_csrf();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    switch ($_POST['do'] ?? '') {
        case 'slider':
            set_setting('dev_gallery_enabled',  empty($_POST['dev_gallery_enabled']) ? '0' : '1');
            $pv = (int) ($_POST['dev_gallery_per_view'] ?? 3);
            set_setting('dev_gallery_per_view', in_array($pv, [1, 2, 3], true) ? (string) $pv : '3');
            set_setting('dev_gallery_peek',     empty($_POST['dev_gallery_peek']) ? '0' : '1');
            set_setting('dev_gallery_autoplay', empty($_POST['dev_gallery_autoplay']) ? '0' : '1');
            $iv = (int) ($_POST['dev_gallery_interval'] ?? 4);
            set_setting('dev_gallery_interval', (string) max(2, min(30, $iv)));
            set_setting('dev_gallery_heading',  trim((string) ($_POST['dev_gallery_heading'] ?? 'Recent work')));
            set_setting('dev_gallery_intro',    trim((string) ($_POST['dev_gallery_intro'] ?? '')));
            flash('ok', 'Gallery settings saved.');
            break;
        case 'enable':  dev_gallery_set_enabled($id, true);  flash('ok', 'Image shown.'); break;
        case 'disable': dev_gallery_set_enabled($id, false); flash('ok', 'Image hidden.'); break;
        case 'delete':
            dev_gallery_delete($id) ? flash('ok', 'Image deleted.') : flash('err', 'Could not delete.');
            break;
    }
    redirect(admin_url('dev-gallery/'));
}

$items = dev_gallery_all();
$shown = count(array_filter($items, static fn ($p) => (int) $p['is_enabled'] === 1));

$pageTitle = 'Web Development gallery';
$navActive = 'dev-gallery';
require __DIR__ . '/../partials/head.php';
?>

<div class="adm-page-head">
  <h1>Web Development gallery</h1>
  <div style="display:flex;gap:10px;flex-wrap:wrap;">
    <a class="btn btn-outline btn-sm" href="<?= url('/services/development.php') ?>" target="_blank" rel="noopener">View page</a>
    <a class="btn btn-primary btn-sm" href="<?= admin_url('dev-gallery/edit.php') ?>"><?= adm_icon('plus') ?> Add image</a>
  </div>
</div>

<p class="adm-help" style="margin-top:0;">A separate carousel just for the <a href="<?= url('/services/development.php') ?>" target="_blank" rel="noopener">Web Development</a> page's "Recent work" section &mdash; its own images, independent from the Website Designing portfolio.</p>

<div class="adm-card">
  <div class="adm-card-head">
    <h2>Gallery settings</h2>
    <span class="adm-muted"><?= $shown ?> of <?= count($items) ?> image<?= count($items) === 1 ? '' : 's' ?> shown</span>
  </div>
  <form method="post" class="adm-form" style="max-width:560px;">
    <?= csrf_field() ?>
    <input type="hidden" name="do" value="slider">
    <label class="adm-check"><input type="checkbox" name="dev_gallery_enabled" value="1" <?= setting('dev_gallery_enabled', '1') === '1' ? 'checked' : '' ?>> Show the gallery</label>

    <div class="adm-field" style="margin-top:16px;">
      <label>Images shown at once</label>
      <div class="adm-seg">
        <?php $pv = (int) setting('dev_gallery_per_view', '3'); foreach ([1, 2, 3] as $n): ?>
        <label><input type="radio" class="dg-pv-radio" name="dev_gallery_per_view" value="<?= $n ?>" <?= $pv === $n ? 'checked' : '' ?>> <?= $n ?></label>
        <?php endforeach; ?>
      </div>
      <p class="adm-help">Drops to 2 on tablet and 1 on phone automatically.</p>
    </div>

    <div class="adm-field" id="dgPeekField" style="<?= $pv === 1 ? '' : 'display:none;' ?>">
      <label class="adm-check"><input type="checkbox" id="dgPeekCheck" name="dev_gallery_peek" value="1" <?= setting('dev_gallery_peek', '0') === '1' ? 'checked' : '' ?>> Peek the next slide (75% / 25% split)</label>
      <p class="adm-help">Only applies when "Images shown at once" is 1. The current slide fills 75% of the width and the next one peeks in from the right.</p>
    </div>
    <script>
      (function () {
        var field = document.getElementById('dgPeekField');
        var radios = document.querySelectorAll('.dg-pv-radio');
        function sync() {
          var oneChecked = document.querySelector('.dg-pv-radio[value="1"]').checked;
          field.style.display = oneChecked ? '' : 'none';
        }
        radios.forEach(function (r) { r.addEventListener('change', sync); });
      })();
    </script>

    <label class="adm-check"><input type="checkbox" name="dev_gallery_autoplay" value="1" <?= setting('dev_gallery_autoplay', '1') === '1' ? 'checked' : '' ?>> Auto-scroll (pauses when the mouse is over it)</label>
    <div class="adm-field" style="max-width:180px;margin-top:12px;">
      <label for="dev_gallery_interval">Seconds between slides</label>
      <input type="text" inputmode="numeric" id="dev_gallery_interval" name="dev_gallery_interval" value="<?= e(setting('dev_gallery_interval', '4')) ?>">
    </div>

    <div class="adm-field">
      <label for="dev_gallery_heading">Heading above the gallery</label>
      <input type="text" id="dev_gallery_heading" name="dev_gallery_heading" value="<?= e(setting('dev_gallery_heading', 'Recent work')) ?>">
    </div>
    <div class="adm-field">
      <label for="dev_gallery_intro">Intro line</label>
      <textarea id="dev_gallery_intro" name="dev_gallery_intro" rows="2"><?= e(setting('dev_gallery_intro', '')) ?></textarea>
    </div>
    <div class="adm-form-actions"><button class="btn btn-primary btn-sm" type="submit">Save gallery settings</button></div>
  </form>
</div>

<div class="adm-card">
  <div class="adm-card-head">
    <h2>Images</h2>
  </div>

  <?php if (!$items): ?>
    <div class="adm-empty">
      <p>No images yet.</p>
      <a class="btn btn-primary" href="<?= admin_url('dev-gallery/edit.php') ?>">Add the first image</a>
    </div>
  <?php else: ?>
    <p class="adm-help" style="margin-top:0;">Drag the <span aria-hidden="true">&#8942;&#8942;</span> handle to reorder. <span id="dgSaveState" class="adm-muted"></span></p>
    <div class="folio-admin-grid" id="dgSort">
      <?php foreach ($items as $p): ?>
        <?php
          $alt     = $p['image_alt'] !== '' ? $p['image_alt'] : $p['title'];
          $enabled = (int) $p['is_enabled'] === 1;
        ?>
        <div class="folio-admin-card<?= $enabled ? '' : ' is-off' ?>" data-id="<?= (int) $p['id'] ?>">
          <button type="button" class="folio-drag" aria-label="Drag to reorder" title="Drag to reorder">&#8942;&#8942;</button>
          <div class="folio-admin-thumb">
            <?php if ($p['image_path'] !== ''): ?><img src="<?= e($p['image_path']) ?>" alt="<?= e($alt) ?>"><?php else: ?><span><?= adm_icon('image') ?></span><?php endif; ?>
          </div>
          <div class="folio-admin-body">
            <div class="folio-admin-badges">
              <?php if (!$enabled): ?><span class="badge" style="background:#fdecea;color:#a3271a;">Disabled</span><?php endif; ?>
            </div>
            <strong><?= e($p['title']) ?></strong>
            <?php if ($p['client_name'] !== ''): ?><span class="adm-muted"><?= e($p['client_name']) ?></span><?php endif; ?>
            <?php if (trim($p['project_url']) !== ''): ?>
              <a class="folio-admin-url" href="<?= e($p['project_url']) ?>" target="_blank" rel="noopener"><?= e(preg_replace('~^https?://~', '', $p['project_url'])) ?></a>
            <?php else: ?>
              <span class="adm-muted" style="font-size:.8rem;">no link yet</span>
            <?php endif; ?>
            <div class="folio-admin-actions">
              <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $p['id'] ?>"><input type="hidden" name="do" value="<?= $enabled ? 'disable' : 'enable' ?>"><button class="btn btn-outline btn-sm" type="submit"><?= $enabled ? 'Disable' : 'Enable' ?></button></form>
              <a class="btn btn-outline btn-sm" href="<?= admin_url('dev-gallery/edit.php?id=' . (int) $p['id']) ?>">Edit</a>
              <form method="post" onsubmit="return confirm('Delete this image?');"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $p['id'] ?>"><input type="hidden" name="do" value="delete"><button class="btn btn-danger btn-sm" type="submit">Delete</button></form>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<?php if ($items): ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.6/Sortable.min.js"></script>
<script>
(function () {
  var grid = document.getElementById('dgSort');
  var state = document.getElementById('dgSaveState');
  if (!grid || typeof Sortable === 'undefined') return;
  var CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
  var BASE = document.body.getAttribute('data-admin-base');

  Sortable.create(grid, {
    handle: '.folio-drag',
    animation: 160,
    ghostClass: 'folio-ghost',
    onEnd: function () {
      var ids = Array.prototype.map.call(grid.children, function (el) { return el.getAttribute('data-id'); });
      state.textContent = 'Saving order…';
      var fd = new FormData();
      fd.append('csrf', CSRF);
      ids.forEach(function (id) { fd.append('ids[]', id); });
      fetch(BASE + 'dev-gallery/reorder.php', { method: 'POST', body: fd })
        .then(function (r) { return r.json(); })
        .then(function (d) { state.textContent = d.ok ? 'Order saved ✓' : 'Could not save order'; })
        .catch(function () { state.textContent = 'Could not save order'; });
    }
  });
})();
</script>
<?php endif; ?>

<?php require __DIR__ . '/../partials/foot.php'; ?>
