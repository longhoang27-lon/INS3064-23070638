<?php
/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 14 - Exercise 14 (B) - upload form + list of uploaded files
 *             Files are shown only through view_file.php (login required).
 */
require_once 'config.php';
requireLogin();

$files = $pdo->query(
    'SELECT id, original_name, stored_name, mime_type, file_size, uploaded_at
     FROM uploaded_files ORDER BY id DESC LIMIT 20'
)->fetchAll(); // fixed SQL, no user input -> no parameters needed

$pageTitle = 'Upload Image';
require 'includes/header.php';
?>
<div class="box wide">
    <h1>📤 Upload Product Image</h1>
    <p><a href="dashboard.php">← Back to Dashboard</a></p>

    <form method="POST" action="uploads_handler.php" enctype="multipart/form-data">
        <?= csrfField() ?>
        <label>Choose an image:
            <input type="file" name="product_image"
                   accept="image/jpeg,image/png,image/gif,image/webp" required>
        </label>
        <p class="hint">Max 2 MB. Accepted: JPEG, PNG, GIF, WebP</p>
        <button type="submit" class="btn">Upload</button>
    </form>

    <h2>Uploaded files</h2>
    <?php if (!$files): ?>
        <p class="hint">No files yet.</p>
    <?php else: ?>
        <table>
            <thead><tr><th>Original name</th><th>Stored as</th><th>Type</th><th>Size</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($files as $f): ?>
                <tr>
                    <td><?= e($f['original_name']) ?></td>
                    <td><code><?= e($f['stored_name']) ?></code></td>
                    <td><?= e($f['mime_type']) ?></td>
                    <td><?= e(formatSize((int) $f['file_size'])) ?></td>
                    <td><a href="view_file.php?id=<?= (int) $f['id'] ?>" target="_blank" rel="noopener">View File</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php require 'includes/footer.php'; ?>
