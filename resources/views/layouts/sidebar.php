<?php if (!isset($_SESSION)) session_start(); ?>
<?php $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/public/css/theme.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/public/css/sidebar.css">
<script src="<?= BASE_URL ?>/public/js/theme.js"></script>

<!-- Mobile: hamburger toggle (only visible on small screens) -->
<button class="sidebar-hamburger no-print" id="sidebarToggle" aria-label="Open navigation">
    <i class="fas fa-bars"></i>
</button>

<!-- Mobile overlay backdrop -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="sidebar" id="appSidebar">
    <!-- Mobile close button -->
    <button class="sidebar-close-btn" id="sidebarClose" aria-label="Close navigation">
        <i class="fas fa-times"></i>
    </button>

    <div class="sidebar-logo">
        <h1>
            <i class="fas fa-flask"></i>
            Clinic Report
        </h1>
        <div class="logo-sub">Diagnostic Management System</div>
    </div>

    <nav class="sidebar-nav">
        <span class="nav-section-label">Main</span>

        <a href="<?= BASE_URL ?>/dashboard" class="nav-item <?= strpos($currentPath, '/dashboard') !== false ? 'active' : '' ?>">
            <i class="fas fa-home"></i> Dashboard
        </a>
        <a href="<?= BASE_URL ?>/patients" class="nav-item <?= strpos($currentPath, '/patients') !== false ? 'active' : '' ?>">
            <i class="fas fa-users"></i> Patients
        </a>
        <a href="<?= BASE_URL ?>/reports" class="nav-item <?= strpos($currentPath, '/reports') !== false ? 'active' : '' ?>">
            <i class="fas fa-file-medical"></i> Reports
        </a>

        <?php if (isset($_SESSION['user']) && in_array($_SESSION['user']['role'], ['admin', 'technician'])): ?>
        <span class="nav-section-label">Lab</span>
        <a href="<?= BASE_URL ?>/test-templates" class="nav-item <?= strpos($currentPath, '/test-templates') !== false ? 'active' : '' ?>">
            <i class="fas fa-vial"></i> Tests
        </a>
        <?php endif; ?>

        <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
        <span class="nav-section-label">Admin</span>
        <a href="<?= BASE_URL ?>/expenses" class="nav-item <?= strpos($currentPath, '/expenses') !== false ? 'active' : '' ?>">
            <i class="fas fa-receipt"></i> Expenses
        </a>
        <a href="<?= BASE_URL ?>/users" class="nav-item <?= strpos($currentPath, '/users') !== false ? 'active' : '' ?>">
            <i class="fas fa-user-cog"></i> Users
        </a>
        <a href="<?= BASE_URL ?>/settings" class="nav-item <?= strpos($currentPath, '/settings') !== false ? 'active' : '' ?>">
            <i class="fas fa-cog"></i> Settings
        </a>
        <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">
                <?= strtoupper(substr($_SESSION['user']['name'] ?? 'U', 0, 1)) ?>
            </div>
            <div class="user-details">
                <div class="user-name"><?= htmlspecialchars($_SESSION['user']['name'] ?? '') ?></div>
                <div class="user-role"><?= ucfirst($_SESSION['user']['role'] ?? '') ?></div>
            </div>
            <a href="<?= BASE_URL ?>/logout" class="logout-btn" title="Logout">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
</div>

<script>
(function () {
    const toggle  = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('appSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const closeBtn= document.getElementById('sidebarClose');

    function openSidebar() {
        sidebar.classList.add('is-open');
        overlay.classList.add('is-visible');
        document.body.classList.add('sidebar-open');
    }
    function closeSidebar() {
        sidebar.classList.remove('is-open');
        overlay.classList.remove('is-visible');
        document.body.classList.remove('sidebar-open');
    }

    toggle.addEventListener('click', openSidebar);
    closeBtn.addEventListener('click', closeSidebar);
    overlay.addEventListener('click', closeSidebar);

    // Close on nav link tap (mobile UX)
    sidebar.querySelectorAll('.nav-item').forEach(function(link) {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 768) closeSidebar();
        });
    });
})();
</script>
