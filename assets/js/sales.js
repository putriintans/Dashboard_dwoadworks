// Sales Dashboard JavaScript
let trendChart, varianceChart, regionalChart;
let currentFilters = {
  year: null,
  quarter: null,
  country: null,
};
let maxYear = null;

// Initialize Dashboard
document.addEventListener("DOMContentLoaded", async function () {
  // Get available years first
  await getAvailableYears();

  loadSalesTrend();
  loadVarianceAnalysis();
  loadRegionalPerformance();

  // Reset filters button
  document
    .getElementById("resetFilters")
    .addEventListener("click", resetFilters);
});

// Get available years from data
async function getAvailableYears() {
  try {
    const response = await fetch("api/sales_data.php?action=years");
    const years = await response.json();
    if (years && years.length > 0) {
      maxYear = years[0]; // First element is max year (DESC order)
    }
  } catch (error) {
    console.error("Error getting years:", error);
  }
}

// Load Sales Trend Chart
async function loadSalesTrend() {
  try {
    let url = "api/sales_data.php?action=trend";
    if (currentFilters.year) url += `&year=${currentFilters.year}`;
    if (currentFilters.quarter) url += `&quarter=${currentFilters.quarter}`;

    const response = await fetch(url);
    const data = await response.json();

    // Prepare data with improved labels
    const labels = [];
    const revenues = [];

    data.forEach((row) => {
      let label;
      if (currentFilters.quarter) {
        // Monthly view within quarter
        label = `${row.month_name} ${row.year}`;
      } else if (currentFilters.year) {
        // Quarterly view within year
        label = `Q${row.quarter} ${row.year}`;
      } else {
        // Yearly view - aggregate by year
        const existingIdx = labels.indexOf(row.year.toString());
        if (existingIdx >= 0) {
          revenues[existingIdx] += parseFloat(row.total_revenue);
          return;
        }
        label = `${row.month_name} ${row.year}`;
      }
      labels.push(label);
      revenues.push(parseFloat(row.total_revenue));
    });

    // Calculate moving average
    const movingAvg = calculateMovingAverage(revenues, 3);

    const ctx = document.getElementById("trendChart").getContext("2d");

    if (trendChart) trendChart.destroy();

    trendChart = new Chart(ctx, {
      type: "line",
      data: {
        labels: labels,
        datasets: [
          {
            label: "Total Revenue",
            data: revenues,
            borderColor: "#667eea",
            backgroundColor: "rgba(102, 126, 234, 0.1)",
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointRadius: 6,
            pointHoverRadius: 8,
          },
          {
            label: "3-Period Moving Average",
            data: movingAvg,
            borderColor: "#764ba2",
            borderWidth: 2,
            borderDash: [5, 5],
            fill: false,
            pointRadius: 0,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: true,
            position: "top",
          },
          tooltip: {
            callbacks: {
              label: function (context) {
                return (
                  context.dataset.label +
                  ": $" +
                  context.parsed.y.toLocaleString("en-US", {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                  })
                );
              },
            },
          },
        },
        scales: {
          x: {
            ticks: {
              maxRotation: 45,
              minRotation: 45,
            },
          },
          y: {
            beginAtZero: true,
            ticks: {
              callback: function (value) {
                return "$" + value.toLocaleString();
              },
            },
          },
        },
        onClick: (event, elements) => {
          if (elements.length > 0) {
            const index = elements[0].index;
            const label = labels[index];
            handleTrendClick(data[index]);
          }
        },
      },
    });
  } catch (error) {
    console.error("Error loading sales trend:", error);
  }
}

// Handle trend chart click for drill-down
function handleTrendClick(dataPoint) {
  if (!currentFilters.year) {
    // Drill into year
    currentFilters.year = dataPoint.year;
    updateFilters();
    reloadAllCharts();
  } else if (!currentFilters.quarter) {
    // Drill into quarter
    currentFilters.quarter = dataPoint.quarter;
    updateFilters();
    reloadAllCharts();
  }
}

// Load Variance Analysis (Waterfall Chart)
async function loadVarianceAnalysis() {
  try {
    const year = currentFilters.year || maxYear;
    let url = `api/sales_data.php?action=variance&year=${year}`;
    if (currentFilters.country) {
      url += `&country=${encodeURIComponent(currentFilters.country)}`;
    }

    const response = await fetch(url);
    const data = await response.json();

    if (currentFilters.quarter) {
      // Filter by quarter
      const filtered = data.filter(
        (row) => row.quarter == currentFilters.quarter
      );
      renderVarianceChart(filtered, year);
    } else {
      renderVarianceChart(data, year);
    }
  } catch (error) {
    console.error("Error loading variance:", error);
  }
}

function renderVarianceChart(data, year) {
  const labels = data.map((row) => row.month_name);
  const variances = data.map((row) => parseFloat(row.variance));
  const colors = variances.map((v) => (v >= 0 ? "#43e97b" : "#f5576c"));

  const trace = {
    x: labels,
    y: variances,
    type: "bar",
    marker: { color: colors },
    text: variances.map(
      (v) =>
        "$" +
        v.toLocaleString("en-US", {
          minimumFractionDigits: 0,
          maximumFractionDigits: 0,
        })
    ),
    textposition: "outside",
    hovertemplate: `<b>%{x} ${year}</b><br>Variance: $%{y:,.2f}<extra></extra>`,
  };

  const layout = {
    title: `YoY Variance: ${year} vs ${year - 1}`,
    showlegend: false,
    hovermode: "closest",
    height: 400,
    margin: { t: 60, b: 60, l: 80, r: 40 },
    xaxis: { title: "Month" },
    yaxis: {
      title: "YoY Variance ($)",
      tickformat: "$,.0f",
    },
  };

  const config = { responsive: true, displayModeBar: false };

  Plotly.newPlot("varianceChart", [trace], layout, config);

  // Click handler for drill-down
  document
    .getElementById("varianceChart")
    .on("plotly_click", function (eventData) {
      const point = eventData.points[0];
      const monthData = data[point.pointIndex];

      if (!currentFilters.quarter && !currentFilters.year) {
        currentFilters.year = maxYear;
      }
      if (!currentFilters.quarter) {
        currentFilters.quarter = monthData.quarter;
        updateFilters();
        reloadAllCharts();
      }
    });
}

// Load Regional Performance
async function loadRegionalPerformance() {
  try {
    const year = currentFilters.year || maxYear;
    let url = `api/sales_data.php?action=regional&year=${year}`;
    if (currentFilters.quarter) url += `&quarter=${currentFilters.quarter}`;
    if (currentFilters.country)
      url += `&country=${encodeURIComponent(currentFilters.country)}`;

    const response = await fetch(url);
    const data = await response.json();

    // Separate into gainers and losers
    const gainers = data
      .filter((row) => row.yoy_change >= 0)
      .sort((a, b) => b.yoy_change - a.yoy_change)
      .slice(0, 10);
    const losers = data
      .filter((row) => row.yoy_change < 0)
      .sort((a, b) => a.yoy_change - b.yoy_change)
      .slice(0, 10);

    renderRegionalChart(gainers, losers, year);
  } catch (error) {
    console.error("Error loading regional data:", error);
  }
}

function renderRegionalChart(gainers, losers, year) {
  // Sort gainers: terbesar → terkecil
  gainers = gainers.sort((b, a) => b.yoy_pct - a.yoy_pct);

  // Sort losers: paling kecil → paling besar (misal -30%, -10%, -2%)
  losers = losers.sort((a, b) => a.yoy_pct - b.yoy_pct);
  const traceGainers = {
    x: gainers.map((row) => parseFloat(row.yoy_pct)),
    y: gainers.map((row) => row.territory || row.country_region),
    type: "bar",
    orientation: "h",
    name: "Growth",
    marker: { color: "#43e97b" },
    text: gainers.map((row) => "+" + parseFloat(row.yoy_pct).toFixed(1) + "%"),
    textposition: "outside",
    hovertemplate:
      "<b>%{y}</b><br>Growth: %{x:.1f}%<br>Revenue: $%{customdata:,.0f}<extra></extra>",
    customdata: gainers.map((row) => parseFloat(row.current_revenue)),
  };

  const traceLosers = {
    x: losers.map((row) => parseFloat(row.yoy_pct)),
    y: losers.map((row) => row.territory || row.country_region),
    type: "bar",
    orientation: "h",
    name: "Decline",
    marker: { color: "#f5576c" },
    text: losers.map((row) => parseFloat(row.yoy_pct).toFixed(1) + "%"),
    textposition: "outside",
    hovertemplate:
      "<b>%{y}</b><br>Decline: %{x:.1f}%<br>Revenue: $%{customdata:,.0f}<extra></extra>",
    customdata: losers.map((row) => parseFloat(row.current_revenue)),
  };

  const titleText = currentFilters.country
    ? `Top Territories in ${currentFilters.country} (${year})`
    : `Top Regions (${year})`;

  const layout = {
    title: titleText,
    barmode: "overlay",
    showlegend: true,
    hovermode: "closest",
    height: 400,
    margin: { t: 60, b: 40, l: 150, r: 80 },
    xaxis: {
      title: "YoY Growth (%)",
      ticksuffix: "%",
    },
    yaxis: {
      automargin: true,
    },
    legend: {
      orientation: "h",
      x: 0.5,
      xanchor: "center",
      y: -0.3,
      yanchor: "top",
    },
  };

  const config = { responsive: true, displayModeBar: false };

  const traces = [];
  if (gainers.length > 0) traces.push(traceGainers);
  if (losers.length > 0) traces.push(traceLosers);

  Plotly.newPlot("regionalChart", traces, layout, config);

  // Click handler for drill-down
  document
    .getElementById("regionalChart")
    .on("plotly_click", function (eventData) {
      const point = eventData.points[0];
      const locationName = point.y;

      if (!currentFilters.country) {
        // Clicking on country - drill down to territories
        currentFilters.country = locationName;
        updateFilters();
        reloadAllCharts();
      }
    });
}

// Utility Functions
function calculateMovingAverage(data, period) {
  const result = [];
  for (let i = 0; i < data.length; i++) {
    if (i < period - 1) {
      result.push(null);
    } else {
      let sum = 0;
      for (let j = 0; j < period; j++) {
        sum += data[i - j];
      }
      result.push(sum / period);
    }
  }
  return result;
}

function updateFilters() {
  const filterContainer = document.getElementById("activeFilters");
  const resetButton = document.getElementById("resetFilters");

  filterContainer.innerHTML = "";

  let hasFilters = false;

  if (currentFilters.year) {
    hasFilters = true;
    addFilterBadge("Year", currentFilters.year, "year");
  }
  if (currentFilters.quarter) {
    hasFilters = true;
    addFilterBadge("Quarter", "Q" + currentFilters.quarter, "quarter");
  }
  if (currentFilters.country) {
    hasFilters = true;
    addFilterBadge("Country", currentFilters.country, "country");
  }

  if (!hasFilters) {
    filterContainer.innerHTML =
      '<span class="filter-badge" style="background: #ccc;"><i class="fas fa-filter"></i> No filters active</span>';
  }

  resetButton.style.display = hasFilters ? "block" : "none";
}

function addFilterBadge(label, value, key) {
  const badge = document.createElement("span");
  badge.className = "filter-badge";
  badge.innerHTML = `${label}: ${value} <i class="fas fa-times" onclick="removeFilter('${key}')"></i>`;
  document.getElementById("activeFilters").appendChild(badge);
}

function removeFilter(key) {
  if (key === "country") {
    currentFilters.country = null;
  } else {
    currentFilters[key] = null;
  }
  updateFilters();
  reloadAllCharts();
}

function resetFilters() {
  currentFilters = { year: null, quarter: null, country: null };
  updateFilters();
  reloadAllCharts();
}

function reloadAllCharts() {
  loadSalesTrend();
  loadVarianceAnalysis();
  loadRegionalPerformance();
}
