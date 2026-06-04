<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

$page_title = 'Dashboard Home';
include 'includes/header.php';
?>

<div class="welcome-banner" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 40px; border-radius: 15px; margin-bottom: 30px;">
    <h2 style="font-size: 32px; margin-bottom: 10px;">
        <i class="fas fa-chart-line"></i> Welcome, <?= $_SESSION['user_name'] ?>!
    </h2>
    <p style="font-size: 16px; opacity: 0.9;">
        Adventure Works Data Warehouse & OLAP Dashboard - Comprehensive Business Intelligence Analysis
    </p>
</div>

<div class="dashboard-grid">
    <a href="sales.php" class="dashboard-card">
        <div class="card-icon sales">
            <i class="fas fa-dollar-sign"></i>
        </div>
        <h3>Sales Analysis</h3>
        <p>Analyze sales trends, revenue performance, and identify growth opportunities across different time periods and regions.</p>
    </a>

    <a href="product.php" class="dashboard-card">
        <div class="card-icon product">
            <i class="fas fa-box"></i>
        </div>
        <h3>Product Analysis</h3>
        <p>Explore product performance, category contributions, and identify top performers and declining products.</p>
    </a>

    <a href="customer.php" class="dashboard-card">
        <div class="card-icon customer">
            <i class="fas fa-users"></i>
        </div>
        <h3>Customer Analysis</h3>
        <p>Understand customer behavior, segment performance, and regional contributions to revenue.</p>
    </a>

    <a href="olap.php" class="dashboard-card">
        <div class="card-icon olap">
            <i class="fas fa-cube"></i>
        </div>
        <h3>OLAP Mondrian</h3>
        <p>Interactive OLAP analysis with drill-down capabilities across multiple dimensions using Mondrian.</p>
    </a>
</div>

<div class="about-section">
    <h2><i class="fas fa-info-circle"></i> About This Dashboard</h2>
    <p style="line-height: 1.8; color: #666;">
        This Business Intelligence dashboard provides comprehensive analysis of Adventure Works sales data using modern data warehousing techniques.
        The system implements a star schema with dimensional modeling, enabling efficient OLAP operations and interactive drill-down analysis.
    </p>

    <div style="margin-top: 30px; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
        <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
            <i class="fas fa-database" style="font-size: 30px; color: #667eea; margin-bottom: 10px;"></i>
            <h4>Data Warehouse</h4>
            <p style="font-size: 14px; color: #666;">Star schema with 4 dimension tables and 2 fact tables</p>
        </div>

        <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
            <i class="fas fa-chart-bar" style="font-size: 30px; color: #764ba2; margin-bottom: 10px;"></i>
            <h4>Interactive Charts</h4>
            <p style="font-size: 14px; color: #666;">Drill-down and cross-filtering capabilities</p>
        </div>

        <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
            <i class="fas fa-filter" style="font-size: 30px; color: #667eea; margin-bottom: 10px;"></i>
            <h4>OLAP Operations</h4>
            <p style="font-size: 14px; color: #666;">Slice, dice, roll-up, and drill-down analysis</p>
        </div>

        <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
            <i class="fas fa-clock" style="font-size: 30px; color: #764ba2; margin-bottom: 10px;"></i>
            <h4>Real-time Updates</h4>
            <p style="font-size: 14px; color: #666;">Dynamic data retrieval from warehouse</p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>