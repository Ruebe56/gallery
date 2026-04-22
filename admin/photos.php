<?php
$current_page = 'photos';
$page_title   = 'Photos';
require_once __DIR__ . '/incl/auth.php';
require_once __DIR__ . '/../src/imgur.php';

$flash_ok = $flash_err = '';

// ─── POST: Upload ─────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'upload') {
    if (!verify_csrf($_POST['csrf'] ?? '')) { $flash_err = 'Invalid request.'; goto render; }

    $category_id = (int)($_POST['category_id'] ?? 0);
    $title       = trim($_POST['title'] ?? '');
    $caption     = trim($_POST['caption'] ?? '');
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    if (!$category_id) { $flash_err = 'Please select a category.'; goto render; }
    if (empty($_FILES['photo']['tmp_name'])) { $flash_err = 'Please select a photo.'; goto render; }

    $imgur = new Imgur();
    $res   = $imgur->upload($_FILES['photo']['tmp_name']);
    if (!$res) { $flash_err = 'Upload to Imgur failed. Check your Client ID in config.php.'; goto render; }

    $s = $db->prepare("INSERT INTO photos (category_id, title, caption, imgur_url, imgur_delete_hash, is_featured, sort_order) VALUES (?, ?, ?, ?, ?, ?, (SELECT IFNULL(MAX(sort_order),0)+1 FROM photos p2))");
    $s->bind_param('issssi', $category_id, $title, $caption, $res['url'], $res['delete_hash'], $is_featured);
    $s->execute(); $s->close();
    $flash_ok = 'Photo uploaded successfully.';
}

// ─── POST: Toggle featured ────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'feature') {
    if (!verify_csrf($_POST['csrf'] ?? '')) { $flash_err = 'Invalid request.'; goto render; }
    $id  = (int)($_POST['id'] ?? 0);
    $val = (int)($_POST['val'] ?? 0);
    $s = $db->prepare("UPDATE photos SET is_featured=? WHERE id=?");
    $s->bind_param('ii', $val, $id); $s->execute(); $s->close();
}

// ─── POST: Delete ─────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (!verify_csrf($_POST['csrf'] ?? '')) { $flash_err = 'Invalid request.'; goto render; }
    $id = (int)($_POST['id'] ?? 0);

    $r = $db->prepare("SELECT imgur_delete_hash FROM photos WHERE id=?");
    $r->bind_param('i', $id); $r->execute();
    $row = $r->get_result()->fetch_assoc(); $r->close();
    if (!empty($row['imgur_delete_hash'])) (new Imgur())->delete($row['imgur_delete_hash']);

    $s = $db->prepare("DELETE FROM photos WHERE id=?");
    $s->bind_param('i', $id); $s->execute(); $s->close();
    $flash_ok = 'Photo deleted.';
}

render:
$cats   = $db->query("SELECT id, name FROM categories ORDER BY sort_order ASC")->fetch_all(MYSQLI_ASSOC);
$filter = (int)($_GET['cat'] ?? 0);
$sql    = "SELECT p.*, c.name AS cat_name FROM photos p JOIN categories c ON c.id = p.category_id";
if ($filter) $sql .= " WHERE p.category_id = $filter";
$sql .= " ORDER BY p.created_at DESC";
$photos = $db->query($sql)->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head><?php require_once __DIR__ . '/incl/head.php'; ?>
<style>
.photo-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(180px,1fr)); gap:14px; }
.photo-card { background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 2px 6px rgba(0,0,0,.08); }
.photo-card img { width:100%; height:130px; object-fit:cover; display:block; }
.photo-card .info { padding:10px; }
.photo-card .info .cat-tag { font-size:.68rem; color:var(--gold); font-weight:600; text-transform:uppercase; letter-spacing:.04em; }
.photo-card .info .ttl { font-size:.82rem; font-weight:600; margin:2px 0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.photo-card .actions { display:flex; gap:6px; margin-top:8px; }
</style>
</head>
<body>
<?php require_once __DIR__ . '/incl/sidebar.php'; ?>
<div class="main">
    <div class="page-header d-flex justify-content-between align-items-center">
        <h4><i class="fas fa-images me-2" style="color:var(--gold);"></i>Photos</h4>
        <button class="btn btn-gold btn-sm" data-bs-toggle="modal" data-bs-target="#uploadModal">
            <i class="fas fa-upload me-1"></i> Upload Photo
        </button>
    </div>

    <?php if ($flash_ok): ?><div class="flash-ok"><i class="fas fa-check-circle me-1"></i><?php echo htmlspecialchars($flash_ok); ?></div><?php endif; ?>
    <?php if ($flash_err): ?><div class="flash-err"><i class="fas fa-exclamation-circle me-1"></i><?php echo htmlspecialchars($flash_err); ?></div><?php endif; ?>

    <!-- Category filter -->
    <div class="mb-3 d-flex gap-2 flex-wrap">
        <a href="photos.php" class="btn btn-sm <?php echo !$filter ? 'btn-dark' : 'btn-outline-secondary'; ?>">All</a>
        <?php foreach ($cats as $c): ?>
        <a href="photos.php?cat=<?php echo $c['id']; ?>" class="btn btn-sm <?php echo $filter === (int)$c['id'] ? 'btn-dark' : 'btn-outline-secondary'; ?>">
            <?php echo htmlspecialchars($c['name']); ?>
        </a>
        <?php endforeach; ?>
    </div>

    <?php if (empty($photos)): ?>
    <div class="card-box text-center text-muted py-5">
        <i class="fas fa-images fa-3x mb-3 d-block" style="opacity:.2;"></i>
        No photos yet. Upload your first one!
    </div>
    <?php else: ?>
    <div class="photo-grid">
        <?php foreach ($photos as $p): ?>
        <div class="photo-card">
            <img src="<?php echo htmlspecialchars($p['imgur_url']); ?>" alt="">
            <div class="info">
                <div class="cat-tag"><?php echo htmlspecialchars($p['cat_name']); ?></div>
                <div class="ttl"><?php echo htmlspecialchars($p['title'] ?: '(no title)'); ?></div>
                <?php if ($p['is_featured']): ?>
                <span class="badge" style="background:var(--gold);font-size:.65rem;">Featured</span>
                <?php endif; ?>
                <div class="actions">
                    <!-- Toggle featured -->
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="action" value="feature">
                        <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                        <input type="hidden" name="val" value="<?php echo $p['is_featured'] ? 0 : 1; ?>">
                        <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
                        <button class="btn btn-sm <?php echo $p['is_featured'] ? 'btn-warning' : 'btn-outline-warning'; ?>" title="<?php echo $p['is_featured'] ? 'Unfeature' : 'Feature'; ?>">
                            <i class="fas fa-star" style="font-size:.7rem;"></i>
                        </button>
                    </form>
                    <!-- Delete -->
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this photo?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                        <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
                        <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash" style="font-size:.7rem;"></i></button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Upload Photo</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="upload">
                <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Photo <span class="text-danger">*</span></label>
                        <input type="file" name="photo" class="form-control" accept="image/*" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Select category --</option>
                            <?php foreach ($cats as $c): ?>
                            <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Title <span class="text-muted fw-normal">(optional)</span></label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Sunset at Pantai Morib">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Caption <span class="text-muted fw-normal">(optional)</span></label>
                        <textarea name="caption" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="featuredCheck">
                        <label class="form-check-label" for="featuredCheck">Mark as Featured (shows on homepage)</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gold btn-sm"><i class="fas fa-upload me-1"></i> Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
