<?php
declare(strict_types=1);

/**
 * admin/memberships.php — owners upload the current membership options (PDF or image).
 * Shown on the public site at /memberships.
 */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../includes/memberships.php';
require_owner();

$page_title = 'Memberships';
$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Refresh the page and try again.';
    } elseif (($_POST['action'] ?? '') === 'remove') {
        pp_membership_remove();
        $success = 'Membership file removed. The public page now shows the sign-up link only.';
    } else {
        $title = trim((string)($_POST['title'] ?? ''));
        $err = pp_membership_save_upload($_FILES['membership_file'] ?? [], mb_substr($title, 0, 120), (string)($_SESSION['staff_name'] ?? ''));
        if ($err) $error = $err;
        else      $success = 'Uploaded! The new membership options are live on the website.';
    }
}

$current = pp_membership_current();

require __DIR__ . '/includes/header.php';
?>

<?php if ($success): ?><div class="alert alert-success"><?= h($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?= h($error) ?></div><?php endif; ?>

<div class="admin-section" style="margin-bottom:1.5rem;">
  <div class="admin-section-header">
    <h2>What's on the website now</h2>
    <a href="/memberships" target="_blank" class="btn-admin btn-admin-ghost btn-admin-sm">View page &rarr;</a>
  </div>
  <div style="padding:1.25rem;">
    <?php if ($current): ?>
      <p style="margin-bottom:0.75rem;">
        <strong><?= h($current['title'] ?: 'Membership options') ?></strong>
        <span style="color:var(--text-dim);font-size:0.85rem;">
          &middot; <?= $current['type'] === 'pdf' ? 'PDF' : 'Image' ?>
          &middot; updated <?= h(date('M j, Y g:ia', strtotime($current['updated_at'] ?? 'now'))) ?>
          <?php if (!empty($current['updated_by'])): ?>by <?= h($current['updated_by']) ?><?php endif; ?>
        </span>
      </p>
      <?php if ($current['type'] === 'pdf'): ?>
        <iframe src="<?= h($current['url']) ?>#view=FitH" title="Current membership PDF" style="width:100%;max-width:720px;height:520px;border:1px solid rgba(255,255,255,0.1);border-radius:6px;background:#fff;"></iframe>
      <?php else: ?>
        <img src="<?= h($current['url']) ?>" alt="Current membership options" style="max-width:100%;width:720px;height:auto;border-radius:6px;" />
      <?php endif; ?>
      <form method="POST" style="margin-top:1rem;" onsubmit="return confirm('Remove the membership file from the website?')">
        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>" />
        <input type="hidden" name="action" value="remove" />
        <button type="submit" class="btn-admin btn-admin-danger btn-admin-sm">Remove from website</button>
      </form>
    <?php else: ?>
      <p style="color:var(--text-dim);">Nothing uploaded yet. The public Memberships page shows a sign-up button until you upload a file.</p>
    <?php endif; ?>
  </div>
</div>

<div class="admin-section">
  <div class="admin-section-header">
    <h2><?= $current ? 'Replace with a new file' : 'Upload membership options' ?></h2>
  </div>
  <div style="padding:1.25rem;">
    <form method="POST" enctype="multipart/form-data" class="admin-form" style="max-width:720px;">
      <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>" />
      <input type="hidden" name="action" value="upload" />
      <input type="hidden" name="MAX_FILE_SIZE" value="<?= PP_MEMBERSHIP_MAX_BYTES ?>" />

      <div class="form-group">
        <label>File <span style="color:var(--danger-light)">*</span></label>
        <input type="file" name="membership_file" required accept="application/pdf,image/png,image/jpeg,image/webp" />
        <p style="color:var(--text-dim);font-size:0.8rem;margin-top:0.4rem;">PDF, PNG, JPG or WebP, up to 15 MB. Uploading replaces the current file right away.</p>
      </div>

      <div class="form-group">
        <label>Title (optional)</label>
        <input type="text" name="title" maxlength="120" value="<?= h($current['title'] ?? '') ?>" placeholder="e.g. 2027 Membership Options" />
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-admin btn-admin-primary">Upload</button>
      </div>
    </form>
  </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
