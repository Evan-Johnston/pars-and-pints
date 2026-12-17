<?php
/**
 * Membership options file (PDF or image) that owners upload in /admin/memberships.
 * The file lives in /uploads/memberships/, described by current.json:
 *   { "file": "memberships-20261217-101500.pdf", "type": "pdf", "updated_at": "...", "updated_by": "...", "title": "..." }
 */

const PP_MEMBERSHIP_DIR  = __DIR__ . '/../uploads/memberships';
const PP_MEMBERSHIP_URL  = '/uploads/memberships';
const PP_MEMBERSHIP_META = PP_MEMBERSHIP_DIR . '/current.json';
const PP_MEMBERSHIP_MAX_BYTES = 15 * 1024 * 1024; // 15 MB

// Allowed uploads: real MIME type (checked from the file's contents) => [extension, kind]
const PP_MEMBERSHIP_TYPES = [
    'application/pdf' => ['pdf',  'pdf'],
    'image/png'       => ['png',  'image'],
    'image/jpeg'      => ['jpg',  'image'],
    'image/webp'      => ['webp', 'image'],
];

/** The current membership file, or null if none has been uploaded. */
function pp_membership_current(): ?array
{
    if (!is_file(PP_MEMBERSHIP_META)) return null;
    $meta = json_decode((string)file_get_contents(PP_MEMBERSHIP_META), true);
    if (!is_array($meta) || empty($meta['file'])) return null;

    $file = basename((string)$meta['file']);
    if (!is_file(PP_MEMBERSHIP_DIR . '/' . $file)) return null;

    $meta['file'] = $file;
    $meta['url']  = PP_MEMBERSHIP_URL . '/' . rawurlencode($file) . '?v=' . filemtime(PP_MEMBERSHIP_DIR . '/' . $file);
    $meta['type'] = ($meta['type'] ?? '') === 'pdf' ? 'pdf' : 'image';
    return $meta;
}

/**
 * Save an uploaded file from $_FILES and make it the current one.
 * Returns an error message, or null on success.
 */
function pp_membership_save_upload(array $upload, string $title, string $by): ?string
{
    if (($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return match ($upload['error'] ?? UPLOAD_ERR_NO_FILE) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'That file is too big. The limit is 15 MB.',
            UPLOAD_ERR_NO_FILE => 'Choose a PDF or image to upload.',
            default => 'The upload failed. Please try again.',
        };
    }
    if (!is_uploaded_file($upload['tmp_name'])) return 'The upload failed. Please try again.';
    if ($upload['size'] > PP_MEMBERSHIP_MAX_BYTES) return 'That file is too big. The limit is 15 MB.';

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']) ?: '';
    if (!isset(PP_MEMBERSHIP_TYPES[$mime])) return 'Only PDF, PNG, JPG or WebP files can be uploaded.';
    [$ext, $kind] = PP_MEMBERSHIP_TYPES[$mime];

    if (!is_dir(PP_MEMBERSHIP_DIR) && !mkdir(PP_MEMBERSHIP_DIR, 0755, true)) {
        return 'Could not create the uploads folder. Check folder permissions in cPanel.';
    }

    $name = 'memberships-' . date('Ymd-His') . '.' . $ext;
    if (!move_uploaded_file($upload['tmp_name'], PP_MEMBERSHIP_DIR . '/' . $name)) {
        return 'Could not save the file. Check folder permissions in cPanel.';
    }
    chmod(PP_MEMBERSHIP_DIR . '/' . $name, 0644);

    $old  = pp_membership_current();
    $meta = [
        'file'       => $name,
        'type'       => $kind,
        'title'      => $title,
        'updated_at' => date('c'),
        'updated_by' => $by,
    ];
    file_put_contents(PP_MEMBERSHIP_META, json_encode($meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

    // Remove the previous file so old pricing doesn't stay online
    if ($old && $old['file'] !== $name) @unlink(PP_MEMBERSHIP_DIR . '/' . $old['file']);
    return null;
}

/** Remove the current file; the public page falls back to the booking link. */
function pp_membership_remove(): void
{
    $old = pp_membership_current();
    if ($old) @unlink(PP_MEMBERSHIP_DIR . '/' . $old['file']);
    @unlink(PP_MEMBERSHIP_META);
}
