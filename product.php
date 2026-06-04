<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

$page_title = 'Product Analysis Dashboard';
include 'includes/header.php';
?>

<div style="margin-bottom: 20px; background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08);">
    <h2 style="color: #f5576c; margin-bottom: 10px;">
        <i class="fas fa-box"></i> Product Performance Analysis
    </h2>
    <p style="color: #666;">
        Analyze product categories and subcategories to identify top performers and declining products.
        Click on categories to drill-down into subcategories and view detailed product rankings.
    </p>
</div>

<!-- Filters -->
<div style="margin-bottom: 20px; background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); display: flex; gap: 15px; align-items: center;">
    <div>
        <label style="font-weight: 600; margin-right: 10px;">Active Filters:</label>
    </div>
    <div id="activeFilters" style="display: flex; gap: 10px; flex-wrap: wrap;">
        <span class="filter-badge" style="background: #ccc; cursor: default;">
            <i class="fas fa-filter"></i> No filters active
        </span>
    </div>
    <button id="resetFilters" style="margin-left: auto; padding: 8px 16px; background: #f5576c; color: white; border: none; border-radius: 8px; cursor: pointer; display: none;">
        <i class="fas fa-redo"></i> Reset All
    </button>
</div>

<!-- Chart 1: Category/Subcategory Revenue -->
<div class="charts-row">
    <div class="chart-container chart-full">
        <div class="chart-header">
            <div>
                <div class="chart-title">
                    <i class="fas fa-chart-bar"></i> <span id="categoryChartTitle">Product Category Revenue</span>
                </div>
                <div class="chart-subtitle">
                    Click on bars to drill-down into subcategories
                </div>
            </div>
        </div>
        <div class="chart-body">
            <canvas id="categoryChart"></canvas>
        </div>
    </div>
</div>

<!-- Chart 2 & 3: Trend and Top Products -->
<div class="charts-row">
    <div class="chart-container">
        <div class="chart-header">
            <div>
                <div class="chart-title">
                    <i class="fas fa-chart-line"></i> Sales Trend Analysis
                </div>
                <div class="chart-subtitle">
                    Year-over-Year variance by subcategory
                </div>
            </div>
        </div>
        <div class="chart-body">
            <div id="trendChart"></div>
        </div>
    </div>

    <div class="chart-container">
        <div class="chart-header">
            <div>
                <div class="chart-title">
                    <i class="fas fa-trophy"></i> Top 10 Products Ranking
                </div>
                <div class="chart-subtitle">
                    Best performers by revenue
                </div>
            </div>
        </div>
        <div class="chart-body">
            <div id="rankingChart"></div>
        </div>
    </div>
</div>

<script src="assets/js/product.js"></script>

<?php include 'includes/footer.php'; ?>