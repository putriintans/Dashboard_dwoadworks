// Customer Dashboard JavaScript
let monthlyChart, territoryChart, comparisonChart;
let currentFilters = {
  customer_type: null,
  territory: null,
  month: null,
  year: null,
};

// Initialize Dashboard
document.addEventListener("DOMContentLoaded", async function () {
  loadMonthlyComparison();
  loadTerritoryPerformance();
  loadRevenueComparison();

  // Reset filters button
  document
    .getElementById("resetFilters")
    .addEventListener("click", resetFilters);
});

// Load Monthly Transaction Comparison - Last 12 months
async function loadMonthlyComparison() {
  try {
    let url = `api/customer_data.php?action=monthly_comparison`;
    if (currentFilters.territory) {
      url += `&territory=${encodeURIComponent(currentFilters.territory)}`;
    }

    const response = await fetch(url);
    const data = await response.json();

    if (data.length === 0) {
      document.getElementById("monthlyChart").parentElement.innerHTML =
        '<p style="text-align: center; padding: 50px; color: #999;">No data available</p>';
      return;
    }

    // Organize data by month and customer type with year-month labels
    const monthKeys = [
      ...new Set(data.map((row) => `${row.year}-${row.month}`)),
    ];
    const monthLabels = [
      ...new Set(data.map((row) => `${row.month_name} ${row.year}`)),
    ];

    const individualData = [];
    const storeData = [];

    monthKeys.forEach((key, idx) => {
      const [year, month] = key.split("-");
      const individualRow = data.find(
        (row) => `${row.year}-${row.month}` === key && row.customer_type === "I"
      );
      const storeRow = data.find(
        (row) => `${row.year}-${row.month}` === key && row.customer_type === "S"
      );

      const individualCount = individualRow
        ? parseInt(individualRow.transaction_count)
        : 0;
      const storeCount = storeRow ? parseInt(storeRow.transaction_count) : 0;
      const total = individualCount + storeCount;

      // Calculate percentages
      individualData.push(total > 0 ? (individualCount / total) * 100 : 0);
      storeData.push(total > 0 ? (storeCount / total) * 100 : 0);
    });

    const ctx = document.getElementById("monthlyChart").getContext("2d");

    if (monthlyChart) monthlyChart.destroy();

    monthlyChart = new Chart(ctx, {
      type: "bar",
      data: {
        labels: monthLabels,
        datasets: [
          {
            label: "Individual (%)",
            data: individualData,
            backgroundColor: "rgba(79, 172, 254, 0.8)",
            borderColor: "#4facfe",
            borderWidth: 2,
          },
          {
            label: "Store (%)",
            data: storeData,
            backgroundColor: "rgba(0, 242, 254, 0.8)",
            borderColor: "#00f2fe",
            borderWidth: 2,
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
                  ": " +
                  context.parsed.y.toFixed(1) +
                  "%"
                );
              },
            },
          },
        },
        scales: {
          x: {
            stacked: false,
            ticks: {
              maxRotation: 45,
              minRotation: 45,
            },
          },
          y: {
            beginAtZero: true,
            max: 100,
            ticks: {
              callback: function (value) {
                return value + "%";
              },
            },
          },
        },
        onClick: (event, elements) => {
          if (elements.length > 0) {
            const index = elements[0].index;
            const datasetIndex = elements[0].datasetIndex;
            const monthKey = monthKeys[index];
            const [year, month] = monthKey.split("-");
            const customerType = datasetIndex === 0 ? "I" : "S";

            handleMonthlyClick(parseInt(month), parseInt(year), customerType);
          }
        },
      },
    });
  } catch (error) {
    console.error("Error loading monthly comparison:", error);
  }
}

// Handle monthly chart click
function handleMonthlyClick(month, year, customerType) {
  currentFilters.month = month;
  currentFilters.year = year;
  currentFilters.customer_type = customerType;
  updateFilters();
  reloadAllCharts();
}

// Load Territory Performance - Last 12 months
async function loadTerritoryPerformance() {
  try {
    let url = `api/customer_data.php?action=territory_performance`;
    if (currentFilters.customer_type) {
      url += `&customer_type=${currentFilters.customer_type}`;
    }
    if (currentFilters.month && currentFilters.year) {
      url += `&month=${currentFilters.month}&year=${currentFilters.year}`;
    }

    const response = await fetch(url);
    const data = await response.json();

    if (data.length === 0) {
      document.getElementById("territoryChart").innerHTML =
        '<p style="text-align: center; padding: 50px; color: #999;">No data available</p>';
      return;
    }

    renderTerritoryChart(data);
  } catch (error) {
    console.error("Error loading territory performance:", error);
  }
}

function renderTerritoryChart(data) {
  // Group by customer type if not filtered
  const customerTypes = [...new Set(data.map((row) => row.customer_type))];

  const traces = customerTypes.map((type) => {
    const typeData = data.filter((row) => row.customer_type === type);

    return {
      y: typeData.map((row) => `${row.territory} (${row.country_region})`),
      x: typeData.map((row) => parseFloat(row.total_revenue)),
      type: "bar",
      orientation: "h",
      name: type === "I" ? "Individual" : "Store",
      marker: {
        color: type === "I" ? "#4facfe" : "#00f2fe",
      },
      text: typeData.map(
        (row) =>
          "$" +
          parseFloat(row.total_revenue).toLocaleString("en-US", {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0,
          })
      ),
      textposition: "outside",
      hovertemplate:
        "<b>%{y}</b><br>" +
        "Revenue: $%{x:,.2f}<br>" +
        "Transactions: %{customdata}<extra></extra>",
      customdata: typeData.map((row) => parseInt(row.transaction_count)),
    };
  });

  const titleSuffix =
    currentFilters.month && currentFilters.year
      ? ` (${getMonthName(currentFilters.month)} ${currentFilters.year})`
      : " (Last 12 Months)";

  const layout = {
    title: {
      text: `Top Territories${titleSuffix}`,
      y: 0.98,
      yanchor: "top",
    },
    barmode: currentFilters.customer_type ? "overlay" : "group",
    showlegend: customerTypes.length > 1,
    legend: {
      x: 1.02,
      xanchor: "left",
      y: 1,
      yanchor: "top",
      bgcolor: "rgba(255,255,255,0.8)",
      bordercolor: "#E2E8F0",
      borderwidth: 1,
    },
    hovermode: "closest",
    height: 400,
    margin: { t: 40, b: 60, l: 200, r: 120 },
    xaxis: {
      title: {
        text: "Total Revenue ($)",
        standoff: 15,
      },
      tickformat: "$,.0f",
    },
    yaxis: {
      automargin: true,
    },
  };

  const config = { responsive: true, displayModeBar: false };

  Plotly.newPlot("territoryChart", traces, layout, config);

  // Click handler
  document
    .getElementById("territoryChart")
    .on("plotly_click", function (eventData) {
      const point = eventData.points[0];
      const territoryLabel = point.y;
      const territory = territoryLabel.split(" (")[0]; // Extract territory name

      currentFilters.territory = territory;
      updateFilters();
      reloadAllCharts();
    });
}

// Load Revenue vs Transaction Comparison - Last 12 months
async function loadRevenueComparison() {
  try {
    let url = `api/customer_data.php?action=revenue_vs_transaction`;
    if (currentFilters.territory) {
      url += `&territory=${encodeURIComponent(currentFilters.territory)}`;
    }
    if (currentFilters.month && currentFilters.year) {
      url += `&month=${currentFilters.month}&year=${currentFilters.year}`;
    }

    const response = await fetch(url);
    const data = await response.json();

    if (data.length === 0) {
      document.getElementById("comparisonChart").innerHTML =
        '<p style="text-align: center; padding: 50px; color: #999;">No data available</p>';
      return;
    }

    renderComparisonChart(data);
  } catch (error) {
    console.error("Error loading revenue comparison:", error);
  }
}

function renderComparisonChart(data) {
  const labels = data.map((row) =>
    row.customer_type === "I" ? "Individual" : "Store"
  );
  const revenues = data.map((row) => parseFloat(row.total_revenue));
  const transactions = data.map((row) => parseInt(row.transaction_count));
  const avgOrderValue = data.map((row) => parseFloat(row.avg_order_value));

  // Create dual axis chart
  const trace1 = {
    x: labels,
    y: revenues,
    type: "bar",
    name: "Total Revenue",
    marker: { color: "#4facfe" },
    text: revenues.map(
      (v) =>
        "$" +
        v.toLocaleString("en-US", {
          minimumFractionDigits: 0,
          maximumFractionDigits: 0,
        })
    ),
    textposition: "outside",
    hovertemplate: "<b>%{x}</b><br>Revenue: $%{y:,.2f}<extra></extra>",
    yaxis: "y",
  };

  const trace2 = {
    x: labels,
    y: transactions,
    type: "scatter",
    mode: "lines+markers",
    name: "Transaction Count",
    marker: {
      color: "#f5576c",
      size: 12,
    },
    line: {
      color: "#f5576c",
      width: 3,
    },
    text: transactions.map((t) => t.toLocaleString()),
    hovertemplate: "<b>%{x}</b><br>Transactions: %{y:,}<extra></extra>",
    yaxis: "y2",
  };

  const trace3 = {
    x: labels,
    y: avgOrderValue,
    type: "scatter",
    mode: "lines+markers",
    name: "Avg Order Value",
    marker: {
      color: "#43e97b",
      size: 10,
      symbol: "diamond",
    },
    line: {
      color: "#43e97b",
      width: 2,
      dash: "dash",
    },
    hovertemplate: "<b>%{x}</b><br>Avg Order: $%{y:,.2f}<extra></extra>",
    yaxis: "y",
  };

  const titleSuffix =
    currentFilters.month && currentFilters.year
      ? ` (${getMonthName(currentFilters.month)} ${currentFilters.year})`
      : " (Last 12 Months)";

  const layout = {
    title: `Revenue vs Transactions${titleSuffix}`,
    showlegend: true,
    hovermode: "closest",
    height: 410,
    margin: { t: 60, b: 60, l: 100, r: 80 },
    legend: {
      x: 0.5,
      xanchor: "center",
      y: -0.1,
      orientation: "h",
    },
    yaxis: {
      title: "Revenue ($) / Avg Order Value ($)",
      tickformat: "$,.0f",
      side: "left",
    },
    yaxis2: {
      title: "Transaction Count",
      overlaying: "y",
      side: "right",
      tickformat: ",d",
    },
  };

  const config = { responsive: true, displayModeBar: false };

  Plotly.newPlot("comparisonChart", [trace1, trace3, trace2], layout, config);

  // Click handler
  document
    .getElementById("comparisonChart")
    .on("plotly_click", function (eventData) {
      const point = eventData.points[0];
      const customerType = point.x === "Individual" ? "I" : "S";

      currentFilters.customer_type = customerType;
      updateFilters();
      reloadAllCharts();
    });
}

// Utility Functions
function getMonthName(month) {
  const monthNames = [
    "Jan",
    "Feb",
    "Mar",
    "Apr",
    "May",
    "Jun",
    "Jul",
    "Aug",
    "Sep",
    "Oct",
    "Nov",
    "Dec",
  ];
  return monthNames[month - 1];
}

function updateFilters() {
  const filterContainer = document.getElementById("activeFilters");
  const resetButton = document.getElementById("resetFilters");

  filterContainer.innerHTML = "";

  let hasFilters = false;

  if (currentFilters.customer_type) {
    hasFilters = true;
    const typeLabel =
      currentFilters.customer_type === "I" ? "Individual" : "Store";
    addFilterBadge("Customer Type", typeLabel, "customer_type");
  }
  if (currentFilters.territory) {
    hasFilters = true;
    addFilterBadge("Territory", currentFilters.territory, "territory");
  }
  if (currentFilters.month && currentFilters.year) {
    hasFilters = true;
    addFilterBadge(
      "Month",
      `${getMonthName(currentFilters.month)} ${currentFilters.year}`,
      "month"
    );
  }

  if (!hasFilters) {
    filterContainer.innerHTML =
      '<span class="filter-badge" style="background: #ccc;"><i class="fas fa-filter"></i> No filters active (Last 12 months)</span>';
  }

  resetButton.style.display = hasFilters ? "block" : "none";
}

function addFilterBadge(label, value, key) {
  const badge = document.createElement("span");
  badge.className = "filter-badge";
  badge.style.background = "#4facfe";
  badge.innerHTML = `${label}: ${value} <i class="fas fa-times" onclick="removeFilter('${key}')"></i>`;
  document.getElementById("activeFilters").appendChild(badge);
}

function removeFilter(key) {
  if (key === "month") {
    currentFilters.month = null;
    currentFilters.year = null;
  } else {
    currentFilters[key] = null;
  }
  updateFilters();
  reloadAllCharts();
}

function resetFilters() {
  currentFilters = {
    customer_type: null,
    territory: null,
    month: null,
    year: null,
  };
  updateFilters();
  reloadAllCharts();
}

function reloadAllCharts() {
  loadMonthlyComparison();
  loadTerritoryPerformance();
  loadRevenueComparison();
}
