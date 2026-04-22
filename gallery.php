<?php
require_once __DIR__ . '/src/dbconn.php';

$name     = setting($db, 'photographer_name', 'IqbalMedia');
$whatsapp = setting($db, 'whatsapp', '');
$wa_link  = $whatsapp ? 'https://wa.me/' . preg_replace('/[^0-9]/', '', $whatsapp) : '#';

$categories = $db->query("SELECT c.*, COUNT(p.id) AS photo_count FROM categories c LEFT JOIN photos p ON p.category_id = c.id GROUP BY c.id ORDER BY c.sort_order ASC")->fetch_all(MYSQLI_ASSOC);

$filter_cat = (int)($_GET['cat'] ?? 0);

// Icon mapping by keyword in category name
$icon_map = [
    'wedding'    => 'fa-heart',
    'event'      => 'fa-calendar-alt',
    'portrait'   => 'fa-user',
    'scenery'    => 'fa-mountain',
    'landscape'  => 'fa-mountain',
    'nature'     => 'fa-leaf',
    'concert'    => 'fa-music',
    'sport'      => 'fa-running',
    'corporate'  => 'fa-briefcase',
    'festival'   => 'fa-star',
    'travel'     => 'fa-plane',
    'product'    => 'fa-box',
    'family'     => 'fa-users',
    'graduation' => 'fa-graduation-cap',
    'birthday'   => 'fa-birthday-cake',
    'street'     => 'fa-road',
    'fashion'    => 'fa-tshirt',
    'food'       => 'fa-utensils',
];

function catIcon(string $name, array $map): string {
    $key = strtolower($name);
    foreach ($map as $k => $icon) {
        if (str_contains($key, $k)) return $icon;
    }
    return 'fa-camera';
}

// Build grouped data
if ($filter_cat) {
    $active_cat = null;
    foreach ($categories as $c) {
        if ((int)$c['id'] === $filter_cat) { $active_cat = $c; break; }
    }
    $s = $db->prepare("SELECT p.*, c.name AS cat_name FROM photos p JOIN categories c ON c.id=p.category_id WHERE p.category_id=? ORDER BY p.sort_order ASC, p.created_at DESC");
    $s->bind_param('i', $filter_cat);
    $s->execute();
    $photos = $s->get_result()->fetch_all(MYSQLI_ASSOC);
    $s->close();
    $groups = $active_cat ? [array_merge($active_cat, ['photos' => $photos])] : [];
} else {
    $active_cat = null;
    $all_photos = $db->query("SELECT p.*, c.name AS cat_name FROM photos p JOIN categories c ON c.id=p.category_id ORDER BY p.sort_order ASC, p.created_at DESC")->fetch_all(MYSQLI_ASSOC);
    $cat_map = [];
    foreach ($categories as $cat) {
        $cat_map[$cat['id']] = array_merge($cat, ['photos' => []]);
    }
    foreach ($all_photos as $p) {
        if (isset($cat_map[$p['category_id']])) {
            $cat_map[$p['category_id']]['photos'][] = $p;
        }
    }
    $groups = array_values(array_filter($cat_map, fn($g) => !empty($g['photos'])));
}

$total = array_sum(array_map(fn($g) => count($g['photos']), $groups));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery<?php echo $active_cat ? ' — ' . htmlspecialchars($active_cat['name']) : ''; ?> — <?php echo htmlspecialchars($name); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
    <link rel="stylesheet" href="css/app.css">
</head>
<body>

<!-- Navbar -->
<header class="gallery-navbar">
    <a href="index.php" class="brand">
        <i class="fas fa-camera"></i> <?php echo htmlspecialchars($name); ?>
    </a>
    <nav>
        <a href="index.php#about">About</a>
        <a href="index.php#categories">Categories</a>
        <a href="index.php#contact">Contact</a>
        <a href="gallery.php" class="active">Gallery</a>
    </nav>
</header>

<!-- Page Header -->
<div class="gallery-page-header">
    <h1><?php echo $active_cat ? htmlspecialchars($active_cat['name']) : 'Photo Gallery'; ?></h1>
    <p>
        <?php if ($active_cat): ?>
            <?php echo $total; ?> photo<?php echo $total !== 1 ? 's' : ''; ?> in this category
        <?php else: ?>
            Browse photographs by category
        <?php endif; ?>
    </p>
</div>

<!-- Filter Bar -->
<div class="filter-bar">
    <a href="gallery.php">
        <button class="filter-btn <?php echo !$filter_cat ? 'active' : ''; ?>">
            <i class="fas fa-th"></i> All
        </button>
    </a>
    <?php foreach ($categories as $cat): if ((int)$cat['photo_count'] === 0) continue; ?>
    <a href="gallery.php?cat=<?php echo $cat['id']; ?>">
        <button class="filter-btn <?php echo $filter_cat === (int)$cat['id'] ? 'active' : ''; ?>">
            <i class="fas <?php echo catIcon($cat['name'], $icon_map); ?>"></i>
            <?php echo htmlspecialchars($cat['name']); ?>
        </button>
    </a>
    <?php endforeach; ?>
</div>

<!-- Gallery Body -->
<div class="gallery-body">
    <?php if (empty($groups)): ?>
    <div class="gallery-empty">
        <i class="fas fa-images"></i>
        No photos here yet.
    </div>

    <?php else: ?>
    <?php foreach ($groups as $i => $group):
        $hero = $group['photos'][0];
        $rest = array_slice($group['photos'], 1);
        $icon = catIcon($group['name'], $icon_map);
    ?>
    <div class="cat-section" data-aos="fade-up" data-aos-delay="<?php echo min($i * 60, 200); ?>">

        <!-- Category header -->
        <div class="cat-section-header">
            <div class="cat-section-icon"><i class="fas <?php echo $icon; ?>"></i></div>
            <span class="cat-section-name"><?php echo htmlspecialchars($group['name']); ?></span>
            <span class="cat-section-count"><?php echo count($group['photos']); ?> photo<?php echo count($group['photos']) !== 1 ? 's' : ''; ?></span>
        </div>

        <?php if (empty($rest)): ?>
        <!-- Single photo -->
        <div class="photo-group-single">
            <a href="<?php echo htmlspecialchars($hero['imgur_url']); ?>" class="photo-hero-card glightbox"
               data-title="<?php echo htmlspecialchars($hero['title'] ?? ''); ?>"
               data-description="<?php echo htmlspecialchars($hero['caption'] ?? ''); ?>">
                <img src="<?php echo htmlspecialchars($hero['imgur_url']); ?>"
                     alt="<?php echo htmlspecialchars($hero['title'] ?? ''); ?>" loading="lazy">
                <div class="photo-hero-overlay"></div>
                <div class="photo-hero-info">
                    <div class="photo-hero-cat"><?php echo htmlspecialchars($group['name']); ?></div>
                    <?php if ($hero['title']): ?>
                    <div class="photo-hero-title"><?php echo htmlspecialchars($hero['title']); ?></div>
                    <?php endif; ?>
                    <?php if ($hero['caption']): ?>
                    <div class="photo-hero-caption"><?php echo htmlspecialchars($hero['caption']); ?></div>
                    <?php endif; ?>
                </div>
            </a>
        </div>

        <?php else: ?>
        <!-- Hero + side grid -->
        <div class="photo-group">
            <!-- Hero (first photo) -->
            <a href="<?php echo htmlspecialchars($hero['imgur_url']); ?>" class="photo-hero-card glightbox"
               data-title="<?php echo htmlspecialchars($hero['title'] ?? ''); ?>"
               data-description="<?php echo htmlspecialchars($hero['caption'] ?? ''); ?>">
                <img src="<?php echo htmlspecialchars($hero['imgur_url']); ?>"
                     alt="<?php echo htmlspecialchars($hero['title'] ?? ''); ?>" loading="lazy">
                <div class="photo-hero-overlay"></div>
                <div class="photo-hero-info">
                    <div class="photo-hero-cat"><?php echo htmlspecialchars($group['name']); ?></div>
                    <?php if ($hero['title']): ?>
                    <div class="photo-hero-title"><?php echo htmlspecialchars($hero['title']); ?></div>
                    <?php endif; ?>
                    <?php if ($hero['caption']): ?>
                    <div class="photo-hero-caption"><?php echo htmlspecialchars($hero['caption']); ?></div>
                    <?php endif; ?>
                </div>
            </a>

            <!-- Side grid (remaining photos) -->
            <div class="photo-side-grid">
                <?php foreach ($rest as $p): ?>
                <div class="photo-side-card">
                    <a href="<?php echo htmlspecialchars($p['imgur_url']); ?>" class="card-img-wrap glightbox"
                       data-title="<?php echo htmlspecialchars($p['title'] ?? ''); ?>"
                       data-description="<?php echo htmlspecialchars($p['caption'] ?? ''); ?>">
                        <img src="<?php echo htmlspecialchars($p['imgur_url']); ?>"
                             alt="<?php echo htmlspecialchars($p['title'] ?? ''); ?>" loading="lazy">
                        <div class="card-view">
                            <span><i class="fas fa-expand" style="margin-right:4px;"></i>View</span>
                        </div>
                    </a>
                    <?php if ($p['title'] || $p['caption']): ?>
                    <div class="card-body">
                        <?php if ($p['title']): ?>
                        <div class="card-title"><?php echo htmlspecialchars($p['title']); ?></div>
                        <?php endif; ?>
                        <?php if ($p['caption']): ?>
                        <div class="card-caption"><?php echo htmlspecialchars($p['caption']); ?></div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Footer -->
<footer>
    &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($name); ?>. All rights reserved.
</footer>

<!-- WhatsApp FAB -->
<?php if ($whatsapp): ?>
<a href="<?php echo $wa_link; ?>" target="_blank" class="wa-fab">
    <i class="fab fa-whatsapp"></i>
</a>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
GLightbox({ selector: '.glightbox', loop: true });
AOS.init({ once: true, duration: 600, easing: 'ease-out-cubic' });
</script>
</body>
</html>
