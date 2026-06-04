<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'category_revenue':
            // Category and Subcategory Revenue - Include NULL categories
            $category = $_GET['category'] ?? null;
            $year = $_GET['year'] ?? null;

            // Get max year if not specified
            if (!$year) {
                $maxYearSql = "SELECT MAX(year) as max_year FROM dim_time";
                $maxYearStmt = $pdo->query($maxYearSql);
                $year = $maxYearStmt->fetch()['max_year'];
            }

            if ($category) {
                // Get subcategories for selected category
                if ($category === 'Uncategorized') {
                    // Special handling for uncategorized products
                    $sql = "SELECT 
                                'No Subcategory' as subcategory_name,
                                SUM(fsd.line_total) as total_revenue,
                                SUM(fsd.item_qty) as total_quantity
                            FROM fact_sales_detail fsd
                            JOIN dim_product dp ON fsd.product_id = dp.product_id
                            JOIN dim_time dt ON fsd.time_id = dt.time_id
                            WHERE (dp.category_name IS NULL OR dp.subcategory_name IS NULL)
                            AND dt.year = :year
                            GROUP BY subcategory_name
                            ORDER BY total_revenue DESC";
                } else {
                    $sql = "SELECT 
                                COALESCE(dp.subcategory_name, 'No Subcategory') as subcategory_name,
                                SUM(fsd.line_total) as total_revenue,
                                SUM(fsd.item_qty) as total_quantity
                            FROM fact_sales_detail fsd
                            JOIN dim_product dp ON fsd.product_id = dp.product_id
                            JOIN dim_time dt ON fsd.time_id = dt.time_id
                            WHERE dp.category_name = :category
                            AND dt.year = :year
                            GROUP BY dp.subcategory_name
                            ORDER BY total_revenue DESC";
                }

                $stmt = $pdo->prepare($sql);
                if ($category !== 'Uncategorized') {
                    $stmt->bindParam(':category', $category);
                }
                $stmt->bindParam(':year', $year);
            } else {
                // Get all categories including NULL
                $sql = "SELECT 
                            COALESCE(dp.category_name, 'Uncategorized') as category_name,
                            SUM(fsd.line_total) as total_revenue,
                            SUM(fsd.item_qty) as total_quantity
                        FROM fact_sales_detail fsd
                        JOIN dim_product dp ON fsd.product_id = dp.product_id
                        JOIN dim_time dt ON fsd.time_id = dt.time_id
                        WHERE dt.year = :year
                        GROUP BY dp.category_name
                        ORDER BY total_revenue DESC";

                $stmt = $pdo->prepare($sql);
                $stmt->bindParam(':year', $year);
            }

            $stmt->execute();
            echo json_encode($stmt->fetchAll());
            break;

        case 'trend_analysis':
            // Trend analysis for subcategories (last 12 months)
            $category = $_GET['category'] ?? null;
            $subcategory = $_GET['subcategory'] ?? null;

            // Get latest date from data
            $maxDateSql = "SELECT MAX(full_date) as max_date FROM dim_time";
            $maxDateStmt = $pdo->query($maxDateSql);
            $maxDate = $maxDateStmt->fetch()['max_date'];

            $sql = "SELECT 
                        dt.year,
                        dt.month,
                        dt.month_name,
                        COALESCE(dp.category_name, 'Uncategorized') as category_name,
                        COALESCE(dp.subcategory_name, 'No Subcategory') as subcategory_name,
                        SUM(fsd.line_total) as monthly_revenue,
                        SUM(fsd.item_qty) as monthly_quantity
                    FROM fact_sales_detail fsd
                    JOIN dim_product dp ON fsd.product_id = dp.product_id
                    JOIN dim_time dt ON fsd.time_id = dt.time_id
                    WHERE dt.full_date >= DATE_SUB(:max_date, INTERVAL 12 MONTH)";

            if ($category) {
                if ($category === 'Uncategorized') {
                    $sql .= " AND dp.category_name IS NULL";
                } else {
                    $sql .= " AND dp.category_name = :category";
                }
            }
            if ($subcategory) {
                if ($subcategory === 'No Subcategory') {
                    $sql .= " AND dp.subcategory_name IS NULL";
                } else {
                    $sql .= " AND dp.subcategory_name = :subcategory";
                }
            }

            $sql .= " GROUP BY dt.year, dt.month, dt.month_name, dp.category_name, dp.subcategory_name
                     ORDER BY dt.year, dt.month";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':max_date', $maxDate);
            if ($category && $category !== 'Uncategorized') $stmt->bindParam(':category', $category);
            if ($subcategory && $subcategory !== 'No Subcategory') $stmt->bindParam(':subcategory', $subcategory);
            $stmt->execute();

            echo json_encode($stmt->fetchAll());
            break;

        case 'top_products':
            // Top products by subcategory - Include NULL
            $category = $_GET['category'] ?? null;
            $subcategory = $_GET['subcategory'] ?? null;
            $year = $_GET['year'] ?? null;
            $limit = $_GET['limit'] ?? 10;

            // Get max year if not specified
            if (!$year) {
                $maxYearSql = "SELECT MAX(year) as max_year FROM dim_time";
                $maxYearStmt = $pdo->query($maxYearSql);
                $year = $maxYearStmt->fetch()['max_year'];
            }

            $sql = "SELECT 
                        dp.product_name,
                        dp.product_number,
                        COALESCE(dp.subcategory_name, 'No Subcategory') as subcategory_name,
                        COALESCE(dp.category_name, 'Uncategorized') as category_name,
                        SUM(fsd.line_total) as total_revenue,
                        SUM(fsd.item_qty) as total_quantity,
                        AVG(fsd.unit_price) as avg_price
                    FROM fact_sales_detail fsd
                    JOIN dim_product dp ON fsd.product_id = dp.product_id
                    JOIN dim_time dt ON fsd.time_id = dt.time_id
                    WHERE dt.year = :year";

            if ($category) {
                if ($category === 'Uncategorized') {
                    $sql .= " AND dp.category_name IS NULL";
                } else {
                    $sql .= " AND dp.category_name = :category";
                }
            }
            if ($subcategory) {
                if ($subcategory === 'No Subcategory') {
                    $sql .= " AND dp.subcategory_name IS NULL";
                } else {
                    $sql .= " AND dp.subcategory_name = :subcategory";
                }
            }

            $sql .= " GROUP BY dp.product_name, dp.product_number, dp.subcategory_name, dp.category_name
                     ORDER BY total_revenue DESC
                     LIMIT :limit";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':year', $year);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            if ($category && $category !== 'Uncategorized') $stmt->bindParam(':category', $category);
            if ($subcategory && $subcategory !== 'No Subcategory') $stmt->bindParam(':subcategory', $subcategory);
            $stmt->execute();

            echo json_encode($stmt->fetchAll());
            break;

        case 'subcategory_variance':
            // Subcategory performance variance (YoY or MoM) - Include NULL
            $category = $_GET['category'] ?? null;
            $year = $_GET['year'] ?? null;

            // Get max year if not specified
            if (!$year) {
                $maxYearSql = "SELECT MAX(year) as max_year FROM dim_time";
                $maxYearStmt = $pdo->query($maxYearSql);
                $year = $maxYearStmt->fetch()['max_year'];
            }

            $sql = "SELECT 
                        COALESCE(dp.subcategory_name, 'No Subcategory') as subcategory_name,
                        COALESCE(dp.category_name, 'Uncategorized') as category_name,
                        SUM(CASE WHEN dt.year = :year THEN fsd.line_total ELSE 0 END) as current_revenue,
                        SUM(CASE WHEN dt.year = :year - 1 THEN fsd.line_total ELSE 0 END) as previous_revenue,
                        (SUM(CASE WHEN dt.year = :year THEN fsd.line_total ELSE 0 END) - 
                         SUM(CASE WHEN dt.year = :year - 1 THEN fsd.line_total ELSE 0 END)) as variance,
                        CASE 
                            WHEN SUM(CASE WHEN dt.year = :year - 1 THEN fsd.line_total ELSE 0 END) > 0 
                            THEN ((SUM(CASE WHEN dt.year = :year THEN fsd.line_total ELSE 0 END) - 
                                   SUM(CASE WHEN dt.year = :year - 1 THEN fsd.line_total ELSE 0 END)) / 
                                   SUM(CASE WHEN dt.year = :year - 1 THEN fsd.line_total ELSE 0 END)) * 100
                            ELSE 0 
                        END as variance_pct
                    FROM fact_sales_detail fsd
                    JOIN dim_product dp ON fsd.product_id = dp.product_id
                    JOIN dim_time dt ON fsd.time_id = dt.time_id
                    WHERE dt.year IN (:year, :year - 1)";

            if ($category) {
                if ($category === 'Uncategorized') {
                    $sql .= " AND dp.category_name IS NULL";
                } else {
                    $sql .= " AND dp.category_name = :category";
                }
            }

            $sql .= " GROUP BY dp.subcategory_name, dp.category_name
                     HAVING current_revenue > 0 OR previous_revenue > 0
                     ORDER BY current_revenue DESC";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':year', $year, PDO::PARAM_INT);
            if ($category && $category !== 'Uncategorized') $stmt->bindParam(':category', $category);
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
