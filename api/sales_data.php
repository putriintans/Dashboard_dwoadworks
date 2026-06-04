<?php
require_once '../includes/config.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'trend':
            // Sales Trend - Last 3 Years (Monthly)
            $year = $_GET['year'] ?? null;
            $quarter = $_GET['quarter'] ?? null;

            // Get max year from data instead of current year
            $maxYearSql = "SELECT MAX(year) as max_year FROM dim_time";
            $maxYearStmt = $pdo->query($maxYearSql);
            $maxYear = $maxYearStmt->fetch()['max_year'];

            $sql = "SELECT 
                        dt.year,
                        dt.quarter,
                        dt.month,
                        dt.month_name,
                        SUM(fso.total_due) as total_revenue
                    FROM fact_sales_order fso
                    JOIN dim_time dt ON fso.time_id = dt.time_id
                    WHERE dt.year >= :min_year";

            if ($year) {
                $sql .= " AND dt.year = :year";
            }
            if ($quarter) {
                $sql .= " AND dt.quarter = :quarter";
            }

            $sql .= " GROUP BY dt.year, dt.quarter, dt.month, dt.month_name
                     ORDER BY dt.year, dt.month";

            $stmt = $pdo->prepare($sql);
            $minYear = $maxYear - 2; // Last 3 years from max year
            $stmt->bindParam(':min_year', $minYear, PDO::PARAM_INT);
            if ($year) $stmt->bindParam(':year', $year);
            if ($quarter) $stmt->bindParam(':quarter', $quarter);
            $stmt->execute();

            echo json_encode($stmt->fetchAll());
            break;

        case 'variance':
            // YoY Variance Analysis
            $year = $_GET['year'] ?? null;
            $country = $_GET['country'] ?? null;

            // If no year specified, use max year from data
            if (!$year) {
                $maxYearSql = "SELECT MAX(year) as max_year FROM dim_time";
                $maxYearStmt = $pdo->query($maxYearSql);
                $year = $maxYearStmt->fetch()['max_year'];
            }

            $sql = "SELECT 
                        dt.month,
                        dt.month_name,
                        dt.quarter,
                        SUM(CASE WHEN dt.year = :year THEN fso.total_due ELSE 0 END) as current_revenue,
                        SUM(CASE WHEN dt.year = :year - 1 THEN fso.total_due ELSE 0 END) as previous_revenue,
                        (SUM(CASE WHEN dt.year = :year THEN fso.total_due ELSE 0 END) - 
                         SUM(CASE WHEN dt.year = :year - 1 THEN fso.total_due ELSE 0 END)) as variance,
                        CASE 
                            WHEN SUM(CASE WHEN dt.year = :year - 1 THEN fso.total_due ELSE 0 END) > 0 
                            THEN ((SUM(CASE WHEN dt.year = :year THEN fso.total_due ELSE 0 END) - 
                                   SUM(CASE WHEN dt.year = :year - 1 THEN fso.total_due ELSE 0 END)) / 
                                   SUM(CASE WHEN dt.year = :year - 1 THEN fso.total_due ELSE 0 END)) * 100
                            ELSE 0 
                        END as variance_pct
                    FROM fact_sales_order fso
                    JOIN dim_time dt ON fso.time_id = dt.time_id";

            if ($country) {
                $sql .= " JOIN dim_location dl ON fso.territory_id = dl.location_id";
            }

            $sql .= " WHERE dt.year IN (:year, :year - 1)";

            if ($country) {
                $sql .= " AND dl.country_region = :country";
            }

            $sql .= " GROUP BY dt.month, dt.month_name, dt.quarter
                     HAVING current_revenue > 0 OR previous_revenue > 0
                     ORDER BY dt.month";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':year', $year, PDO::PARAM_INT);
            if ($country) $stmt->bindParam(':country', $country);
            $stmt->execute();

            echo json_encode($stmt->fetchAll());
            break;

        case 'regional':
            // Top 15 Regions with YoY Growth - with drill-down support
            $year = $_GET['year'] ?? null;
            $quarter = $_GET['quarter'] ?? null;
            $country = $_GET['country'] ?? null; // New parameter for drill-down

            // If no year specified, use max year from data
            if (!$year) {
                $maxYearSql = "SELECT MAX(year) as max_year FROM dim_time";
                $maxYearStmt = $pdo->query($maxYearSql);
                $year = $maxYearStmt->fetch()['max_year'];
            }

            if ($country) {
                // Drill-down to territories within the country
                $sql = "SELECT 
                            dl.territory,
                            dl.country_region,
                            dl.group as region_group,
                            SUM(CASE WHEN dt.year = :year THEN fso.total_due ELSE 0 END) as current_revenue,
                            SUM(CASE WHEN dt.year = :year - 1 THEN fso.total_due ELSE 0 END) as previous_revenue,
                            (SUM(CASE WHEN dt.year = :year THEN fso.total_due ELSE 0 END) - 
                             SUM(CASE WHEN dt.year = :year - 1 THEN fso.total_due ELSE 0 END)) as yoy_change,
                            CASE 
                                WHEN SUM(CASE WHEN dt.year = :year - 1 THEN fso.total_due ELSE 0 END) > 0 
                                THEN ((SUM(CASE WHEN dt.year = :year THEN fso.total_due ELSE 0 END) - 
                                       SUM(CASE WHEN dt.year = :year - 1 THEN fso.total_due ELSE 0 END)) / 
                                       SUM(CASE WHEN dt.year = :year - 1 THEN fso.total_due ELSE 0 END)) * 100
                                ELSE 0 
                            END as yoy_pct
                        FROM fact_sales_order fso
                        JOIN dim_time dt ON fso.time_id = dt.time_id
                        JOIN dim_location dl ON fso.territory_id = dl.location_id
                        WHERE dt.year IN (:year, :year - 1)
                        AND dl.country_region = :country";
            } else {
                // Show by country_region
                $sql = "SELECT 
                            dl.country_region,
                            dl.group as region_group,
                            SUM(CASE WHEN dt.year = :year THEN fso.total_due ELSE 0 END) as current_revenue,
                            SUM(CASE WHEN dt.year = :year - 1 THEN fso.total_due ELSE 0 END) as previous_revenue,
                            (SUM(CASE WHEN dt.year = :year THEN fso.total_due ELSE 0 END) - 
                             SUM(CASE WHEN dt.year = :year - 1 THEN fso.total_due ELSE 0 END)) as yoy_change,
                            CASE 
                                WHEN SUM(CASE WHEN dt.year = :year - 1 THEN fso.total_due ELSE 0 END) > 0 
                                THEN ((SUM(CASE WHEN dt.year = :year THEN fso.total_due ELSE 0 END) - 
                                       SUM(CASE WHEN dt.year = :year - 1 THEN fso.total_due ELSE 0 END)) / 
                                       SUM(CASE WHEN dt.year = :year - 1 THEN fso.total_due ELSE 0 END)) * 100
                                ELSE 0 
                            END as yoy_pct
                        FROM fact_sales_order fso
                        JOIN dim_time dt ON fso.time_id = dt.time_id
                        JOIN dim_location dl ON fso.territory_id = dl.location_id
                        WHERE dt.year IN (:year, :year - 1)";
            }

            if ($quarter) {
                $sql .= " AND dt.quarter = :quarter";
            }

            if ($country) {
                $sql .= " GROUP BY dl.territory, dl.country_region, dl.group
                         ORDER BY current_revenue DESC
                         LIMIT 15";
            } else {
                $sql .= " GROUP BY dl.country_region, dl.group
                         ORDER BY current_revenue DESC
                         LIMIT 15";
            }

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':year', $year, PDO::PARAM_INT);
            if ($quarter) $stmt->bindParam(':quarter', $quarter, PDO::PARAM_INT);
            if ($country) $stmt->bindParam(':country', $country);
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
