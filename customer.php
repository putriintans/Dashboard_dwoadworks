<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

$page_title = 'Customer Analysis Dashboard';
include 'includes/header.php';
?>

<div style="margin-bottom: 20px; background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08);">
    <h2 style="color: #4facfe; margin-bottom: 10px;">
        <i class="fas fa-users"></i> Customer Behavior Analysis
    </h2>
    <p style="color: #666;">
        Compare customer types (Individual vs Store), analyze territorial contributions, and understand the relationship between revenue and transaction volume.
        Click on charts to filter and explore detailed insights.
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
    <button id="resetFilters" style="margin-left: auto; padding: 8px 16px; background: #4facfe; color: white; border: none; border-radius: 8px; cursor: pointer; display: none;">
        <i class="fas fa-redo"></i> Reset All
    </button>
</div>

<!-- Chart 1: Monthly Transaction Comparison -->
<div class="charts-row">
    <div class="chart-container chart-full">
        <div class="chart-header">
            <div>
                <div class="chart-title">
                    <i class="fas fa-chart-bar"></i> Monthly Transaction Count: Individual vs Store
                </div>
                <div class="chart-subtitle">
                    Percentage comparison of transaction volume by customer type
                </div>
            </div>
        </div>
        <div class="chart-body">
            <canvas id="monthlyChart"></canvas>
        </div>
    </div>
</div>

<!-- Chart 2 & 3: Territory and Revenue Comparison -->
<div class="charts-row">
    <div class="chart-container">
        <div class="chart-header">
            <div>
                <div class="chart-title">
                    <i class="fas fa-globe-americas"></i> Top 10 Territories by Revenue
                </div>
                <div class="chart-subtitle">
                    Revenue contribution by territory and customer type
                </div>
            </div>
        </div>
        <div class="chart-body">
            <div id="territoryChart"></div>
        </div>
    </div>

    <div class="chart-container">
        <div class="chart-header">
            <div>
                <div class="chart-title">
                    <i class="fas fa-balance-scale"></i> Revenue vs Transaction Volume
                </div>
                <div class="chart-subtitle">
                    Comparison of value and volume by customer type
                </div>
            </div>
        </div>
        <div class="chart-body">
            <div id="comparisonChart"></div>
        </div>
    </div>
</div>

<script src="assets/js/customer.js"></script>

<?php include 'includes/footer.php'; ?>