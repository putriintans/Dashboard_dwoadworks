<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'monthly_comparison':
            // Monthly revenue comparison: Individual vs Store - Last 12 months
            $territory = $_GET['territory'] ?? null;

            // Get latest date from data
            $maxDateSql = "SELECT MAX(full_date) as max_date FROM dim_time";
            $maxDateStmt = $pdo->query($maxDateSql);
            $maxDate = $maxDateStmt->fetch()['max_date'];

            $sql = "SELECT 
                        dt.year,
                        dt.month,
                        dt.month_name,
                        dc.customer_type,
                        COUNT(DISTINCT fso.sales_order_id) as transaction_count,
                        SUM(fso.total_due) as total_revenue
                    FROM fact_sales_order fso
                    JOIN dim_time dt ON fso.time_id = dt.time_id
                    JOIN dim_customer dc ON fso.customer_id = dc.customer_id
                    WHERE dt.full_date >= DATE_SUB(:max_date, INTERVAL 12 MONTH)";

            if ($territory) {
                $sql .= " AND fso.territory_id IN (
                    SELECT location_id FROM dim_location WHERE territory = :territory
                )";
            }

            $sql .= " GROUP BY dt.year, dt.month, dt.month_name, dc.customer_type
                     ORDER BY dt.year, dt.month, dc.customer_type";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':max_date', $maxDate);
            if ($territory) $stmt->bindParam(':territory', $territory);
            $stmt->execute();

            echo json_encode($stmt->fetchAll());
            break;

        case 'territory_performance':
            // Top territories by customer type - Last 12 months
            $customer_type = $_GET['customer_type'] ?? null;
            $month = $_GET['month'] ?? null;
            $year = $_GET['year'] ?? null;

            // Get latest date from data
            $maxDateSql = "SELECT MAX(full_date) as max_date FROM dim_time";
            $maxDateStmt = $pdo->query($maxDateSql);
            $maxDate = $maxDateStmt->fetch()['max_date'];

            $sql = "SELECT 
                        dl.territory,
                        dl.country_region,
                        dl.group as region_group,
                        dc.customer_type,
                        COUNT(DISTINCT fso.sales_order_id) as transaction_count,
                        SUM(fso.total_due) as total_revenue,
                        AVG(fso.total_due) as avg_order_value
                    FROM fact_sales_order fso
                    JOIN dim_time dt ON fso.time_id = dt.time_id
                    JOIN dim_customer dc ON fso.customer_id = dc.customer_id
                    JOIN dim_location dl ON fso.territory_id = dl.location_id
                    WHERE dt.full_date >= DATE_SUB(:max_date, INTERVAL 12 MONTH)";

            if ($customer_type) {
                $sql .= " AND dc.customer_type = :customer_type";
            }
            if ($month && $year) {
                $sql .= " AND dt.month = :month AND dt.year = :year";
            }

            $sql .= " GROUP BY dl.territory, dl.country_region, dl.group, dc.customer_type
                     ORDER BY total_revenue DESC
                     LIMIT 10";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':max_date', $maxDate);
            if ($customer_type) $stmt->bindParam(':customer_type', $customer_type);
            if ($month && $year) {
                $stmt->bindParam(':month', $month, PDO::PARAM_INT);
                $stmt->bindParam(':year', $year, PDO::PARAM_INT);
            }
            $stmt->execute();

            echo json_encode($stmt->fetchAll());
            break;

        case 'revenue_vs_transaction':
            // Revenue vs Transaction Count comparison - Last 12 months
            $territory = $_GET['territory'] ?? null;
            $month = $_GET['month'] ?? null;
            $year = $_GET['year'] ?? null;

            // Get latest date from data
            $maxDateSql = "SELECT MAX(full_date) as max_date FROM dim_time";
            $maxDateStmt = $pdo->query($maxDateSql);
            $maxDate = $maxDateStmt->fetch()['max_date'];

            $sql = "SELECT 
                        dc.customer_type,
                        COUNT(DISTINCT fso.sales_order_id) as transaction_count,
                        SUM(fso.total_due) as total_revenue,
                        AVG(fso.total_due) as avg_order_value,
                        SUM(fso.order_qty) as total_items
                    FROM fact_sales_order fso
                    JOIN dim_time dt ON fso.time_id = dt.time_id
                    JOIN dim_customer dc ON fso.customer_id = dc.customer_id";

            if ($territory) {
                $sql .= " JOIN dim_location dl ON fso.territory_id = dl.location_id";
            }

            $sql .= " WHERE dt.full_date >= DATE_SUB(:max_date, INTERVAL 12 MONTH)";

            if ($territory) {
                $sql .= " AND dl.territory = :territory";
            }
            if ($month && $year) {
                $sql .= " AND dt.month = :month AND dt.year = :year";
            }

            $sql .= " GROUP BY dc.customer_type
                     ORDER BY dc.customer_type";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':max_date', $maxDate);
            if ($territory) $stmt->bindParam(':territory', $territory);
            if ($month && $year) {
                $stmt->bindParam(':month', $month, PDO::PARAM_INT);
                $stmt->bindParam(':year', $year, PDO::PARAM_INT);
            }
            $stmt->execute();

            echo json_encode($stmt->fetchAll());
            break;

        case 'monthly_detail':
            // Detailed monthly breakdown for specific customer type - Last 12 months
            $customer_type = $_GET['customer_type'] ?? null;

            // Get latest date from data
            $maxDateSql = "SELECT MAX(full_date) as max_date FROM dim_time";
            $maxDateStmt = $pdo->query($maxDateSql);
            $maxDate = $maxDateStmt->fetch()['max_date'];

            $sql = "SELECT 
                        dt.year,
                        dt.month,
                        dt.month_name,
                        dc.customer_type,
                        COUNT(DISTINCT fso.sales_order_id) as transaction_count,
                        SUM(fso.total_due) as total_revenue,
                        AVG(fso.total_due) as avg_order_value
                    FROM fact_sales_order fso
                    JOIN dim_time dt ON fso.time_id = dt.time_id
                    JOIN dim_customer dc ON fso.customer_id = dc.customer_id
                    WHERE dt.full_date >= DATE_SUB(:max_date, INTERVAL 12 MONTH)";

            if ($customer_type) {
                $sql .= " AND dc.customer_type = :customer_type";
            }

            $sql .= " GROUP BY dt.year, dt.month, dt.month_name, dc.customer_type
                     ORDER BY dt.year, dt.month";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':max_date', $maxDate);
            if ($customer_type) $stmt->bindParam(':customer_type', $customer_type);
            $stmt->execute();

            echo json_encode($stmt->fetchAll());
            break;

        case 'customer_type_summary':
            // Summary statistics by customer type - Last 12 months
            // Get latest date from data
            $maxDateSql = "SELECT MAX(full_date) as max_date FROM dim_time";
            $maxDateStmt = $pdo->query($maxDateSql);
            $maxDate = $maxDateStmt->fetch()['max_date'];

            $sql = "SELECT 
                        dc.customer_type,
                        COUNT(DISTINCT dc.customer_id) as unique_customers,
                        COUNT(DISTINCT fso.sales_order_id) as total_orders,
                        SUM(fso.total_due) as total_revenue,
                        AVG(fso.total_due) as avg_order_value,
                        SUM(fso.order_qty) as total_items
                    FROM fact_sales_order fso
                    JOIN dim_time dt ON fso.time_id = dt.time_id
                    JOIN dim_customer dc ON fso.customer_id = dc.customer_id
                    WHERE dt.full_date >= DATE_SUB(:max_date, INTERVAL 12 MONTH)
                    GROUP BY dc.customer_type
                    ORDER BY total_revenue DESC";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':max_date', $maxDate);
            $stmt->execute();

            echo json_encode($stmt->fetchAll());
            break;

        case 'years':
            // Get available years
            $sql = "SELECT DISTINCT year FROM dim_time ORDER BY year DESC";
            $stmt = $pdo->query($sql);
            echo json_encode($stmt->fetchAll(PDO::FETCH_COLUMN));
            break;

        default:
            echo json_encode(['error' => 'Invalid action']);
    }
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
