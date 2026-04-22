<?php
require_once __DIR__ . '/src/dbconn.php';

$name     = setting($db, 'photographer_name', 'IqbalMedia');
$tagline  = setting($db, 'tagline', 'Capturing Moments That Last Forever');
$bio      = setting($db, 'bio', '');
$whatsapp = setting($db, 'whatsapp', '');
$ig       = setting($db, 'instagram', '');
$hero_img = setting($db, 'hero_imgur_url', '');

$categories = $db->query("SELECT c.*, COUNT(p.id) AS photo_count FROM categories c LEFT JOIN photos p ON p.category_id = c.id GROUP BY c.id ORDER BY c.sort_order ASC")->fetch_all(MYSQLI_ASSOC);
$featured   = $db->query("SELECT * FROM photos WHERE is_featured=1 ORDER BY sort_order ASC LIMIT 12")->fetch_all(MYSQLI_ASSOC);
$total_photos = (int)$db->query("SELECT COUNT(*) FROM photos")->fetch_row()[0];
$featured_count = (int)$db->query("SELECT COUNT(*) FROM photos WHERE is_featured=1")->fetch_row()[0];
$wa_link    = $whatsapp ? 'https://wa.me/' . preg_replace('/[^0-9]/', '', $whatsapp) . '?text=' . urlencode("Hi $name, I'm interested in your photography services.") : '#';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($name); ?> — Photography Portfolio</title>
    <meta name="description" content="<?php echo htmlspecialchars($tagline); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
    <link rel="stylesheet" href="css/app.css">
</head>
<body>

<!-- ── Navbar ──────────────────────────────────────────────────────────────── -->
<header id="navbar">
    <a href="index.php" class="brand">
        <i class="fas fa-camera" style="color:#38bdf8;"></i>
        <?php echo htmlspecialchars($name); ?>
    </a>
    <nav>
        <a href="#about">About</a>
        <a href="#categories">Categories</a>
        <a href="#featured">Featured</a>
        <a href="#contact">Contact</a>
        <a href="gallery.php" class="nav-gallery-btn">Gallery</a>
    </nav>
</header>

<!-- ── Hero ────────────────────────────────────────────────────────────────── -->
<section class="hero">
    <?php if ($hero_img): ?>
    <div class="hero-bg" style="background-image:url('<?php echo htmlspecialchars($hero_img); ?>')"></div>
    <div class="hero-overlay"></div>
    <?php else: ?>
    <div class="hero-gradient-bg"></div>
    <?php endif; ?>

    <div class="hero-content">
        <div>
            <div class="hero-badge">
                <i class="fas fa-camera"></i> Photography Portfolio
            </div>
            <h1 class="hero-title"><?php echo htmlspecialchars($name); ?></h1>
            <p class="hero-sub"><?php echo htmlspecialchars($tagline); ?></p>
            <div class="hero-btns">
                <a href="gallery.php" class="btn-primary">
                    <i class="fas fa-images"></i> View Gallery
                </a>
                <?php if ($whatsapp): ?>
                <a href="<?php echo $wa_link; ?>" target="_blank" class="btn-wa">
                    <i class="fab fa-whatsapp"></i> Book Now
                </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="hero-cards">
            <div class="hero-card">
                <div class="num"><?php echo $total_photos; ?>+</div>
                <div class="lbl">Photos Taken</div>
            </div>
            <div class="hero-card">
                <div class="num"><?php echo count($categories); ?>+</div>
                <div class="lbl">Categories</div>
            </div>
            <div class="hero-card hero-card-wide">
                <div style="font-size:.7rem;color:rgba(255,255,255,.6);text-transform:uppercase;letter-spacing:.12em;margin-bottom:10px;">Available For</div>
                <div>
                    <?php foreach ($categories as $cat): ?>
                    <span class="hero-tag"><?php echo htmlspecialchars($cat['name']); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="scroll-hint">
        <span>Scroll</span>
        <i class="fas fa-chevron-down"></i>
    </div>
</section>

<!-- ── About ────────────────────────────────────────────────────────────────── -->
<section id="about">
    <div class="container">
        <div class="about-grid">
            <div class="about-img-wrap" data-aos="fade-right" data-aos-duration="800">
                <?php if ($hero_img): ?>
                <img src="<?php echo htmlspecialchars($hero_img); ?>" alt="<?php echo htmlspecialchars($name); ?>">
                <?php else: ?>
                <div style="width:100%;border-radius:24px;background:#f1f5f9;aspect-ratio:4/5;display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-camera" style="color:#cbd5e1;font-size:4rem;"></i>
                </div>
                <?php endif; ?>
                <div class="about-badge">
                    <div class="num"><?php echo $featured_count; ?>+</div>
                    <div class="lbl">Featured Shots</div>
                </div>
            </div>

            <div class="about-text" data-aos="fade-left" data-aos-duration="800">
                <span class="section-label">About Me</span>
                <h2 class="section-title" style="margin-bottom:0;"><?php echo htmlspecialchars($name); ?></h2>
                <p><?php echo nl2br(htmlspecialchars($bio ?: "Professional photographer capturing life's most beautiful moments.")); ?></p>

                <div class="stat-grid">
                    <div class="stat-box">
                        <div class="num"><?php echo $total_photos; ?>+</div>
                        <div class="lbl">Photos</div>
                    </div>
                    <div class="stat-box">
                        <div class="num"><?php echo count($categories); ?></div>
                        <div class="lbl">Categories</div>
                    </div>
                    <div class="stat-box">
                        <div class="num">100%</div>
                        <div class="lbl">Passion</div>
                    </div>
                </div>

                <div class="about-btns">
                    <?php if ($whatsapp): ?>
                    <a href="<?php echo $wa_link; ?>" target="_blank" class="btn-wa"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                    <?php endif; ?>
                    <?php if ($ig): ?>
                    <a href="https://instagram.com/<?php echo htmlspecialchars($ig); ?>" target="_blank" class="btn-outline">
                        <i class="fab fa-instagram"></i> Instagram
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── Categories ───────────────────────────────────────────────────────────── -->
<section id="categories" style="background:var(--slate-50);">
    <div class="container">
        <div style="text-align:center;margin-bottom:48px;" data-aos="fade-up">
            <span class="section-label">Portfolio</span>
            <h2 class="section-title">Browse by Category</h2>
            <p style="color:var(--slate-500);margin-top:12px;font-size:.9rem;">Explore my work across different photography styles and occasions.</p>
        </div>

        <div class="cat-grid">
            <?php foreach ($categories as $i => $cat): ?>
            <a href="gallery.php?cat=<?php echo $cat['id']; ?>" class="cat-card" data-aos="fade-up" data-aos-delay="<?php echo $i * 80; ?>">
                <?php if ($cat['cover_imgur_url']): ?>
                <img src="<?php echo htmlspecialchars($cat['cover_imgur_url']); ?>" alt="<?php echo htmlspecialchars($cat['name']); ?>">
                <?php else: ?>
                <div class="cat-placeholder"><i class="fas fa-images"></i></div>
                <?php endif; ?>
                <div class="cat-overlay"></div>
                <div class="cat-info">
                    <div class="name"><?php echo htmlspecialchars($cat['name']); ?></div>
                    <div class="count"><?php echo $cat['photo_count']; ?> photos</div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ── Featured ─────────────────────────────────────────────────────────────── -->
<?php if (!empty($featured)): ?>
<section id="featured">
    <div class="container">
        <div class="featured-header" data-aos="fade-up">
            <div>
                <span class="section-label">Highlights</span>
                <h2 class="section-title">Featured Work</h2>
            </div>
            <a href="gallery.php" class="btn-outline" style="display:inline-flex;">View All <i class="fas fa-arrow-right" style="font-size:.75rem;margin-left:4px;"></i></a>
        </div>

        <div class="masonry" data-aos="fade-up" data-aos-delay="100">
            <?php foreach ($featured as $p): ?>
            <div class="masonry-item">
                <a href="<?php echo htmlspecialchars($p['imgur_url']); ?>" class="glightbox"
                   data-title="<?php echo htmlspecialchars($p['title'] ?? ''); ?>"
                   data-description="<?php echo htmlspecialchars($p['caption'] ?? ''); ?>">
                    <img src="<?php echo htmlspecialchars($p['imgur_url']); ?>"
                         alt="<?php echo htmlspecialchars($p['title'] ?? ''); ?>" loading="lazy">
                    <div class="hover-icon">
                        <span><i class="fas fa-expand" style="margin-right:4px;"></i> View</span>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ── Contact ──────────────────────────────────────────────────────────────── -->
<section id="contact" style="background:var(--brand-600);">
    <div class="container">
        <div class="contact-grid">
            <div data-aos="fade-right">
                <span class="contact-section-label">Get In Touch</span>
                <h2 class="contact-title">Ready to Book a Session?</h2>
                <p class="contact-sub">Let's talk about your project. Whether it's a wedding, event, portrait, or scenery — I'd love to capture it for you.</p>

                <?php if ($whatsapp): ?>
                <a href="<?php echo $wa_link; ?>" target="_blank" class="contact-link">
                    <div class="contact-icon" style="background:var(--green-500);">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <div>
                        <div class="lbl">Chat directly on</div>
                        <div class="val"><?php echo htmlspecialchars($whatsapp); ?></div>
                    </div>
                    <i class="fas fa-arrow-right arrow"></i>
                </a>
                <?php endif; ?>

                <?php if ($ig): ?>
                <a href="https://instagram.com/<?php echo htmlspecialchars($ig); ?>" target="_blank" class="contact-link">
                    <div class="contact-icon" style="background:linear-gradient(135deg,#ec4899,#9333ea);">
                        <i class="fab fa-instagram"></i>
                    </div>
                    <div>
                        <div class="lbl">Follow on</div>
                        <div class="val">@<?php echo htmlspecialchars($ig); ?></div>
                    </div>
                    <i class="fas fa-arrow-right arrow"></i>
                </a>
                <?php endif; ?>
            </div>

            <div class="contact-panel" data-aos="fade-left">
                <h3>Available For</h3>
                <?php
                $services = ['Wedding Photography','Event Coverage','Portrait Sessions','Scenery & Travel','Product Photography','Corporate Events'];
                foreach ($services as $s): ?>
                <div class="service-item">
                    <i class="fas fa-check"></i> <?php echo $s; ?>
                </div>
                <?php endforeach; ?>
                <?php if ($whatsapp): ?>
                <a href="<?php echo $wa_link; ?>" target="_blank" class="btn-wa-white">
                    <i class="fab fa-whatsapp" style="margin-right:6px;"></i> Start a Conversation
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- ── Footer ───────────────────────────────────────────────────────────────── -->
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
AOS.init({ once: true, duration: 700, easing: 'ease-out-cubic' });

const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 60);
});
</script>
</body>
</html>
