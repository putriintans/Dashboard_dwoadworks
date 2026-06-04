// Product Dashboard JavaScript
let categoryChart, trendChart, rankingChart;
let currentFilters = {
  category: null,
  subcategory: null,
  year: null,
};
let maxYear = null;

// Initialize Dashboard
document.addEventListener("DOMContentLoaded", async function () {
  // Get available years first
  await getAvailableYears();
  currentFilters.year = maxYear;

  loadCategoryRevenue();
  loadTrendAnalysis();
  loadTopProducts();

  // Reset filters button
  document
    .getElementById("resetFilters")
    .addEventListener("click", resetFilters);
});

// Get available years from data
async function getAvailableYears() {
  try {
    const response = await fetch("api/product_data.php?action=years");
    const years = await response.json();
    if (years && years.length > 0) {
      maxYear = years[0]; // First element is max year (DESC order)
    }
  } catch (error) {
    console.error("Error getting years:", error);
  }
}

// Load Category/Subcategory Revenue Chart
async function loadCategoryRevenue() {
  try {
    let url = `api/product_data.php?action=category_revenue&year=${currentFilters.year}`;
    if (currentFilters.category) {
      url += `&category=${encodeURIComponent(currentFilters.category)}`;
    }

    const response = await fetch(url);
    const data = await response.json();

    if (data.length === 0) {
      document.getElementById("categoryChart").parentElement.innerHTML =
        '<p style="text-align: center; padding: 50px; color: #999;">No data available</p>';
      return;
    }

    const labels = data.map((row) => row.category_name || row.subcategory_name);
    const revenues = data.map((row) => parseFloat(row.total_revenue));
    const quantities = data.map((row) => parseInt(row.total_quantity));

    // Update title based on drill-down level
    const titleElement = document.getElementById("categoryChartTitle");
    if (currentFilters.category) {
      titleElement.textContent = `Subcategories in ${currentFilters.category}`;
    } else {
      titleElement.textContent = "Product Category Revenue";
    }

    const ctx = document.getElementById("categoryChart").getContext("2d");

    if (categoryChart) categoryChart.destroy();

    categoryChart = new Chart(ctx, {
      type: "bar",
      data: {
        labels: labels,
        datasets: [
          {
            label: "Revenue",
            data: revenues,
            backgroundColor: "rgba(245, 87, 108, 0.8)",
            borderColor: "#f5576c",
            borderWidth: 2,
            yAxisID: "y",
          },
          {
            label: "Quantity Sold",
            data: quantities,
            backgroundColor: "rgba(240, 147, 251, 0.5)",
            borderColor: "#f093fb",
            borderWidth: 2,
            yAxisID: "y1",
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
          mode: "index",
          intersect: false,
        },
        plugins: {
          legend: {
            display: true,
            position: "top",
          },
          tooltip: {
            callbacks: {
              label: function (context) {
                let label = context.dataset.label || "";
                if (label) {
                  label += ": ";
                }
                if (context.datasetIndex === 0) {
                  label +=
                    "$" +
                    context.parsed.y.toLocaleString("en-US", {
                      minimumFractionDigits: 2,
                      maximumFractionDigits: 2,
                    });
                } else {
                  label += context.parsed.y.toLocaleString() + " units";
                }
                return label;
              },
            },
          },
        },
        scales: {
          y: {
            type: "linear",
            display: true,
            position: "left",
            title: {
              display: true,
              text: "Revenue ($)",
            },
            ticks: {
              callback: function (value) {
                return "$" + value.toLocaleString();
              },
            },
          },
          y1: {
            type: "linear",
            display: true,
            position: "right",
            title: {
              display: true,
              text: "Quantity",
            },
            grid: {
              drawOnChartArea: false,
            },
            ticks: {
              callback: function (value) {
                return value.toLocaleString();
              },
            },
          },
        },
        onClick: (event, elements) => {
          if (elements.length > 0) {
            const index = elements[0].index;
            const clickedItem = labels[index];
            handleCategoryClick(clickedItem, data[index]);
          }
        },
      },
    });
  } catch (error) {
    console.error("Error loading category revenue:", error);
  }
}

// Handle category chart click for drill-down
function handleCategoryClick(itemName, dataPoint) {
  if (!currentFilters.category) {
    // Drill into category
    currentFilters.category = itemName;
    updateFilters();
    reloadAllCharts();
  } else if (!currentFilters.subcategory) {
    // Drill into subcategory
    currentFilters.subcategory = itemName;
    updateFilters();
    reloadAllCharts();
  }
}

// Load Trend Analysis (Waterfall/Variance Chart)
async function loadTrendAnalysis() {
  try {
    let url = `api/product_data.php?action=subcategory_variance&year=${currentFilters.year}`;
    if (currentFilters.category) {
      url += `&category=${encodeURIComponent(currentFilters.category)}`;
    }

    const response = await fetch(url);
    const data = await response.json();

    if (data.length === 0) {
      document.getElementById("trendChart").innerHTML =
        '<p style="text-align: center; padding: 50px; color: #999;">No data available</p>';
      return;
    }

    renderTrendChart(data);
  } catch (error) {
    console.error("Error loading trend analysis:", error);
  }
}

function renderTrendChart(data) {
  // Sort by variance to show gainers and losers
  data.sort((a, b) => parseFloat(b.variance_pct) - parseFloat(a.variance_pct));

  const labels = data.map((row) => row.subcategory_name);
  const variances = data.map((row) => parseFloat(row.variance_pct));
  const colors = variances.map((v) => (v >= 0 ? "#43e97b" : "#f5576c"));

  const trace = {
    x: labels,
    y: variances,
    type: "bar",
    marker: { color: colors },
    text: variances.map((v) => (v >= 0 ? "+" : "") + v.toFixed(1) + "%"),
    textposition: "outside",
    hovertemplate: "<b>%{x}</b><br>YoY Change: %{y:.1f}%<extra></extra>",
  };

  const layout = {
    showlegend: false,
    hovermode: "closest",
    height: 400,
    margin: { t: 20, b: 100, l: 60, r: 40 },
    xaxis: {
      title: "Subcategory",
      tickangle: -45,
    },
    yaxis: {
      title: "YoY Variance (%)",
      ticksuffix: "%",
      zeroline: true,
      zerolinecolor: "#999",
      zerolinewidth: 2,
    },
  };

  const config = { responsive: true, displayModeBar: false };

  Plotly.newPlot("trendChart", [trace], layout, config);

  // Click handler
  document
    .getElementById("trendChart")
    .on("plotly_click", function (eventData) {
      const point = eventData.points[0];
      const subcategory = point.x;

      if (!currentFilters.subcategory) {
        currentFilters.subcategory = subcategory;
        updateFilters();
        reloadAllCharts();
      }
    });
}

// Load Top Products Ranking
async function loadTopProducts() {
  try {
    let url = `api/product_data.php?action=top_products&year=${currentFilters.year}&limit=10`;
    if (currentFilters.category) {
      url += `&category=${encodeURIComponent(currentFilters.category)}`;
    }
    if (currentFilters.subcategory) {
      url += `&subcategory=${encodeURIComponent(currentFilters.subcategory)}`;
    }

    const response = await fetch(url);
    const data = await response.json();

    if (data.length === 0) {
      document.getElementById("rankingChart").innerHTML =
        '<p style="text-align: center; padding: 50px; color: #999;">No data available</p>';
      return;
    }

    renderRankingChart(data);
  } catch (error) {
    console.error("Error loading top products:", error);
  }
}

function renderRankingChart(data) {
  // Reverse for horizontal bar chart (highest at top)
  data.reverse();

  const labels = data.map(
    (row, idx) =>
      `#${data.length - idx}: ${row.product_name.substring(0, 30)}${
        row.product_name.length > 30 ? "..." : ""
      }`
  );
  const revenues = data.map((row) => parseFloat(row.total_revenue));
  const quantities = data.map((row) => parseInt(row.total_quantity));

  const trace = {
    y: labels,
    x: revenues,
    type: "bar",
    orientation: "h",
    marker: {
      color: revenues,
      colorscale: [
        [0, "#f5576c"],
        [0.5, "#f093fb"],
        [1, "#43e97b"],
      ],
      showscale: false,
    },
    text: revenues.map(
      (v) =>
        "$" +
        v.toLocaleString("en-US", {
          minimumFractionDigits: 0,
          maximumFractionDigits: 0,
        })
    ),
    textposition: "outside",
    hovertemplate:
      "<b>%{y}</b><br>Revenue: $%{x:,.2f}<br>Qty: %{customdata:,}<extra></extra>",
    customdata: quantities,
  };

  const layout = {
    showlegend: false,
    hovermode: "closest",
    height: 400,
    margin: { t: 20, b: 40, l: 200, r: 100 },
    xaxis: {
      title: "Revenue ($)",
      tickformat: "$,.0f",
    },
    yaxis: {
      automargin: true,
    },
  };

  const config = { responsive: true, displayModeBar: false };

  Plotly.newPlot("rankingChart", [trace], layout, config);
}

// Utility Functions
function updateFilters() {
  const filterContainer = document.getElementById("activeFilters");
  const resetButton = document.getElementById("resetFilters");

  filterContainer.innerHTML = "";

  let hasFilters = false;

  if (currentFilters.category) {
    hasFilters = true;
    addFilterBadge("Category", currentFilters.category, "category");
  }
  if (currentFilters.subcategory) {
    hasFilters = true;
    addFilterBadge("Subcategory", currentFilters.subcategory, "subcategory");
  }
  if (currentFilters.year && currentFilters.year !== maxYear) {
    hasFilters = true;
    addFilterBadge("Year", currentFilters.year, "year");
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
  badge.style.background = "#f5576c";
  badge.innerHTML = `${label}: ${value} <i class="fas fa-times" onclick="removeFilter('${key}')"></i>`;
  document.getElementById("activeFilters").appendChild(badge);
}

function removeFilter(key) {
  if (key === "category") {
    currentFilters.category = null;
    currentFilters.subcategory = null; // Reset subcategory too
  } else if (key === "subcategory") {
    currentFilters.subcategory = null;
  } else if (key === "year") {
    currentFilters.year = maxYear;
  }
  updateFilters();
  reloadAllCharts();
}

function resetFilters() {
  currentFilters = {
    category: null,
    subcategory: null,
    year: maxYear,
  };
  updateFilters();
  reloadAllCharts();
}

function reloadAllCharts() {
  loadCategoryRevenue();
  loadTrendAnalysis();
  loadTopProducts();
}
