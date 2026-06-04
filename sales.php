<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

$page_title = 'Sales Analysis Dashboard';
include 'includes/header.php';
?>

<div style="margin-bottom: 20px; background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08);">
    <h2 style="color: #667eea; margin-bottom: 10px;">
        <i class="fas fa-dollar-sign"></i> Sales Performance Analysis
    </h2>
    <p style="color: #666;">
        Analyze sales trends over the last 3 years and identify significant growth or decline periods.
        Click on charts to drill-down and explore detailed insights.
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
    <button id="resetFilters" style="margin-left: auto; padding: 8px 16px; background: #667eea; color: white; border: none; border-radius: 8px; cursor: pointer; display: none;">
        <i class="fas fa-redo"></i> Reset All
    </button>
</div>

<!-- Chart 1: Sales Trend Line Chart -->
<div class="charts-row">
    <div class="chart-container chart-full">
        <div class="chart-header">
            <div>
                <div class="chart-title">
                    <i class="fas fa-chart-line"></i> Sales Revenue Trend (Last 3 Years)
                </div>
                <div class="chart-subtitle">
                    Click on data points to drill-down into quarters and months
                </div>
            </div>
        </div>
        <div class="chart-body">
            <canvas id="trendChart"></canvas>
        </div>
    </div>
</div>

<!-- Chart 2 & 3: Variance and Regional Performance -->
<div class="charts-row">
    <div class="chart-container">
        <div class="chart-header">
            <div>
                <div class="chart-title">
                    <i class="fas fa-exchange-alt"></i> Year-over-Year Variance
                </div>
                <div class="chart-subtitle">
                    Monthly revenue changes compared to previous year
                </div>
            </div>
        </div>
        <div class="chart-body">
            <div id="varianceChart"></div>
        </div>
    </div>

    <div class="chart-container">
        <div class="chart-header">
            <div>
                <div class="chart-title">
                    <i class="fas fa-globe"></i> Top 15 Regions Performance
                </div>
                <div class="chart-subtitle">
                    Regions by revenue with YoY growth indicators
                </div>
            </div>
        </div>
        <div class="chart-body">
            <div id="regionalChart"></div>
        </div>
    </div>
</div>

<script src="assets/js/sales.js"></script>

<?php include 'includes/footer.php'; ?>