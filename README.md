# 🎯 Adventure Works Data Warehouse Dashboard

An interactive Business Intelligence dashboard for Adventure Works 2008 data analysis using Data Warehouse and OLAP concepts.

![Data Warehouse Schema](resources/database/dw-schema.png)

## 📋 Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Architecture](#architecture)
- [System Requirements](#system-requirements)
- [Installation](#installation)
- [Usage](#usage)
- [Dashboard Features](#dashboard-features)
- [Project Structure](#project-structure)
- [Business Questions](#business-questions)
- [Credits](#credits)
- [License](#license)

## 🔍 Overview

This project implements a complete Business Intelligence solution using:

- **Data Warehouse**: MySQL with Constellation/Galaxy Schema (4 Dimension Tables & 2 Fact Tables)
- **ETL Process**: Pentaho Data Integration for fact table population
- **OLAP**: Mondrian OLAP Server for multidimensional analysis
- **Dashboard**: Interactive web-based visualization using Chart.js and Plotly.js

## ✨ Features

### 🔐 Authentication System

- Secure login with session management
- User validation and authorization

### 📊 Sales Analysis Dashboard

- **Chart 1**: 3-year sales trend line chart with moving average
- **Chart 2**: Year-over-Year variance waterfall chart
- **Chart 3**: Regional performance bar chart (top gainers/losers)
- **Interactive Features**: Drill-down (Year → Quarter → Month), Cross-filtering

### 📦 Product Analysis Dashboard

- **Chart 1**: Category → Subcategory drill-down bar chart
- **Chart 2**: YoY variance waterfall per subcategory
- **Chart 3**: Top 10 products ranking
- **Interactive Features**: Hierarchical drill-down, Cross-filtering

### 👥 Customer Analysis Dashboard

- **Chart 1**: Individual vs Store comparison by month
- **Chart 2**: Top 10 territories per customer type
- **Chart 3**: Dual-axis Revenue vs Transaction comparison
- **Interactive Features**: Cross-filtering across charts

### 🔲 OLAP Analysis

- Mondrian OLAP integration
- Interactive pivot tables
- Multi-dimensional drill-down capabilities

## 🏗️ Architecture

```
┌─────────────────┐
│ Source Database │
│  AdventureWorks │
└────────┬────────┘
         │
         │ ETL Process
         ↓
┌─────────────────────────────────────────┐
│      Data Warehouse (MySQL)             │
│                                         │
│   ┌──────────────┐  ┌──────────────┐    │
│   │  Dimensions  │  │  Fact Tables │    │
│   │              │  │              │    │
│   │ • Customer   │  │ • Sales Order│    │
│   │ • Location   │  │ • Sales      │    │
│   │ • Product    │  │   Detail     │    │
│   │ • Time       │  │              │    │
│   └──────────────┘  └──────────────┘    │
└────────┬────────────────────────────────┘
         │
         ├─────────────┬─────────────┐
         ↓             ↓             ↓
┌────────────┐  ┌──────────┐  ┌──────────────┐
│  Mondrian  │  │   Web    │  │     APIs     │
│    OLAP    │  │ Dashboard│  │ (PHP/MySQL)  │
└────────────┘  └──────────┘  └──────────────┘
```

## 🛠️ System Requirements

### Required Software

- **PHP**: >= 8.0
- **MySQL/MariaDB**: >= 10.4
- **Apache Tomcat**: >= 9.0 (for Mondrian)
- **Web Server**: Apache (included in XAMPP)
- **Pentaho Data Integration**: >= 9.0 (for ETL process)
- **Modern Web Browser**: Chrome, Firefox, Edge (latest versions)

### Recommended Setup

- **XAMPP**: 8.0 or higher (includes PHP, MySQL, Apache)
- **JDK**: 8 or higher (for Tomcat/Mondrian)
- **RAM**: Minimum 4GB
- **Storage**: Minimum 2GB free space

## 📥 Installation

This project requires three main setup steps:

### Step 1: Data Warehouse Setup

Set up the MySQL data warehouse with dimension and fact tables.

📖 **[Complete Database Setup Guide →](resources/database/README.md)**

**Quick Overview:**

- **Option A**: Import pre-populated database (`whadventureworks.sql`)
- **Option B**: Manual setup (DDL creation + ETL with Pentaho)

### Step 2: Mondrian OLAP Setup

Install and configure Mondrian OLAP server in Tomcat.

📖 **[Complete Mondrian Setup Guide →](resources/mondrian/README.md)**

**Quick Overview:**

- Extract Mondrian folder to `XAMPP/tomcat/webapps/`
- Start Tomcat service
- Verify at `http://localhost:8080/mondrian/fpdwo.jsp`

### Step 3: Web Dashboard Setup

#### 3.1. Clone or Download Repository

```bash
# Clone the repository
git clone https://github.com/FathimatusZN/dwoadworks.git

# Or download and extract ZIP file
```

#### 3.2. Move to XAMPP htdocs

```bash
# Copy project folder to htdocs
cp -r dwoadworks /path/to/xampp/htdocs/

# Or on Windows
# Copy dwoadworks folder to C:\xampp\htdocs\
# (adjust with your own xampp folder path)
```

#### 3.3. Configure Database Connection

Edit `includes/config.php`:

```php
<?php
$host = 'localhost';
$dbname = 'whadventureworks';
$username = 'root';
$password = ''; // Set your MySQL password
$port = 3306;   // Default MySQL port
```

#### 3.4. Set Permissions (Linux/Mac only)

```bash
chmod -R 755 /path/to/xampp/htdocs/dwoadworks/
```

#### 3.5. Start Services

```bash
# Start Apache and MySQL
# Via XAMPP Control Panel or terminal:
sudo /opt/lampp/lampp start  # Linux
# Or use XAMPP Control Panel on Windows
```

#### 3.6. Access the Dashboard

Open your browser and navigate to:

```
http://localhost/dwoadworks/login.php
```

**Default Login Credentials:**

- **Username**: `admin`
- **Password**: `admin123`

## 🚀 Usage

### Navigation Flow

1. **Login** → Enter credentials at `login.php`
2. **Landing Page** → Choose dashboard from main menu:
   - Sales Analysis
   - Product Analysis
   - Customer Analysis
   - OLAP Mondrian
   - About
3. **Sidebar Menu** → Quick navigation to all pages
4. **Logout** → End session securely

### Dashboard Interactions

- **Drill-down**: Click on chart elements to navigate through hierarchies
- **Cross-filtering**: Select data points to filter other charts
- **Time Navigation**: Use time controls to analyze different periods
- **Export**: Download charts and data for reporting

## 📊 Dashboard Features

### Sales Analysis

- Multi-year trend analysis with moving averages
- Year-over-Year comparison and variance tracking
- Regional performance benchmarking
- Drill-down from Year → Quarter → Month

### Product Analysis

- Category and subcategory performance analysis
- Product ranking and top performers identification
- YoY variance tracking for inventory planning
- Hierarchical drill-down capabilities

### Customer Analysis

- Customer type segmentation (Individual vs Store)
- Territory-based revenue analysis
- Transaction pattern analysis
- Revenue and transaction correlation

### OLAP Mondrian

- Interactive multidimensional analysis
- Ad-hoc pivot tables
- Custom dimension slicing and dicing
- Export to Excel functionality

## 📁 Project Structure

```
dwoadworks/
├── resources/                    # Setup resources (not in htdocs)
│   ├── database/                # Database setup files
│   │   ├── README.md           # Database installation guide
│   │   ├── adventureworks.sql  # Source database
│   │   ├── whadventureworks.sql # Pre-populated DW
│   │   ├── script-ddl.txt      # DDL scripts
│   │   ├── script-etl.txt      # ETL SQL queries
│   │   ├── insert-into-fact_sales_order.ktr
│   │   └── insert-into-fact_sales_detail.ktr
│   │
│   ├── mondrian/                # Mondrian setup files
│   │   ├── README.md           # Mondrian installation guide
│   │   └── mondrian-full.zip   # Complete Mondrian application
│   │
│   └── dw-schema.png           # Data warehouse schema diagram
│
├── api/                         # Data API endpoints
│   ├── customer_data.php
│   ├── product_data.php
│   └── sales_data.php
│
├── assets/                      # Static assets
│   ├── css/
│   │   └── style.css
│   ├── img/
│   │   └── adworks.png
│   └── js/
│       ├── customer.js
│       ├── product.js
│       └── sales.js
│
├── includes/                    # PHP includes
│   ├── auth.php                # Authentication check
│   ├── config.php              # Database configuration
│   ├── footer.php              # Footer template
│   └── header.php              # Header with sidebar
│
├── index.php                    # Landing page
├── login.php                    # Login page
├── logout.php                   # Logout handler
├── about.php                    # About page
├── sales.php                    # Sales dashboard
├── product.php                  # Product dashboard
├── customer.php                 # Customer dashboard
├── olap.php                     # OLAP integration
└── README.md                    # This file
```

## 💼 Business Questions

This dashboard addresses the following key business questions:

1. **Sales Trends**: What are the sales trends (Total Due) over the last 3 years, and in which quarters and months did significant increases or decreases occur?

2. **Regional Performance**: Which RegionCountries are in the Top 15 with the largest revenue contributions (Total Due) over the last 3 years, and which regions show declining performance compared to the previous period (year-over-year)?

3. **Product Performance**: Which product categories and subcategories contribute the most revenue, and which products are the top performers in the last year?

4. **Product Decline Analysis**: Which products or subcategories show declining sales trends in the last year, potentially requiring promotional strategies or restocking?

5. **Customer Segmentation**: Which customer type (Individual vs Store) generates the most revenue in the last year, and which regions are the top revenue contributors for each customer type?

## 📝 Credits

**Course**: Data Warehouse & OLAP  
**Academic Year**: 2025-2026  
**Database**: Adventure Works 2008  
**Schema**: Constellation/Galaxy Schema with 4 Dimension Tables & 2 Fact Tables

**Development Team**:

- Fathimatus Z. N.
- Ganes Dwi F.
- Navy Nurlyn A.
- Putri Intan O. B. S.
- Yuliani Purwitasari

**Technologies Used**:

- MySQL/MariaDB
- PHP 8.0
- Pentaho Data Integration
- Mondrian OLAP Server
- Chart.js v4.4.0
- Plotly.js v2.27.0
- Font Awesome v6.4.0

## 📄 License

This project is created for academic purposes as a final project for the Data Warehouse & OLAP course.

---

**Happy Analyzing! 📊🎯**

For issues or questions, please refer to the respective setup guides:

- [Database Setup Guide](resources/database/README.md)
- [Mondrian Setup Guide](resources/mondrian/README.md)
