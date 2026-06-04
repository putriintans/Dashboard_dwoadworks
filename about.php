<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

$page_title = 'About Project';
include 'includes/header.php';
?>

<div class="about-container">
    <div class="about-section">
        <h2><i class="fas fa-graduation-cap"></i> Project Information</h2>
        <table style="width: 100%; border-collapse: collapse;">
            <tr style="border-bottom: 1px solid #e0e0e0;">
                <td style="padding: 15px; font-weight: 600; width: 200px;">Mata Kuliah</td>
                <td style="padding: 15px;">Data Warehouse & OLAP</td>
            </tr>
            <tr style="border-bottom: 1px solid #e0e0e0;">
                <td style="padding: 15px; font-weight: 600;">Paralel</td>
                <td style="padding: 15px;">D</td>
            </tr>
            <tr style="border-bottom: 1px solid #e0e0e0;">
                <td style="padding: 15px; font-weight: 600;">Tahun Ajaran</td>
                <td style="padding: 15px;">2025-2026</td>
            </tr>
            <tr style="border-bottom: 1px solid #e0e0e0;">
                <td style="padding: 15px; font-weight: 600;">Database</td>
                <td style="padding: 15px;">Adventure Works 2008</td>
            </tr>
            <tr>
                <td style="padding: 15px; font-weight: 600;">Project Type</td>
                <td style="padding: 15px;">Final Project - Data Warehouse Implementation</td>
            </tr>
        </table>
    </div>

    <div class="about-section">
        <h2><i class="fas fa-users"></i> Development Team</h2>
        <div class="team-grid">
            <div class="team-member">
                <i class="fas fa-user-circle"></i>
                <h4>Fathimatus Zahrotun Nisa</h4>
                <p>NPM: 22082010156</p>
                <p style="font-size: 12px; color: #999; margin-top: 5px;">Member 1</p>
            </div>

            <div class="team-member">
                <i class="fas fa-user-circle"></i>
                <h4>Ganes Dwi Febrianti</h4>
                <p>NPM: 22082010157</p>
                <p style="font-size: 12px; color: #999; margin-top: 5px;">Member 2</p>
            </div>

            <div class="team-member">
                <i class="fas fa-user-circle"></i>
                <h4>Navy Nurlyn Ajrina</h4>
                <p>NPM: 22082010158</p>
                <p style="font-size: 12px; color: #999; margin-top: 5px;">Member 3</p>
            </div>

            <div class="team-member">
                <i class="fas fa-user-circle"></i>
                <h4>Putri Intan Octavia Br Sipayung</h4>
                <p>NPM: 22082010159</p>
                <p style="font-size: 12px; color: #999; margin-top: 5px;">Member 4</p>
            </div>

            <div class="team-member">
                <i class="fas fa-user-circle"></i>
                <h4>Yuliani Purwitasari</h4>
                <p>NPM: 22082010168</p>
                <p style="font-size: 12px; color: #999; margin-top: 5px;">Member 5</p>
            </div>
        </div>
    </div>

    <div class="about-section">
        <h2><i class="fas fa-database"></i> Data Warehouse Architecture</h2>
        <h3>Schema Design</h3>
        <p style="color: #666; line-height: 1.8;">
            This project implements a <strong>Galaxy/Constellation Schema</strong> architecture with the following structure:
        </p>

        <div style="margin-top: 20px; background: #f8f9fa; padding: 20px; border-radius: 10px;">
            <h4 style="color: #667eea; margin-bottom: 15px;"><i class="fas fa-table"></i> Fact Tables (2)</h4>
            <ul style="line-height: 2;">
                <li><strong>fact_sales_order</strong> - Aggregate sales metrics per order</li>
                <li><strong>fact_sales_detail</strong> - Detail sales metrics per product line</li>
            </ul>

            <h4 style="color: #667eea; margin-top: 20px; margin-bottom: 15px;"><i class="fas fa-cube"></i> Dimension Tables (4)</h4>
            <ul style="line-height: 2;">
                <li><strong>dim_time</strong> - Temporal hierarchy (Year → Quarter → Month → Date)</li>
                <li><strong>dim_product</strong> - Product hierarchy (Category → Subcategory → Product)</li>
                <li><strong>dim_location</strong> - Geographic hierarchy (Group → Country → Territory)</li>
                <li><strong>dim_customer</strong> - Customer hierarchy (Type → Store Name)</li>
            </ul>
        </div>

        <h3>ETL Process</h3>
        <p style="color: #666; line-height: 1.8;">
            Data is extracted from the Adventure Works 2008 OLTP database, transformed to fit the dimensional model,
            and loaded into the data warehouse structure. The ETL process ensures data quality and consistency.
        </p>
    </div>

    <div class="about-section">
        <h2><i class="fas fa-chart-line"></i> Dashboard Features</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
            <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
                <h4 style="color: #667eea; margin-bottom: 10px;"><i class="fas fa-dollar-sign"></i> Sales Analysis</h4>
                <p style="font-size: 14px; color: #666; line-height: 1.6;">
                    3-year sales trends, YoY variance analysis, and regional performance tracking with drill-down capabilities.
                </p>
            </div>

            <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
                <h4 style="color: #764ba2; margin-bottom: 10px;"><i class="fas fa-box"></i> Product Analysis</h4>
                <p style="font-size: 14px; color: #666; line-height: 1.6;">
                    Category performance, top performers identification, and sales trend analysis by product hierarchy.
                </p>
            </div>

            <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
                <h4 style="color: #667eea; margin-bottom: 10px;"><i class="fas fa-users"></i> Customer Analysis</h4>
                <p style="font-size: 14px; color: #666; line-height: 1.6;">
                    Customer type comparison, territorial contributions, and revenue vs transaction analysis.
                </p>
            </div>

            <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
                <h4 style="color: #764ba2; margin-bottom: 10px;"><i class="fas fa-cube"></i> OLAP Mondrian</h4>
                <p style="font-size: 14px; color: #666; line-height: 1.6;">
                    Interactive pivot tables with full OLAP operations: slice, dice, roll-up, and drill-down.
                </p>
            </div>
        </div>
    </div>

    <div class="about-section">
        <h2><i class="fas fa-code"></i> Technology Stack</h2>
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-top: 20px;">
            <div style="background: #f8f9fa; padding: 15px; border-radius: 8px;">
                <strong style="color: #667eea;">Backend:</strong> PHP 8.2, MySQL/MariaDB
            </div>
            <div style="background: #f8f9fa; padding: 15px; border-radius: 8px;">
                <strong style="color: #667eea;">Frontend:</strong> HTML5, CSS3, JavaScript ES6
            </div>
            <div style="background: #f8f9fa; padding: 15px; border-radius: 8px;">
                <strong style="color: #667eea;">Visualization:</strong> Chart.js, Plotly.js
            </div>
            <div style="background: #f8f9fa; padding: 15px; border-radius: 8px;">
                <strong style="color: #667eea;">OLAP Engine:</strong> Mondrian OLAP, JPivot
            </div>
        </div>
    </div>

    <div class="about-section" style="text-align: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
        <i class="fas fa-university" style="font-size: 50px; margin-bottom: 15px;"></i>
        <h2 style="color: white;">Universitas Pembangunan Nasional "Veteran" Jawa Timur</h2>
        <p style="opacity: 0.9;">Fakultas Ilmu Komputer</p>
        <p style="opacity: 0.9;">Program Studi Sistem Informasi</p>
        <p style="margin-top: 20px; font-size: 14px; opacity: 0.8;">
            Dosen Pengampu: Abdul Rheza Efrat Najaf, S.Kom., M.Kom. || Muhammad Reza Pahlawan, S.Kom., M.Kom.
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>