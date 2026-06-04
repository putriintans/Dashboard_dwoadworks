<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Adventure Works Dashboard' ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="assets/img/adworks.png">
    <link rel="icon" type="image/png" href="assets/img/adworks.png">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="https://cdn.plot.ly/plotly-2.27.0.min.js"></script>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <img src="assets/img/adworks.png" alt="Logo" style="width: 100px; height: 100px; object-fit: contain; margin-right: 10px;">
            <h2>Adventure Works</h2>
        </div>

        <div class="user-info">
            <i class="fas fa-user-circle"></i>
            <div>
                <div class="user-name"><?= $_SESSION['user_name'] ?></div>
                <div class="user-role"><?= $_SESSION['user_role'] ?></div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="index.php" class="<?= $current_page === 'index.php' ? 'active' : '' ?>">
                <i class="fas fa-home"></i>
                <span>Home</span>
            </a>

            <div class="nav-divider">Dashboards</div>

            <a href="sales.php" class="<?= $current_page === 'sales.php' ? 'active' : '' ?>">
                <i class="fas fa-dollar-sign"></i>
                <span>Sales Analysis</span>
            </a>

            <a href="product.php" class="<?= $current_page === 'product.php' ? 'active' : '' ?>">
                <i class="fas fa-box"></i>
                <span>Product Analysis</span>
            </a>

            <a href="customer.php" class="<?= $current_page === 'customer.php' ? 'active' : '' ?>">
                <i class="fas fa-users"></i>
                <span>Customer Analysis</span>
            </a>

            <a href="olap.php" class="<?= $current_page === 'olap.php' ? 'active' : '' ?>">
                <i class="fas fa-cube"></i>
                <span>OLAP Mondrian</span>
            </a>

            <div class="nav-divider">Others</div>

            <a href="about.php" class="<?= $current_page === 'about.php' ? 'active' : '' ?>">
                <i class="fas fa-info-circle"></i>
                <span>About</span>
            </a>

            <a href="logout.php" class="logout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <button class="toggle-sidebar" id="toggleSidebar">
                <i class="fas fa-bars"></i>
            </button>
            <h1><?= $page_title ?? 'Dashboard' ?></h1>
            <div class="topbar-right">
                <span class="datetime" id="datetime"></span>
            </div>
        </div>

        <div class="content-wrapper">