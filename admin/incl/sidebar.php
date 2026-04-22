<div class="sidebar">
    <div class="brand">
        <i class="fas fa-camera" style="color:var(--gold);margin-right:8px;"></i>
        <span>IqbalMedia</span>
        <div style="font-size:.7rem;color:#555;margin-top:3px;">Admin Panel</div>
    </div>
    <nav class="mt-2">
        <a href="dashboard.php" class="<?php echo ($current_page??'')==='dashboard' ? 'active' : ''; ?>">
            <i class="fas fa-chart-pie"></i> Dashboard
        </a>
        <a href="photos.php" class="<?php echo ($current_page??'')==='photos' ? 'active' : ''; ?>">
            <i class="fas fa-images"></i> Photos
        </a>
        <a href="categories.php" class="<?php echo ($current_page??'')==='categories' ? 'active' : ''; ?>">
            <i class="fas fa-folder"></i> Categories
        </a>
        <a href="settings.php" class="<?php echo ($current_page??'')==='settings' ? 'active' : ''; ?>">
            <i class="fas fa-cog"></i> Settings
        </a>
        <a href="logout.php" style="margin-top:auto;border-top:1px solid #1a1a1a;position:absolute;bottom:0;width:100%;">
            <i class="fas fa-sign-out-alt"></i> Log Out
        </a>
    </nav>
</div>
