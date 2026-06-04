# 📊 Data Warehouse Setup Guide

This guide explains how to set up the `whadventureworks` data warehouse for the Adventure Works BI Dashboard project.

![Data Warehouse Schema](dw-schema.png)

## 📋 Table of Contents

- [Overview](#overview)
- [Prerequisites](#prerequisites)
- [Option A: Quick Setup (Recommended)](#option-a-quick-setup-recommended)
- [Option B: Manual Setup](#option-b-manual-setup)
- [Verification](#verification)
- [Troubleshooting](#troubleshooting)

## 🔍 Overview

The data warehouse `whadventureworks` uses a **Constellation/Galaxy Schema** consisting of:

### Dimension Tables

- **dim_customer**: Customer information and types
- **dim_location**: Territory and geographical data
- **dim_product**: Product hierarchy and pricing
- **dim_time**: Temporal dimension

### Fact Tables

- **fact_sales_order**: Sales order aggregates
- **fact_sales_detail**: Detailed line items

**Total Records**: ~121,000 fact records from 3 years of sales data (2001-2004)

## 🛠️ Prerequisites

Before starting, ensure you have:

- ✅ MySQL or MariaDB installed (>= 10.4)
- ✅ XAMPP running with MySQL service active
- ✅ MySQL root password (if set)
- ✅ Pentaho Data Integration installed (for Option B only)

### Check MySQL Service

```bash
# Via XAMPP Control Panel
# Ensure MySQL service is running (green indicator)

# Or via terminal
mysql --version
```

## 🚀 Option A: Quick Setup (Recommended)

**Best for**: Quick deployment, testing, or if you want pre-populated data.

### Step 1: Import Pre-populated Database

1. **Open phpMyAdmin**:

   ```
   http://localhost/phpmyadmin
   ```

2. **Create Database**:

   - Click "New" in the left sidebar
   - Database name: `whadventureworks`
   - Collation: `utf8mb4_general_ci`
   - Click "Create"

3. **Import SQL File**:
   - Select the `whadventureworks` database
   - Click "Import" tab
   - Click "Choose File"
   - Select `whadventureworks.sql` from this folder
   - Click "Go" at the bottom
   - Wait for import to complete (~2-3 minutes)

### Step 2: Verify Import

Run this query in phpMyAdmin SQL tab:

```sql
USE whadventureworks;

-- Check table counts
SELECT 'dim_customer' as table_name, COUNT(*) as row_count FROM dim_customer
UNION ALL
SELECT 'dim_location', COUNT(*) FROM dim_location
UNION ALL
SELECT 'dim_product', COUNT(*) FROM dim_product
UNION ALL
SELECT 'dim_time', COUNT(*) FROM dim_time
UNION ALL
SELECT 'fact_sales_order', COUNT(*) FROM fact_sales_order
UNION ALL
SELECT 'fact_sales_detail', COUNT(*) FROM fact_sales_detail;
```

**Expected Results**:

- dim_customer: 19,185 rows
- dim_location: 387 rows
- dim_product: 504 rows
- dim_time: 1,124 rows
- fact_sales_order: 31,465 rows
- fact_sales_detail: ~121,317 rows

✅ **Setup Complete!** Proceed to [Mondrian Setup](../mondrian/README.md)

---

## 🔧 Option B: Manual Setup

**Best for**: Learning ETL process, customizing the data warehouse, or understanding the architecture.

This option involves:

1. Creating the source database (AdventureWorks)
2. Creating the data warehouse structure (DDL)
3. Loading dimension tables (SQL ETL)
4. Loading fact tables (Pentaho ETL)

### Step 1: Create Source Database (AdventureWorks)

#### 1.1. Import Source Database

1. Open phpMyAdmin: `http://localhost/phpmyadmin`

2. Click "New" and create database:

   - Database name: `adventureworks`
   - Collation: `utf8mb4_general_ci`
   - Click "Create"

3. Select `adventureworks` database and click "Import"

4. Choose file: `adventureworks.sql`

5. Click "Go" and wait for completion (~5-10 minutes)

### Step 2: Create Data Warehouse Structure (DDL)

#### 2.1. Create Database

In phpMyAdmin, create new database:

```sql
CREATE DATABASE IF NOT EXISTS whadventureworks
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_general_ci;
```

#### 2.2. Create Tables

1. Select `whadventureworks` database

2. Click "SQL" tab

3. Copy the entire contents of `script-ddl.txt`

4. Paste into SQL editor and click "Go"

This creates all dimension and fact tables (empty).

### Step 3: Load Dimension Tables (SQL ETL)

#### 3.1. Run ETL Queries

1. In phpMyAdmin, ensure `whadventureworks` is selected

2. Click "SQL" tab

3. Copy the contents of `script-etl.txt`

4. Paste into SQL editor and click "Go"

This populates dimension tables:

- ✅ dim_location
- ✅ dim_customer
- ✅ dim_time
- ✅ dim_product

#### 3.2. Verify Dimension Data

```sql
USE whadventureworks;

SELECT 'dim_customer' as table_name, COUNT(*) as row_count FROM dim_customer
UNION ALL
SELECT 'dim_location', COUNT(*) FROM dim_location
UNION ALL
SELECT 'dim_product', COUNT(*) FROM dim_product
UNION ALL
SELECT 'dim_time', COUNT(*) FROM dim_time;
```

### Step 4: Load Fact Tables (Pentaho ETL)

#### 4.1. Install Pentaho Data Integration

If not installed:

1. Download Pentaho Data Integration (PDI) from [Hitachi Vantara](https://www.hitachivantara.com/en-us/products/pentaho-platform/data-integration-analytics.html)
2. Extract to a folder (e.g., `C:\pentaho\`)
3. No installation needed - it's portable

#### 4.2. Configure Database Connection

Before running transformations, ensure MySQL JDBC driver is available:

1. Download MySQL Connector/J (JDBC driver):

   ```
   https://dev.mysql.com/downloads/connector/j/
   ```

2. Copy `mysql-connector-java-x.x.xx.jar` to:

   ```
   pentaho/data-integration/lib/
   ```

3. Restart Spoon if already open

#### 4.3. Run Fact Table Transformations

**For fact_sales_order:**

1. Open Pentaho Spoon:

   ```bash
   # Windows
   C:\pentaho\data-integration\Spoon.bat

   # Linux/Mac
   /opt/pentaho/data-integration/spoon.sh
   ```

2. File → Open → Select `insert-into-fact_sales_order.ktr`

3. **IMPORTANT**: Update database connection:

   - Double-click the "Table Input" step
   - Click "New" or "Edit" for database connection
   - Configure:
     ```
     Connection Name: whadventureworks
     Host Name: localhost
     Database Name: whadventureworks
     Port Number: 3306
     User Name: root
     Password: (your MySQL password)
     ```
   - Click "Test" to verify connection
   - Click "OK"

4. Click "Run" button (▶️) or press F9

5. Click "Launch"

6. Monitor execution in the Execution Results panel

7. Wait for completion (~1-2 minutes)

**For fact_sales_detail:**

1. File → Open → Select `insert-into-fact_sales_detail.ktr`

2. Verify/update database connection (same as above)

3. Click "Run" button (▶️)

4. Click "Launch"

5. Wait for completion (~3-5 minutes due to larger dataset)

#### 4.4. Verify Fact Data

In phpMyAdmin:

```sql
USE whadventureworks;

SELECT 'fact_sales_order' as table_name, COUNT(*) as row_count FROM fact_sales_order
UNION ALL
SELECT 'fact_sales_detail', COUNT(*) FROM fact_sales_detail;
```

**Expected Results**:

- fact_sales_order: ~31,456 rows
- fact_sales_detail: ~121,317 rows

✅ **Setup Complete!** Proceed to [Mondrian Setup](../mondrian/README.md)

---

## ✅ Verification

### Complete Database Check

Run this comprehensive query:

```sql
USE whadventureworks;

-- Table structure and row counts
SELECT
    TABLE_NAME,
    TABLE_ROWS,
    ROUND(((DATA_LENGTH + INDEX_LENGTH) / 1024 / 1024), 2) AS 'Size (MB)'
FROM
    information_schema.TABLES
WHERE
    TABLE_SCHEMA = 'whadventureworks'
ORDER BY
    TABLE_NAME;
```

### Sample Data Query

Test that joins work correctly:

```sql
USE whadventureworks;

SELECT
    dt.year,
    dt.month_name,
    dc.customer_type,
    dl.territory,
    SUM(fso.total_due) as total_revenue,
    COUNT(DISTINCT fso.sales_order_id_source) as order_count
FROM fact_sales_order fso
JOIN dim_time dt ON fso.time_id = dt.time_id
JOIN dim_customer dc ON fso.customer_id = dc.customer_id
JOIN dim_location dl ON fso.territory_id = dl.location_id
WHERE dt.year = 2014
GROUP BY dt.year, dt.month_name, dc.customer_type, dl.territory
ORDER BY total_revenue DESC
LIMIT 10;
```

If this query returns results, your data warehouse is working correctly! ✅

---

## 🔧 Troubleshooting

### Issue: Import Failed - File Too Large

**Solution**:

1. Edit `php.ini` in XAMPP:

   ```ini
   upload_max_filesize = 256M
   post_max_size = 256M
   max_execution_time = 600
   ```

2. Restart Apache

3. Or import via command line:
   ```bash
   mysql -u root -p whadventureworks < whadventureworks.sql
   ```

### Issue: Pentaho Can't Connect to MySQL

**Solutions**:

1. Verify MySQL is running
2. Check MySQL port (default: 3306)
3. Ensure JDBC driver is in `pentaho/lib/`
4. Test connection in Pentaho before running transformation
5. Check firewall settings

### Issue: ETL Script Errors

**Common causes**:

- Source database `adventureworks` not imported
- Table names are case-sensitive on Linux
- Character encoding issues

**Solution**:

```sql
-- Re-check source database exists
SHOW DATABASES LIKE 'adventureworks';

-- Re-check all source tables exist
USE adventureworks;
SHOW TABLES;
```

### Issue: Dimension Tables Empty After ETL

**Solution**:

1. Verify `adventureworks` database has data
2. Re-run ETL queries one by one
3. Check for SQL errors in phpMyAdmin

### Issue: Pentaho Transformation Runs But No Data

**Common causes**:

- Database connection points to wrong database
- Dimension tables not populated first
- Foreign key mismatches

**Solution**:

1. Check transformation logs in Pentaho
2. Verify dimension tables have data
3. Test database connection in Pentaho

---

## 📚 Additional Resources

### Files in This Folder

- `adventureworks.sql` - Source database (AdventureWorks 2008)
- `whadventureworks.sql` - Pre-populated data warehouse (Option A)
- `script-ddl.txt` - DDL scripts to create tables (Option B)
- `script-etl.txt` - SQL queries to populate dimensions (Option B)
- `insert-into-fact_sales_order.ktr` - Pentaho transformation for fact_sales_order
- `insert-into-fact_sales_detail.ktr` - Pentaho transformation for fact_sales_detail

### Schema Diagram

See `../dw-schema.png` for visual representation of the data warehouse structure.

### Next Steps

After completing database setup:

1. ✅ **Database Setup Complete**
2. ➡️ **[Setup Mondrian OLAP](../mondrian/README.md)**
3. ➡️ **[Setup Web Dashboard](../../README.md#step-3-web-dashboard-setup)**

---

Need help? Check the [main README](../../README.md) or create an issue on GitHub.
