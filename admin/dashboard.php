<?php
$current_page = 'dashboard';
$page_title   = 'Dashboard';
require_once __DIR__ . '/incl/auth.php';

$total_photos     = $db->query("SELECT COUNT(*) FROM photos")->fetch_row()[0];
$total_categories = $db->query("SELECT COUNT(*) FROM categories")->fetch_row()[0];
$total_featured   = $db->query("SELECT COUNT(*) FROM photos WHERE is_featured=1")->fetch_row()[0];
$recent_photos    = $db->query("SELECT p.*, c.name AS cat_name FROM photos p JOIN categories c ON c.id=p.category_id ORDER BY p.created_at DESC LIMIT 8")->fetch_all(MYSQLI_ASSOC);
$photographer_name = setting($db, 'photographer_name', 'IqbalMedia');
?>
<!DOCTYPE html>
<html lang="en">
<head><?php require_once __DIR__ . '/incl/head.php'; ?>
<style>
.stat-card { background:#fff; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,.07); padding:20px 22px; display:flex; align-items:center; gap:16px; }
.stat-card .icon { width:48px; height:48px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.3rem; }
.stat-card .num { font-size:1.8rem; font-weight:700; color:#1a1a1a; line-height:1; }
.stat-card .lbl { font-size:.78rem; color:#888; }
.recent-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(140px,1fr)); gap:10px; }
.recent-grid img { width:100%; height:100px; object-fit:cover; border-radius:6px; }
</style>
</head>
<body>
<?php require_once __DIR__ . '/incl/sidebar.php'; ?>
<div class="main">
    <div class="page-header">
        <h4>Welcome back, <?php echo htmlspecialchars($admin_username); ?>~</h4>
        <div style="font-size:.83rem;color:#888;"><?php echo htmlspecialchars($photographer_name); ?> Portfolio Admin</div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="icon" style="background:#fff8e1;"><i class="fas fa-images" style="color:var(--gold);"></i></div>
                <div><div class="num"><?php echo $total_photos; ?></div><div class="lbl">Total Photos</div></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="icon" style="background:#e8f5e9;"><i class="fas fa-folder" style="color:#4caf50;"></i></div>
                <div><div class="num"><?php echo $total_categories; ?></div><div class="lbl">Categories</div></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="icon" style="background:#fff3e0;"><i class="fas fa-star" style="color:#ff9800;"></i></div>
                <div><div class="num"><?php echo $total_featured; ?></div><div class="lbl">Featured Photos</div></div>
            </div>
        </div>
    </div>

    <div class="card-box">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0">Recently Uploaded</h6>
            <a href="photos.php" class="btn btn-sm btn-outline-secondary">View All</a>
        </div>
        <?php if (empty($recent_photos)): ?>
        <div class="text-center text-muted py-4">No photos yet. <a href="photos.php">Upload your first photo.</a></div>
        <?php else: ?>
        <div class="recent-grid">
            <?php foreach ($recent_photos as $p): ?>
            <div style="position:relative;">
                <img src="<?php echo htmlspecialchars($p['imgur_url']); ?>" alt="">
                <?php if ($p['is_featured']): ?>
                <span style="position:absolute;top:4px;right:4px;background:var(--gold);color:#fff;font-size:.6rem;padding:2px 6px;border-radius:4px;font-weight:700;">★</span>
                <?php endif; ?>
                <div style="font-size:.72rem;color:#666;margin-top:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?php echo htmlspecialchars($p['cat_name']); ?></div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <div class="card-box">
        <h6 class="fw-bold mb-3">Quick Links</h6>
        <div class="d-flex gap-2 flex-wrap">
            <a href="photos.php" class="btn btn-gold btn-sm"><i class="fas fa-upload me-1"></i> Upload Photos</a>
            <a href="categories.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-folder me-1"></i> Manage Categories</a>
            <a href="settings.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-cog me-1"></i> Site Settings</a>
            <a href="../index.php" target="_blank" class="btn btn-outline-dark btn-sm"><i class="fas fa-eye me-1"></i> View Website</a>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
