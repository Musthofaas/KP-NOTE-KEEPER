// grafik.js - Logika untuk halaman grafik

let monthIndex = new Date().getMonth();
let year = new Date().getFullYear();
let activeTab = 'harian';
let sidebarOpen = false;
let incomeExpenseChart = null;
let expensePieChart = null;
let trendChart = null;
let navBusy = false;

function toggleSidebar() {
  const sidebar = document.querySelector('.sidebar');
  const contentArea = document.querySelector('.content-area');

  sidebarOpen = !sidebarOpen;

  if (sidebarOpen) {
    sidebar.classList.add('open');
    contentArea.classList.add('sidebar-open');
  } else {
    sidebar.classList.remove('open');
    contentArea.classList.remove('sidebar-open');
  }
}

// Utilities to toggle non-destructive "no data" overlays without removing canvases
function showNoDataOverlay(canvasEl, message) {
  if (!canvasEl) return;
  const container = canvasEl.parentElement;
  if (!container) return;
  let msg = container.querySelector('.chart-loading');
  if (!msg) {
    msg = document.createElement('div');
    msg.className = 'chart-loading';
    container.appendChild(msg);
  }
  msg.textContent = message;
  msg.style.display = 'block';
  canvasEl.style.display = 'none';
}

function hideNoDataOverlay(canvasEl) {
  if (!canvasEl) return;
  const container = canvasEl.parentElement;
  if (!container) return;
  const msg = container.querySelector('.chart-loading');
  if (msg) msg.style.display = 'none';
  canvasEl.style.display = '';
}

function updateMonthLabel() {
  const bulan = ["Januari", "Februari", "Maret", "April", "Mei", "Juni",
    "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
  
  // Update dropdown values
  const monthSelect = document.getElementById('monthSelect');
  const yearSelect = document.getElementById('yearSelect');
  
  if (monthSelect) monthSelect.value = monthIndex;
  if (yearSelect) yearSelect.value = year;
}

function updateTabIndicator() {
  const tabs = document.querySelectorAll('.tab');
  const indicator = document.querySelector('.tab-indicator');
  const activeTabElement = document.querySelector('.tab.active');
  
  if (activeTabElement && indicator) {
    const tabRect = activeTabElement.getBoundingClientRect();
    const containerRect = activeTabElement.parentElement.getBoundingClientRect();
    
    indicator.style.width = `${tabRect.width}px`;
    indicator.style.transform = `translateX(${tabRect.left - containerRect.left}px)`;
  }
}

async function changeMonth(delta) {
  if (navBusy) return;
  navBusy = true;
  try {
    console.log('[changeMonth] called with delta=', delta, 'activeTab=', activeTab, 'before year=', year, 'monthIndex=', monthIndex);
    
    // Untuk tab harian, navigasi bulan tidak berpengaruh
    if (activeTab === 'harian') {
      console.log('Navigasi bulan diabaikan untuk tab harian');
      return;
    }
    
    if (activeTab === 'tahunan') {
      year += delta;
    } else {
      monthIndex += delta;
      if (monthIndex < 0) { monthIndex = 11; year--; }
      if (monthIndex > 11) { monthIndex = 0; year++; }
    }
    updateMonthLabel();
    await loadChartData();
    console.log('[changeMonth] after year=', year, 'monthIndex=', monthIndex);
  } finally {
    // small delay to absorb accidental double clicks
    setTimeout(() => { navBusy = false; }, 300);
  }
}

function openTab(tabName, evt) {
  // Update active tab
  document.querySelectorAll('.tab').forEach(btn => btn.classList.remove('active'));
  if (evt && evt.target) {
    evt.target.classList.add('active');
  }
  activeTab = tabName;
  
  // Update UI based on tab
  updateTabIndicator();
  updateMonthLabel();
  loadChartData();
}

// Load data untuk grafik
async function loadChartData() {
  try {
    const period = activeTab === 'tahunan' ? 'year' : 'month';
    const qs = new URLSearchParams({ 
      action: 'fetch', 
      period: period, 
      month: monthIndex + 1, 
      year: year 
    });
    
    const res = await fetch('grafik.php?' + qs.toString());
    const data = await res.json();

    // Filter data berdasarkan activeTab
    let filteredData = data;
    if (activeTab === 'harian') {
      // Daily: hanya transaksi hari ini (tanggal saat ini)
      const today = new Date();
      const todayString = today.toISOString().split('T')[0]; // Format YYYY-MM-DD
      
      filteredData = data.filter(t => {
        const transDate = new Date(t.tanggal);
        const transDateString = transDate.toISOString().split('T')[0];
        return transDateString === todayString;
      });
    } else if (activeTab === 'mingguan') {
      // Weekly: semua transaksi dalam bulan yang dipilih
      filteredData = data.filter(t => {
        const transDate = new Date(t.tanggal);
        return transDate.getMonth() === monthIndex && transDate.getFullYear() === year;
      });
    } else if (activeTab === 'bulanan') {
      // Monthly: semua transaksi dalam bulan yang dipilih
      filteredData = data.filter(t => {
        const transDate = new Date(t.tanggal);
        return transDate.getMonth() === monthIndex && transDate.getFullYear() === year;
      });
    } else if (activeTab === 'tahunan') {
      // Yearly: semua transaksi dalam tahun yang dipilih
      filteredData = data.filter(t => {
        const transDate = new Date(t.tanggal);
        return transDate.getFullYear() === year;
      });
    }

    // Update summary cards
    updateSummaryCards(filteredData);

    // Update charts
    updateCharts(filteredData);

  } catch (error) {
    console.error('Error loading chart data:', error);
    showChartError();
  }
}

// Update summary cards
function updateSummaryCards(transactions) {
  const total = calculateTotal(transactions);
  
  const incomeEl = document.getElementById('totalIncome');
  const expenseEl = document.getElementById('totalExpense');
  const netEl = document.getElementById('netBalance');

  if (incomeEl) incomeEl.textContent = formatRupiah(total.income);
  if (expenseEl) expenseEl.textContent = formatRupiah(total.expense);
  if (netEl) {
    netEl.textContent = formatRupiah(total.net);
    netEl.style.color = total.net >= 0 ? '#27ae60' : '#e74c3c';
  }
}

// Format Rupiah helper
function formatRupiah(amount) {
  return 'Rp ' + Math.round(amount).toLocaleString('id-ID');
}

// Calculate total income and expense
function calculateTotal(transactions) {
  const income = transactions.filter(t => t.type === 'income')
    .reduce((sum, t) => sum + parseFloat(t.amount), 0);
  const expense = transactions.filter(t => t.type === 'expense')
    .reduce((sum, t) => sum + parseFloat(t.amount), 0);

  return { income, expense, net: income - expense };
}

// Update all charts
function updateCharts(transactions) {
  updateMainChart(transactions);
  updatePieChart(transactions);
  updateTrendChart(transactions);
}

// Update main income/expense chart
function updateMainChart(transactions) {
  const ctx = document.getElementById('incomeExpenseChart');
  if (!ctx) return;

  if (incomeExpenseChart) {
    incomeExpenseChart.destroy();
  }

  const total = calculateTotal(transactions);
  
  // Dynamic title based on activeTab
  const bulan = ["Januari", "Februari", "Maret", "April", "Mei", "Juni",
    "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
  
  let titleText = '';
  if (activeTab === 'harian') {
    const today = new Date();
    const day = today.getDate();
    const month = bulan[today.getMonth()];
    const year = today.getFullYear();
    titleText = `Ringkasan Keuangan Harian - ${day} ${month} ${year}`;
  } else if (activeTab === 'mingguan') {
    titleText = `Ringkasan Keuangan Mingguan - ${bulan[monthIndex]} ${year}`;
  } else if (activeTab === 'bulanan') {
    titleText = `Ringkasan Keuangan Bulanan - ${bulan[monthIndex]} ${year}`;
  } else if (activeTab === 'tahunan') {
    titleText = `Ringkasan Keuangan Tahunan - ${year}`;
  }

  if (total.income === 0 && total.expense === 0) {
    showNoDataOverlay(ctx, 'Tidak ada data transaksi untuk hari ini');
    return;
  }

  hideNoDataOverlay(ctx);

  incomeExpenseChart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Pemasukan', 'Pengeluaran', 'Saldo Bersih'],
      datasets: [{
        label: 'Jumlah (Rp)',
        data: [total.income, total.expense, total.net],
        backgroundColor: [
          'rgba(39, 174, 96, 0.8)',
          'rgba(231, 76, 60, 0.8)',
          total.net >= 0 ? 'rgba(52, 152, 219, 0.8)' : 'rgba(231, 76, 60, 0.8)'
        ],
        borderColor: [
          'rgba(39, 174, 96, 1)',
          'rgba(231, 76, 60, 1)',
          total.net >= 0 ? 'rgba(52, 152, 219, 1)' : 'rgba(231, 76, 60, 1)'
        ],
        borderWidth: 2,
        borderRadius: 8
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        title: {
          display: true,
          text: titleText,
          font: {
            size: 16,
            weight: 'bold'
          },
          padding: 20
        },
        legend: {
          display: false
        },
        tooltip: {
          callbacks: {
            label: function(context) {
              return formatRupiah(context.raw);
            }
          }
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            callback: function (value) {
              return formatRupiah(value);
            },
            font: {
              size: 12
            }
          },
          grid: {
            color: 'rgba(0,0,0,0.1)'
          }
        },
        x: {
          grid: {
            display: false
          },
          ticks: {
            font: {
              size: 13,
              weight: 'bold'
            }
          }
        }
      },
      animation: {
        duration: 1000,
        easing: 'easeOutQuart'
      }
    }
  });
}

// Update pie chart for expenses
function updatePieChart(transactions) {
  const ctx = document.getElementById('expensePieChart');
  if (!ctx) return;

  if (expensePieChart) {
    expensePieChart.destroy();
  }

  const expenses = transactions.filter(t => t.type === 'expense');
  const expenseCategories = {};

  expenses.forEach(expense => {
    const category = expense.kategori || 'Lainnya';
    expenseCategories[category] = (expenseCategories[category] || 0) + parseFloat(expense.amount);
  });

  const labels = Object.keys(expenseCategories);
  const data = Object.values(expenseCategories);
  
  // Generate colors
  const colors = generateColors(labels.length);

  if (labels.length === 0) {
    showNoDataOverlay(ctx, 'Tidak ada data pengeluaran');
    return;
  }

  hideNoDataOverlay(ctx);

  expensePieChart = new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: labels,
      datasets: [{
        data: data,
        backgroundColor: colors,
        borderWidth: 2,
        borderColor: '#fff',
        hoverOffset: 8
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'bottom',
          labels: {
            padding: 15,
            usePointStyle: true,
            font: {
              size: window.innerWidth < 576 ? 10 : 11
            },
            generateLabels: function(chart) {
              const data = chart.data;
              if (data.labels.length && data.datasets.length) {
                return data.labels.map((label, i) => {
                  const value = data.datasets[0].data[i];
                  const percentage = ((value / data.datasets[0].data.reduce((a, b) => a + b, 0)) * 100).toFixed(1);
                  return {
                    text: `${label} (${percentage}%)`,
                    fillStyle: data.datasets[0].backgroundColor[i],
                    strokeStyle: data.datasets[0].borderColor[i],
                    lineWidth: data.datasets[0].borderWidth,
                    hidden: false,
                    index: i
                  };
                });
              }
              return [];
            }
          }
        },
        tooltip: {
          callbacks: {
            label: function(context) {
              const label = context.label || '';
              const value = context.raw;
              const total = context.dataset.data.reduce((a, b) => a + b, 0);
              const percentage = ((value / total) * 100).toFixed(1);
              return `${label}: ${formatRupiah(value)} (${percentage}%)`;
            }
          }
        }
      },
      cutout: '50%',
      animation: {
        animateScale: true,
        animateRotate: true
      }
    }
  });
}

// Update trend chart
function updateTrendChart(transactions) {
  const ctx = document.getElementById('trendChart');
  if (!ctx) return;

  if (trendChart) {
    trendChart.destroy();
  }

  // Group data based on active tab
  let groupedData = {};
  let labels = [];
  
  if (activeTab === 'harian') {
    // Untuk harian, trend chart menampilkan per jam dalam sehari
    for (let hour = 0; hour < 24; hour++) {
      groupedData[hour] = { income: 0, expense: 0 };
    }
    
    transactions.forEach(trans => {
      const date = new Date(trans.tanggal);
      const hour = date.getHours();
      if (trans.type === 'income') {
        groupedData[hour].income += parseFloat(trans.amount);
      } else {
        groupedData[hour].expense += parseFloat(trans.amount);
      }
    });
    
    labels = Object.keys(groupedData).map(hour => `${hour}:00`);
  } else if (activeTab === 'mingguan') {
    // Group by week untuk weekly view
    transactions.forEach(trans => {
      const date = new Date(trans.tanggal);
      const week = getWeekNumber(date);
      if (!groupedData[week]) {
        groupedData[week] = { income: 0, expense: 0 };
      }
      if (trans.type === 'income') {
        groupedData[week].income += parseFloat(trans.amount);
      } else {
        groupedData[week].expense += parseFloat(trans.amount);
      }
    });
    labels = Object.keys(groupedData).sort((a, b) => a - b).map(week => `Minggu ${week}`);
  } else if (activeTab === 'bulanan') {
    // Group by day untuk monthly view
    const daysInMonth = new Date(year, monthIndex + 1, 0).getDate();
    for (let day = 1; day <= daysInMonth; day++) {
      groupedData[day] = { income: 0, expense: 0 };
    }
    
    transactions.forEach(trans => {
      const date = new Date(trans.tanggal);
      const day = date.getDate();
      if (trans.type === 'income') {
        groupedData[day].income += parseFloat(trans.amount);
      } else {
        groupedData[day].expense += parseFloat(trans.amount);
      }
    });
    labels = Object.keys(groupedData).sort((a, b) => a - b).map(day => `Hari ${day}`);
  } else if (activeTab === 'tahunan') {
    // Group by month untuk yearly view
    for (let month = 0; month < 12; month++) {
      groupedData[month] = { income: 0, expense: 0 };
    }
    
    transactions.forEach(trans => {
      const date = new Date(trans.tanggal);
      const month = date.getMonth();
      if (trans.type === 'income') {
        groupedData[month].income += parseFloat(trans.amount);
      } else {
        groupedData[month].expense += parseFloat(trans.amount);
      }
    });
    const bulan = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];
    labels = Object.keys(groupedData).sort((a, b) => a - b).map(month => bulan[month]);
  }

  const incomeData = Object.keys(groupedData).map(key => groupedData[key].income);
  const expenseData = Object.keys(groupedData).map(key => groupedData[key].expense);

  if (labels.length === 0 || (incomeData.every(val => val === 0) && expenseData.every(val => val === 0))) {
    showNoDataOverlay(ctx, 'Tidak ada data trend');
    return;
  }

  hideNoDataOverlay(ctx);

  trendChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: labels,
      datasets: [{
        label: 'Pemasukan',
        data: incomeData,
        borderColor: 'rgba(39, 174, 96, 1)',
        backgroundColor: 'rgba(39, 174, 96, 0.1)',
        tension: 0.4,
        fill: true,
        borderWidth: 3,
        pointBackgroundColor: 'rgba(39, 174, 96, 1)',
        pointBorderColor: '#fff',
        pointBorderWidth: 2,
        pointRadius: 5,
        pointHoverRadius: 7
      }, {
        label: 'Pengeluaran',
        data: expenseData,
        borderColor: 'rgba(231, 76, 60, 1)',
        backgroundColor: 'rgba(231, 76, 60, 0.1)',
        tension: 0.4,
        fill: true,
        borderWidth: 3,
        pointBackgroundColor: 'rgba(231, 76, 60, 1)',
        pointBorderColor: '#fff',
        pointBorderWidth: 2,
        pointRadius: 5,
        pointHoverRadius: 7
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'top',
          labels: {
            font: {
              size: window.innerWidth < 576 ? 10 : 12
            },
            usePointStyle: true,
            padding: 15
          }
        },
        tooltip: {
          mode: 'index',
          intersect: false,
          callbacks: {
            label: function(context) {
              return `${context.dataset.label}: ${formatRupiah(context.raw)}`;
            }
          }
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            callback: function (value) {
              return formatRupiah(value);
            },
            font: {
              size: window.innerWidth < 576 ? 10 : 12
            }
          },
          grid: {
            color: 'rgba(0,0,0,0.1)'
          }
        },
        x: {
          ticks: {
            font: {
              size: window.innerWidth < 576 ? 10 : 12
            }
          },
          grid: {
            color: 'rgba(0,0,0,0.05)'
          }
        }
      },
      interaction: {
        intersect: false,
        mode: 'nearest'
      },
      animation: {
        duration: 1000,
        easing: 'easeOutQuart'
      }
    }
  });
}

// Helper function to get week number
function getWeekNumber(date) {
  const firstDayOfYear = new Date(date.getFullYear(), 0, 1);
  const pastDaysOfYear = (date - firstDayOfYear) / 86400000;
  return Math.ceil((pastDaysOfYear + firstDayOfYear.getDay() + 1) / 7);
}

// Generate colors for charts
function generateColors(count) {
  const baseColors = [
    '#FF6B6B', '#4ECDC4', '#45B7D1', '#96CEB4', '#FFEAA7',
    '#DDA0DD', '#98D8C8', '#F7DC6F', '#BB8FCE', '#85C1E9',
    '#F8C471', '#82E0AA', '#F1948A', '#85C1E9', '#D7BDE2'
  ];
  
  const colors = [];
  for (let i = 0; i < count; i++) {
    colors.push(baseColors[i % baseColors.length]);
  }
  return colors;
}

// Download chart function
function downloadChart() {
  const canvas = document.getElementById('incomeExpenseChart');
  if (canvas) {
    const link = document.createElement('a');
    link.download = `grafik-keuangan-${monthIndex + 1}-${year}.png`;
    link.href = canvas.toDataURL('image/png');
    link.click();
  }
}

// Show error message
function showChartError() {
  const ctx = document.getElementById('incomeExpenseChart');
  if (ctx) {
    showNoDataOverlay(ctx, 'Gagal memuat data grafik');
  }
}

// Event listeners for dropdowns
function setupDropdownListeners() {
  const monthSelect = document.getElementById('monthSelect');
  const yearSelect = document.getElementById('yearSelect');
  
  if (monthSelect) {
    monthSelect.addEventListener('change', function() {
      // Untuk tab harian, perubahan dropdown diabaikan
      if (activeTab === 'harian') {
        console.log('Perubahan bulan diabaikan untuk tab harian');
        return;
      }
      monthIndex = parseInt(this.value);
      loadChartData();
    });
  }
  
  if (yearSelect) {
    yearSelect.addEventListener('change', function() {
      // Untuk tab harian, perubahan dropdown diabaikan
      if (activeTab === 'harian') {
        console.log('Perubahan tahun diabaikan untuk tab harian');
        return;
      }
      year = parseInt(this.value);
      loadChartData();
    });
  }
}

// Initialize charts when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
  updateMonthLabel();
  updateTabIndicator();
  setupDropdownListeners();
  loadChartData();
  
  // Handle window resize for chart responsiveness
  window.addEventListener('resize', function() {
    updateTabIndicator();
    if (incomeExpenseChart) incomeExpenseChart.resize();
    if (expensePieChart) expensePieChart.resize();
    if (trendChart) trendChart.resize();
  });
});