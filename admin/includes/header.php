<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Compute relative roots safely
if (file_exists(__DIR__ . '/../../login.php')) {
    $app_root = (file_exists('dashboard.php')) ? '../' : '../../';
    $admin_root = (file_exists('dashboard.php')) ? './' : '../';
} else {
    $app_root = '../';
    $admin_root = './';
}

if (!isset($_SESSION['username'])) {
    header("Location: " . $app_root . "login.php");
    exit();
}

$current_user = $_SESSION['username'];
$page_title = isset($page_title) ? $page_title : 'Admin Dashboard';
$active_menu = isset($active_menu) ? $active_menu : 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> - BookStore Admin</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Admin Custom CSS -->
    <link rel="stylesheet" href="<?php echo $app_root; ?>assets/css/admin.css">
</head>
<body>

<div class="admin-wrapper">

    <!-- Mobile Drawer Backdrop -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Admin Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <a href="<?php echo $admin_root; ?>dashboard.php" class="sidebar-brand">
            <div class="brand-icon-box">
                <i class="bi bi-book-half"></i>
            </div>
            <div class="brand-text">BookStore</div>
            <span class="brand-badge">ADMIN</span>
        </a>

        <div class="sidebar-menu">
            <div class="menu-category">Main Menu</div>
            <a href="<?php echo $admin_root; ?>dashboard.php" class="sidebar-link <?php echo ($active_menu === 'dashboard') ? 'active' : ''; ?>">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>
            
            <div class="menu-category">Catalog & Inventory</div>
            <a href="<?php echo $admin_root; ?>books/view_book.php" class="sidebar-link <?php echo ($active_menu === 'books') ? 'active' : ''; ?>">
                <i class="bi bi-journal-bookmark-fill"></i>
                <span>Books</span>
            </a>
            <a href="<?php echo $admin_root; ?>categories/view_category.php" class="sidebar-link <?php echo ($active_menu === 'categories') ? 'active' : ''; ?>">
                <i class="bi bi-folder-fill"></i>
                <span>Categories</span>
            </a>
            
            <div class="menu-category">Sales & People</div>
            <a href="<?php echo $admin_root; ?>orders/view_order.php" class="sidebar-link <?php echo ($active_menu === 'orders') ? 'active' : ''; ?>">
                <i class="bi bi-cart-check-fill"></i>
                <span>Orders</span>
            </a>
            <a href="<?php echo $admin_root; ?>customers/view_customer.php" class="sidebar-link <?php echo ($active_menu === 'customers') ? 'active' : ''; ?>">
                <i class="bi bi-people-fill"></i>
                <span>Customers</span>
            </a>

            <div class="menu-category">External</div>
            <a href="<?php echo $app_root; ?>index.php" target="_blank" class="sidebar-link">
                <i class="bi bi-shop"></i>
                <span>View Storefront</span>
            </a>
        </div>

        <div class="sidebar-footer">
            <div class="user-profile-widget">
                <div class="user-avatar-initials">
                    <?php echo strtoupper(substr($current_user, 0, 1)); ?>
                </div>
                <div class="user-name-role">
                    <div class="user-name"><?php echo htmlspecialchars($current_user); ?></div>
                    <div class="user-role">Administrator</div>
                </div>
                <a href="<?php echo $app_root; ?>logout.php" class="btn text-danger p-0 ms-auto" title="Sign Out">
                    <i class="bi bi-box-arrow-right fs-5"></i>
                </a>
            </div>
        </div>
    </aside>

    <!-- Admin Main Section -->
    <div class="admin-main">
        <!-- Topbar -->
        <header class="admin-topbar">
            <div class="topbar-left">
                <button class="mobile-toggle-btn" id="sidebarToggle" aria-label="Toggle Navigation">
                    <i class="bi bi-list"></i>
                </button>
                <h1 class="page-title"><?php echo htmlspecialchars($page_title); ?></h1>
            </div>
            
            <div class="topbar-right">
                <a href="<?php echo $app_root; ?>index.php" class="btn btn-outline-primary btn-sm rounded-pill px-3" target="_blank">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Live Store
                </a>
                <a href="<?php echo $app_root; ?>logout.php" class="btn btn-danger btn-sm rounded-pill px-3">
                    <i class="bi bi-power me-1"></i> Logout
                </a>
            </div>
        </header>

        <!-- Main Content Wrapper -->
        <main class="admin-content">
