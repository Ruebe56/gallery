<?php
$current_page = 'categories';
$page_title   = 'Categories';
require_once __DIR__ . '/incl/auth.php';
require_once __DIR__ . '/../src/imgur.php';

$flash_ok = $flash_err = '';

// ─── POST: Add ────────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    if (!verify_csrf($_POST['csrf'] ?? '')) { $flash_err = 'Invalid request.'; goto render; }

    $name = trim($_POST['name'] ?? '');
    $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name));

    if (empty($name)) { $flash_err = 'Category name required.'; goto render; }

    $cover_url = $cover_hash = null;
    if (!empty($_FILES['cover']['tmp_name'])) {
        $imgur = new Imgur();
        $res   = $imgur->upload($_FILES['cover']['tmp_name']);
        if ($res) { $cover_url = $res['url']; $cover_hash = $res['delete_hash']; }
        else { $flash_err = 'Cover image upload to Imgur failed.'; goto render; }
    }

    $s = $db->prepare("INSERT INTO categories (name, slug, cover_imgur_url, cover_delete_hash, sort_order) VALUES (?, ?, ?, ?, (SELECT IFNULL(MAX(sort_order),0)+1 FROM categories c2))");
    $s->bind_param('ssss', $name, $slug, $cover_url, $cover_hash);
    $s->execute(); $s->close();
    $flash_ok = "Category \"$name\" added.";
}

// ─── POST: Delete ─────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (!verify_csrf($_POST['csrf'] ?? '')) { $flash_err = 'Invalid request.'; goto render; }
    $id = (int)($_POST['id'] ?? 0);

    // Delete cover from Imgur
    $r = $db->prepare("SELECT cover_delete_hash FROM categories WHERE id=?");
    $r->bind_param('i', $id); $r->execute();
    $row = $r->get_result()->fetch_assoc(); $r->close();
    if (!empty($row['cover_delete_hash'])) (new Imgur())->delete($row['cover_delete_hash']);

    $s = $db->prepare("DELETE FROM categories WHERE id=?");
    $s->bind_param('i', $id); $s->execute(); $s->close();
    $flash_ok = 'Category deleted.';
}

render:
// ─── Fetch categories ─────────────────────────────────────────────────────────
$cats = $db->query("SELECT c.*, COUNT(p.id) as photo_count FROM categories c LEFT JOIN photos p ON p.category_id = c.id GROUP BY c.id ORDER BY c.sort_order ASC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head><?php require_once __DIR__ . '/incl/head.php'; ?></head>
<body>
<?php require_once __DIR__ . '/incl/sidebar.php'; ?>
<div class="main">
    <div class="page-header d-flex justify-content-between align-items-center">
        <h4><i class="fas fa-folder me-2" style="color:var(--gold);"></i>Categories</h4>
        <button class="btn btn-gold btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus me-1"></i> Add Category
        </button>
    </div>

    <?php if ($flash_ok): ?><div class="flash-ok"><i class="fas fa-check-circle me-1"></i><?php echo htmlspecialchars($flash_ok); ?></div><?php endif; ?>
    <?php if ($flash_err): ?><div class="flash-err"><i class="fas fa-exclamation-circle me-1"></i><?php echo htmlspecialchars($flash_err); ?></div><?php endif; ?>

    <div class="card-box">
        <table class="table table-sm table-hover align-middle mb-0" style="font-size:.87rem;">
            <thead class="table-light">
                <tr><th>#</th><th>Cover</th><th>Name</th><th>Slug</th><th>Photos</th><th></th></tr>
            </thead>
            <tbody>
            <?php if (empty($cats)): ?>
            <tr><td colspan="6" class="text-center text-muted py-4">No categories yet.</td></tr>
            <?php else: ?>
            <?php foreach ($cats as $i => $cat): ?>
            <tr>
                <td class="text-muted"><?php echo $i + 1; ?></td>
                <td>
                    <?php if ($cat['cover_imgur_url']): ?>
                    <img src="<?php echo htmlspecialchars($cat['cover_imgur_url']); ?>" style="width:50px;height:38px;object-fit:cover;border-radius:4px;">
                    <?php else: ?>
                    <div style="width:50px;height:38px;background:#eee;border-radius:4px;display:flex;align-items:center;justify-content:center;"><i class="fas fa-image text-muted"></i></div>
                    <?php endif; ?>
                </td>
                <td><strong><?php echo htmlspecialchars($cat['name']); ?></strong></td>
                <td><code><?php echo htmlspecialchars($cat['slug']); ?></code></td>
                <td><?php echo $cat['photo_count']; ?></td>
                <td>
                    <form method="POST" onsubmit="return confirm('Delete this category and all its photos?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $cat['id']; ?>">
                        <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
                        <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Add Category</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category Name</label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. Wedding">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Cover Image <span class="text-muted fw-normal">(optional)</span></label>
                        <input type="file" name="cover" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gold btn-sm">Add Category</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
