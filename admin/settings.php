<?php
$current_page = 'settings';
$page_title   = 'Settings';
require_once __DIR__ . '/incl/auth.php';
require_once __DIR__ . '/../src/imgur.php';

$flash_ok = $flash_err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) { $flash_err = 'Invalid request.'; goto render; }

    $fields = ['photographer_name', 'tagline', 'bio', 'whatsapp', 'instagram'];
    foreach ($fields as $key) {
        $val = trim($_POST[$key] ?? '');
        $s = $db->prepare("INSERT INTO site_settings (`key`, `value`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)");
        $s->bind_param('ss', $key, $val); $s->execute(); $s->close();
    }

    // Hero image upload
    if (!empty($_FILES['hero_image']['tmp_name'])) {
        $old_hash = setting($db, 'hero_delete_hash');
        if ($old_hash) (new Imgur())->delete($old_hash);

        $imgur = new Imgur();
        $res   = $imgur->upload($_FILES['hero_image']['tmp_name']);
        if ($res) {
            foreach (['hero_imgur_url' => $res['url'], 'hero_delete_hash' => $res['delete_hash']] as $k => $v) {
                $s = $db->prepare("INSERT INTO site_settings (`key`, `value`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)");
                $s->bind_param('ss', $k, $v); $s->execute(); $s->close();
            }
        } else {
            $flash_err = 'Hero image upload to Imgur failed.';
            goto render;
        }
    }

    $flash_ok = 'Settings saved.';
}

render:
$s = ['photographer_name' => '', 'tagline' => '', 'bio' => '', 'whatsapp' => '', 'instagram' => '', 'hero_imgur_url' => ''];
$rows = $db->query("SELECT `key`, `value` FROM site_settings")->fetch_all(MYSQLI_ASSOC);
foreach ($rows as $r) if (array_key_exists($r['key'], $s)) $s[$r['key']] = $r['value'];
?>
<!DOCTYPE html>
<html lang="en">
<head><?php require_once __DIR__ . '/incl/head.php'; ?></head>
<body>
<?php require_once __DIR__ . '/incl/sidebar.php'; ?>
<div class="main">
    <div class="page-header"><h4><i class="fas fa-cog me-2" style="color:var(--gold);"></i>Site Settings</h4></div>

    <?php if ($flash_ok): ?><div class="flash-ok"><i class="fas fa-check-circle me-1"></i><?php echo htmlspecialchars($flash_ok); ?></div><?php endif; ?>
    <?php if ($flash_err): ?><div class="flash-err"><i class="fas fa-exclamation-circle me-1"></i><?php echo htmlspecialchars($flash_err); ?></div><?php endif; ?>

    <div class="card-box">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Photographer Name</label>
                    <input type="text" name="photographer_name" class="form-control" value="<?php echo htmlspecialchars($s['photographer_name']); ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tagline</label>
                    <input type="text" name="tagline" class="form-control" value="<?php echo htmlspecialchars($s['tagline']); ?>">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Bio</label>
                    <textarea name="bio" class="form-control" rows="3"><?php echo htmlspecialchars($s['bio']); ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">WhatsApp Number</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fab fa-whatsapp"></i></span>
                        <input type="text" name="whatsapp" class="form-control" value="<?php echo htmlspecialchars($s['whatsapp']); ?>" placeholder="601XXXXXXXX">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Instagram Username <span class="text-muted fw-normal">(optional)</span></label>
                    <div class="input-group">
                        <span class="input-group-text">@</span>
                        <input type="text" name="instagram" class="form-control" value="<?php echo htmlspecialchars($s['instagram']); ?>">
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Hero / Banner Image</label>
                    <?php if ($s['hero_imgur_url']): ?>
                    <div class="mb-2"><img src="<?php echo htmlspecialchars($s['hero_imgur_url']); ?>" style="max-height:140px;border-radius:8px;"></div>
                    <?php endif; ?>
                    <input type="file" name="hero_image" class="form-control" accept="image/*">
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-gold px-4">Save Settings</button>
            </div>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
