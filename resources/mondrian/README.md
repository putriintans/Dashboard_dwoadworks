# 🔲 Mondrian OLAP Server Setup Guide

This guide explains how to set up and configure Mondrian OLAP Server for the Adventure Works BI Dashboard project.

## 📋 Table of Contents

- [Overview](#overview)
- [Prerequisites](#prerequisites)
- [Installation Methods](#installation-methods)
  - [Method 1: Fresh Installation (Recommended)](#method-1-fresh-installation-recommended)
  - [Method 2: Add to Existing Mondrian](#method-2-add-to-existing-mondrian)
- [Configuration](#configuration)
- [Starting Mondrian](#starting-mondrian)
- [Verification](#verification)
- [Troubleshooting](#troubleshooting)

## 🔍 Overview

Mondrian OLAP Server provides multidimensional analysis capabilities for the data warehouse. This setup includes:

- Pre-configured Mondrian WAR application
- Custom Adventure Works schema definitions
- 5 interactive query interfaces (BQ1-BQ5)
- Main dashboard interface (`fpdwo.jsp`)

## 🛠️ Prerequisites

Before starting, ensure you have:

### Required Software

- ✅ **Apache Tomcat** 9.0 or higher (included in XAMPP)
- ✅ **Java JDK** 8 or higher
- ✅ **MySQL/MariaDB** running with `whadventureworks` database
- ✅ XAMPP installed and configured

### Verify Java Installation

```bash
# Check Java version
java -version

# Should show version 1.8 or higher
# Example output: java version "1.8.0_xxx" or "11.0.x"
```

If Java is not installed:

- **Windows**: Download from [Oracle JDK](https://www.oracle.com/java/technologies/downloads/) or [OpenJDK](https://adoptopenjdk.net/)
- **Linux**: `sudo apt install openjdk-11-jdk`
- **Mac**: `brew install openjdk@11`

### Verify Tomcat

```bash
# Check Tomcat is available in XAMPP
# Windows: C:\xampp\tomcat\
# Linux: /opt/lampp/tomcat/
```

---

## 📥 Installation Methods

Choose the method that best fits your situation:

### Method 1: Fresh Installation (Recommended)

**Best for**: First-time setup or clean installation

This method extracts the complete Mondrian application to Tomcat's webapps folder.

#### Step 1: Extract Mondrian Archive

1. **Locate the archive**:

   ```
   resources/mondrian/mondrian.zip
   ```

2. **Extract to Tomcat webapps**:

   **Windows**:

   ```
   Extract to: C:\xampp\tomcat\webapps\
   ```

   **Linux/Mac**:

   ```bash
   # Extract
   unzip mondrian.zip

   # Copy to webapps
   sudo cp -r mondrian /opt/lampp/tomcat/webapps/
   ```

3. **Verify folder structure**:
   ```
   xampp/tomcat/webapps/mondrian/
   ├── META-INF/
   ├── WEB-INF/
   │   ├── classes/
   │   ├── lib/
   │   └── queries/
   │       ├── dwadventureworks.xml
   │       ├── whadvworks01.jsp
   │       ├── whadvworks02.jsp
   │       ├── whadvworks03.jsp
   │       ├── whadvworks04.jsp
   │       └── whadvworks05.jsp
   └── fpdwo.jsp
   ```

#### Step 2: Configure Database Connection

1. **Edit database configuration**:

   ```
   xampp/tomcat/webapps/mondrian/WEB-INF/queries/dwadventureworks.xml
   ```

2. **Update connection details** (if needed):

   ```xml
   <DataSource>
       <DataSourceName>Provider=SQLOLEDB;Data Source=localhost;...</DataSourceName>
       <DataSourceInfo>Provider=Mondrian</DataSourceInfo>
       <Catalog>
           <Definition>
               <Cube name="Sales">
                   <Table name="fact_sales_order"/>
                   <!-- ... -->
               </Cube>
           </Definition>
       </Catalog>
   </DataSource>
   ```

   **Update these values if your setup differs**:

   - Database host: `localhost` (default)
   - Database name: `whadventureworks` (must match)
   - Username: `root` (default)
   - Password: (empty by default, set if you configured MySQL password)
   - Port: `3306` (default MySQL port)

✅ **Installation Complete!** Proceed to [Starting Mondrian](#starting-mondrian)

---

### Method 2: Add to Existing Mondrian

**Best for**: Users who already have Mondrian installed and want to add Adventure Works analysis

This method only copies the Adventure Works specific files to your existing Mondrian installation.

#### Step 1: Extract Project Files

1. **Extract mondrian.zip**:
   ```bash
   unzip mondrian.zip -d temp_mondrian/
   ```

#### Step 2: Copy Main Dashboard File

Copy the main dashboard interface:

```bash
# Windows
copy temp_mondrian\mondrian\fpdwo.jsp C:\xampp\tomcat\webapps\mondrian\

# Linux/Mac
sudo cp temp_mondrian/mondrian/fpdwo.jsp /opt/lampp/tomcat/webapps/mondrian/
```

#### Step 3: Copy Query Files

Copy all Adventure Works specific query files:

```bash
# Windows
copy temp_mondrian\mondrian\WEB-INF\queries\dwadventureworks.xml C:\xampp\tomcat\webapps\mondrian\WEB-INF\queries\
copy temp_mondrian\mondrian\WEB-INF\queries\whadvworks*.jsp C:\xampp\tomcat\webapps\mondrian\WEB-INF\queries\

# Linux/Mac
sudo cp temp_mondrian/mondrian/WEB-INF/queries/dwadventureworks.xml /opt/lampp/tomcat/webapps/mondrian/WEB-INF/queries/
sudo cp temp_mondrian/mondrian/WEB-INF/queries/whadvworks*.jsp /opt/lampp/tomcat/webapps/mondrian/WEB-INF/queries/
```

#### Step 4: Verify Files Copied

Ensure these files exist in your Mondrian installation:

```
mondrian/
├── fpdwo.jsp                                    ✅
└── WEB-INF/queries/
    ├── dwadventureworks.xml                     ✅
    ├── whadvworks01.jsp                         ✅
    ├── whadvworks02.jsp                         ✅
    ├── whadvworks03.jsp                         ✅
    ├── whadvworks04.jsp                         ✅
    └── whadvworks05.jsp                         ✅
```

#### Step 5: Update Database Connection

Follow the same database configuration steps as Method 1, Step 2.

✅ **Files Added!** Proceed to [Starting Mondrian](#starting-mondrian)

---

## 🚀 Starting Mondrian

### Start Tomcat Service

#### Via XAMPP Control Panel (Windows/Mac)

1. Open XAMPP Control Panel
2. Locate "Tomcat" in the modules list
3. Click "Start" button
4. Wait for status to show "Running" (green)

#### Via Command Line

**Windows**:

```cmd
cd C:\xampp\tomcat\bin
startup.bat
```

**Linux/Mac**:

```bash
sudo /opt/lampp/lampp starttomcat
```

### Check Tomcat Status

Open browser and visit:

```
http://localhost:8080
```

You should see the Apache Tomcat welcome page.

---

## ✅ Verification

### Test Main Dashboard

1. **Open the main dashboard**:

   ```
   http://localhost:8080/mondrian/fpdwo.jsp
   ```

2. **Expected result**:
   - Page loads without errors
   - You see "Adventure Works OLAP Dashboard"
   - Links to 5 business question queries (BQ1-BQ5)

### Test Individual Queries

Click on each business question link or visit directly:

1. **Business Question 1** (Sales Trends):

   ```
   http://localhost:8080/mondrian/WEB-INF/queries/whadvworks01.jsp
   ```

2. **Business Question 2** (Regional Performance):

   ```
   http://localhost:8080/mondrian/WEB-INF/queries/whadvworks02.jsp
   ```

3. **Business Question 3** (Product Performance):

   ```
   http://localhost:8080/mondrian/WEB-INF/queries/whadvworks03.jsp
   ```

4. **Business Question 4** (Product Trends):

   ```
   http://localhost:8080/mondrian/WEB-INF/queries/whadvworks04.jsp
   ```

5. **Business Question 5** (Customer Analysis):
   ```
   http://localhost:8080/mondrian/WEB-INF/queries/whadvworks05.jsp
   ```

### Expected Features

Each query page should display:

- ✅ Interactive pivot table
- ✅ Drill-down capabilities
- ✅ Dimension filters
- ✅ Measure aggregations
- ✅ Export options

✅ **If all tests pass, Mondrian is properly configured!**

---

## 🔧 Troubleshooting

### Issue: Tomcat Won't Start

**Possible causes**:

- Port 8080 already in use
- Java not installed or not in PATH
- Conflicting Tomcat installations

**Solutions**:

1. **Check if port 8080 is in use**:

   ```bash
   # Windows
   netstat -ano | findstr :8080

   # Linux/Mac
   lsof -i :8080
   ```

2. **Change Tomcat port** (if 8080 is occupied):

   - Edit: `xampp/tomcat/conf/server.xml`
   - Find: `<Connector port="8080"`
   - Change to: `<Connector port="8081"`
   - Restart Tomcat
   - Access at: `http://localhost:8081/mondrian/fpdwo.jsp`

3. **Verify Java installation**:
   ```bash
   java -version
   echo %JAVA_HOME%      # Windows
   echo $JAVA_HOME       # Linux/Mac
   ```

### Issue: 404 Error - Mondrian Not Found

**Possible causes**:

- Mondrian folder not properly extracted
- Wrong location
- Tomcat needs restart

**Solutions**:

1. **Verify mondrian folder exists**:

   ```
   xampp/tomcat/webapps/mondrian/
   ```

2. **Check folder permissions** (Linux/Mac):

   ```bash
   sudo chmod -R 755 /opt/lampp/tomcat/webapps/mondrian/
   sudo chown -R daemon:daemon /opt/lampp/tomcat/webapps/mondrian/
   ```

3. **Restart Tomcat**:

   - Stop Tomcat
   - Wait 10 seconds
   - Start Tomcat

4. **Check Tomcat logs**:
   ```
   xampp/tomcat/logs/catalina.out       # Linux/Mac
   xampp/tomcat/logs/catalina.YYYY-MM-DD.log  # Windows
   ```

### Issue: Database Connection Error

**Symptoms**:

- "Could not connect to database"
- "Access denied for user"
- Empty pivot tables

**Solutions**:

1. **Verify database exists**:

   ```sql
   SHOW DATABASES LIKE 'whadventureworks';
   ```

2. **Check MySQL is running**:

   - Open XAMPP Control Panel
   - Ensure MySQL shows "Running"

3. **Verify database credentials in dwadventureworks.xml**:

   - Username: `root` (or your MySQL username)
   - Password: (empty or your MySQL password)
   - Database: `whadventureworks`
   - Host: `localhost`
   - Port: `3306`

4. **Test connection manually**:

   ```bash
   mysql -u root -p whadventureworks
   ```

5. **Check MySQL JDBC driver**:
   - File should exist: `mondrian/WEB-INF/lib/mysql-connector-java-*.jar`
   - If missing, download from: https://dev.mysql.com/downloads/connector/j/
   - Copy to `mondrian/WEB-INF/lib/`
   - Restart Tomcat

### Issue: Blank Pivot Tables

**Possible causes**:

- Empty data warehouse tables
- Schema configuration mismatch
- Query errors

**Solutions**:

1. **Verify data exists**:

   ```sql
   USE whadventureworks;
   SELECT COUNT(*) FROM fact_sales_order;
   SELECT COUNT(*) FROM fact_sales_detail;
   ```

   Both should return counts > 0

2. **Check schema file**:

   - Ensure table names in `dwadventureworks.xml` match actual database table names
   - Table names are case-sensitive on Linux

3. **Review Mondrian logs**:
   ```
   xampp/tomcat/logs/mondrian.log
   ```

### Issue: Permission Denied (Linux/Mac)

**Solution**:

```bash
# Give ownership to Tomcat user
sudo chown -R daemon:daemon /opt/lampp/tomcat/webapps/mondrian/

# Set proper permissions
sudo chmod -R 755 /opt/lampp/tomcat/webapps/mondrian/

# Restart Tomcat
sudo /opt/lampp/lampp restarttomcat
```

---

## 📚 Additional Resources

### Files in This Folder

- **mondrian.zip**: Complete Mondrian application with Adventure Works configuration
  - Pre-configured for `whadventureworks` database
  - Includes all necessary libraries and dependencies
  - Ready-to-deploy WAR structure

### Included Query Files

1. **fpdwo.jsp**: Main dashboard landing page
2. **whadvworks01.jsp**: Sales trend analysis (BQ1)
3. **whadvworks02.jsp**: Regional performance (BQ2)
4. **whadvworks03.jsp**: Product performance (BQ3)
5. **whadvworks04.jsp**: Product trend analysis (BQ4)
6. **whadvworks05.jsp**: Customer segmentation (BQ5)
7. **dwadventureworks.xml**: Mondrian schema definition

### OLAP Features

The Mondrian installation provides:

- **Multidimensional Analysis**: Slice and dice across dimensions
- **Drill-down/Roll-up**: Navigate hierarchies
- **Pivot Operations**: Rotate dimensions
- **Calculated Members**: Custom metrics
- **MDX Queries**: Advanced analysis language
- **Export Options**: Excel, CSV, PDF

### Next Steps

After completing Mondrian setup:

1. ✅ **Database Setup Complete** ([Database Guide](../database/README.md))
2. ✅ **Mondrian Setup Complete**
3. ➡️ **[Setup Web Dashboard](../../README.md#step-3-web-dashboard-setup)**

---

## 🔗 Useful Links

- [Mondrian Documentation](https://mondrian.pentaho.com/documentation/)
- [MDX Query Language](https://docs.microsoft.com/en-us/analysis-services/mdx/mdx-query-fundamentals-analysis-services)
- [Apache Tomcat Documentation](https://tomcat.apache.org/tomcat-9.0-doc/)

---

Need help? Check the [main README](../../README.md) or create an issue on GitHub.
