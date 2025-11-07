<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <h3><i class="fas fa-heart"></i> Wedding Admin</h3>
        <button class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <div class="sidebar-user">
        <i class="fas fa-user-circle"></i>
        <div class="user-info">
            <h5><?php echo htmlspecialchars($_SESSION['admin_name'] ?? $_SESSION['admin_username']); ?></h5>
            <small><?php echo htmlspecialchars($_SESSION['admin_email'] ?? ''); ?></small>
        </div>
    </div>

    <nav class="sidebar-nav">
        <ul>
            <li class="<?php echo ($active_page ?? '') === 'dashboard' ? 'active' : ''; ?>">
                <a href="index.php">
                    <i class="fas fa-dashboard"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="<?php echo ($active_page ?? '') === 'event-info' ? 'active' : ''; ?>">
                <a href="event-info.php">
                    <i class="fas fa-info-circle"></i>
                    <span>Event Info</span>
                </a>
            </li>
            <li class="<?php echo ($active_page ?? '') === 'attire' ? 'active' : ''; ?>">
                <a href="attire.php">
                    <i class="fas fa-tshirt"></i>
                    <span>Dress Code</span>
                </a>
            </li>
            <li class="<?php echo ($active_page ?? '') === 'location' ? 'active' : ''; ?>">
                <a href="location.php">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Venue</span>
                </a>
            </li>
            <li class="<?php echo ($active_page ?? '') === 'gallery' ? 'active' : ''; ?>">
                <a href="gallery.php">
                    <i class="fas fa-images"></i>
                    <span>Gallery</span>
                </a>
            </li>
            <li class="<?php echo ($active_page ?? '') === 'timeline' ? 'active' : ''; ?>">
                <a href="timeline.php">
                    <i class="fas fa-clock"></i>
                    <span>Timeline</span>
                </a>
            </li>
            <li class="<?php echo ($active_page ?? '') === 'guests' ? 'active' : ''; ?>">
                <a href="guests.php">
                    <i class="fas fa-users"></i>
                    <span>Guests</span>
                </a>
            </li>
            <li class="<?php echo ($active_page ?? '') === 'rsvp' ? 'active' : ''; ?>">
                <a href="rsvp.php">
                    <i class="fas fa-envelope"></i>
                    <span>RSVP Responses</span>
                </a>
            </li>
            <li class="<?php echo ($active_page ?? '') === 'rsvp_codes' ? 'active' : ''; ?>">
                <a href="rsvp_codes.php">
                    <i class="fas fa-ticket-alt"></i>
                    <span>RSVP Codes</span>
                </a>
            </li>
        </ul>
    </nav>

    <div class="sidebar-footer">
        <a href="../index.php" target="_blank" class="btn btn-outline-light btn-sm w-100 mb-2">
            <i class="fas fa-eye"></i> View Website
        </a>
        <a href="#" onclick="handleLogout(); return false;" class="btn btn-danger btn-sm w-100">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</aside>

<div class="main-content">
    <div class="topbar">
        <button class="mobile-toggle" id="mobileToggle">
            <i class="fas fa-bars"></i>
        </button>
        <h4 class="page-title"><?php echo $page_title ?? 'Dashboard'; ?></h4>
        <div class="topbar-actions">
            <a href="../index.php" target="_blank" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-eye"></i> View Site
            </a>
            <a href="#" onclick="handleLogout(); return false;" class="btn btn-sm btn-danger">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
    <div class="content-area">
