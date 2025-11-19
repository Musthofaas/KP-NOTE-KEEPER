let monthIndex = new Date().getMonth();
let year = new Date().getFullYear();
let sidebarOpen = false;
let activeTab = 'harian';
let isLoading = false;

// Initialize app when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded - Initializing app');
    
    // Set initial month and year
    const now = new Date();
    monthIndex = now.getMonth();
    year = now.getFullYear();
    
    console.log('Initial values:', {monthIndex, year});
    
    initializeApp();
    setupEventListeners();
    removeDropdownBorders(); // Hilangkan border dan panah dropdown
});

function initializeApp() {
    updateMonthLabel();
    updateDropdownVisibility();
    loadAll();
    setCurrentDate();
    loadCategories();
}

function setupEventListeners() {
    // Close modal when clicking outside
    window.addEventListener('click', function(event) {
        const modal = document.getElementById('transactionModal');
        if (event.target === modal) {
            closeTransactionModal();
        }
    });

    // Form submission
    const form = document.getElementById('transactionForm');
    if (form) {
        form.addEventListener('submit', handleFormSubmit);
    }

    // Dropdown event listeners
    const monthSelect = document.getElementById('monthSelect');
    const yearSelect = document.getElementById('yearSelect');
    const yearOnlySelect = document.getElementById('yearOnlySelect');
    
    if (monthSelect) {
        monthSelect.addEventListener('change', function() {
            // Untuk tab harian, perubahan dropdown diabaikan
            if (activeTab === 'harian') {
                console.log('Perubahan bulan diabaikan untuk tab harian');
                return;
            }
            monthIndex = parseInt(this.value);
            console.log('Month changed to:', monthIndex);
            updateMonthLabel();
            loadAll();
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
            console.log('Year changed to:', year);
            updateMonthLabel();
            loadAll();
        });
    }
    
    if (yearOnlySelect) {
        yearOnlySelect.addEventListener('change', function() {
            // Untuk tab harian, perubahan dropdown diabaikan
            if (activeTab === 'harian') {
                console.log('Perubahan tahun diabaikan untuk tab harian');
                return;
            }
            year = parseInt(this.value);
            console.log('Year (only) changed to:', year);
            updateMonthLabel();
            loadAll();
        });
    }

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeTransactionModal();
        }
        if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
            e.preventDefault();
            openTransactionModal();
        }
    });
}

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

function openTransactionModal() {
    const modal = document.getElementById('transactionModal');
    modal.style.display = 'flex';
    modal.classList.add('show');
    document.getElementById('tanggal').focus();
}

function closeTransactionModal() {
    const modal = document.getElementById('transactionModal');
    modal.style.display = 'none';
    modal.classList.remove('show');
    document.getElementById('transactionForm').reset();
}

function updateMonthLabel() {
    const months = [
        "Januari", "Februari", "Maret", "April", "Mei", "Juni",
        "Juli", "Agustus", "September", "Oktober", "November", "Desember"
    ];
    
    // Update dropdown values
    const monthSelect = document.getElementById('monthSelect');
    const yearSelect = document.getElementById('yearSelect');
    const yearOnlySelect = document.getElementById('yearOnlySelect');
    
    if (monthSelect) {
        monthSelect.value = monthIndex;
        console.log('Month select updated to:', monthIndex, months[monthIndex]);
    }
    
    if (yearSelect) {
        yearSelect.value = year;
        console.log('Year select updated to:', year);
    }
    
    if (yearOnlySelect) {
        yearOnlySelect.value = year;
        console.log('Year only select updated to:', year);
    }
}

function updateDropdownVisibility() {
    const monthYearSelector = document.getElementById('monthYearSelector');
    const yearOnlySelector = document.getElementById('yearOnlySelector');
    
    if (activeTab === 'tahunan') {
        // Tampilkan dropdown tahun saja
        if (monthYearSelector) monthYearSelector.style.display = 'none';
        if (yearOnlySelector) yearOnlySelector.style.display = 'flex';
        console.log('Showing year-only dropdown');
    } else {
        // Tampilkan dropdown bulan + tahun
        if (monthYearSelector) monthYearSelector.style.display = 'flex';
        if (yearOnlySelector) yearOnlySelector.style.display = 'none';
        console.log('Showing month+year dropdown');
    }
}

function changeMonth(delta) {
    // Untuk tab harian, navigasi bulan tidak berpengaruh
    if (activeTab === 'harian') {
        console.log('Navigasi bulan diabaikan untuk tab harian');
        return;
    }

    if (activeTab === 'tahunan') {
        year += delta;
    } else {
        monthIndex += delta;
        if (monthIndex < 0) {
            monthIndex = 11;
            year--;
        }
        if (monthIndex > 11) {
            monthIndex = 0;
            year++;
        }
    }
    console.log('Month changed:', {delta, monthIndex, year});
    updateMonthLabel();
    loadAll();
}

function selectMonth(index) {
    // Untuk tab harian, pemilihan bulan tidak berpengaruh
    if (activeTab === 'harian') {
        console.log('Pemilihan bulan diabaikan untuk tab harian');
        return;
    }
    
    monthIndex = index;
    updateMonthLabel();
    loadAll();
    
    // Update active state in dropdown
    const items = document.querySelectorAll('#monthDropdown .dropdown-item');
    items.forEach((item, i) => {
        item.classList.toggle('active', i === index);
    });
}

function openTab(tabName, evt) {
    // Update active tab
    document.querySelectorAll('.tabs button').forEach(btn => btn.classList.remove('active'));
    evt.target.classList.add('active');
    
    // Update active content
    document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
    document.getElementById(tabName).classList.add('active');
    
    activeTab = tabName;
    updateDropdownVisibility();
    updateMonthLabel();
    loadAll();
    
    console.log('Tab changed to:', tabName);
}

async function loadAll() {
    if (isLoading) return;
    
    isLoading = true;
    showLoading();
    
    try {
        const period = activeTab === 'tahunan' ? 'year' : 'month';
        const qs = new URLSearchParams({
            action: 'fetch',
            period: period,
            month: monthIndex + 1,
            year: year
        });
        
        console.log('Loading data for:', {period, month: monthIndex + 1, year});
        
        const res = await fetch(location.pathname + '?' + qs.toString());
        const data = await res.json();
        
        if (!data.success) {
            throw new Error(data.error || 'Failed to fetch data');
        }
        
        const transactions = data.data || [];
        console.log('Loaded transactions:', transactions.length);
        processTransactions(transactions);
        
    } catch (error) {
        console.error('Error loading transactions:', error);
        showError('Gagal memuat data transaksi');
    } finally {
        hideLoading();
        isLoading = false;
    }
}

function processTransactions(transactions) {
    // Clear all containers
    document.querySelectorAll('#harianList, #mingguanList, #bulananList, #tahunanList')
        .forEach(el => el.innerHTML = '');
    
    const currentDate = new Date();
    const currentWeek = getWeekNumber(currentDate);
    const currentMonth = currentDate.getMonth() + 1;
    const currentYear = currentDate.getFullYear();
    
    const harian = [];
    const mingguan = [];
    const bulanan = [];
    const tahunan = [];
    
    transactions.forEach(transaction => {
        const transDate = new Date(transaction.tanggal);
        const transWeek = getWeekNumber(transDate);
        const transMonth = transDate.getMonth() + 1;
        const transYear = transDate.getFullYear();
        
        // Daily - hanya transaksi hari ini
        const today = new Date();
        const todayString = today.toISOString().split('T')[0];
        const transDateString = transDate.toISOString().split('T')[0];
        
        if (transDateString === todayString) {
            harian.push(transaction);
        }
        
        // Weekly - current week transactions
        if (transWeek === currentWeek && transYear === currentYear) {
            mingguan.push(transaction);
        }
        
        // Monthly - current month transactions
        if (transMonth === currentMonth && transYear === currentYear) {
            bulanan.push(transaction);
        }
        
        // Yearly - current year transactions
        if (transYear === currentYear) {
            tahunan.push(transaction);
        }
    });
    
    // Render transactions
    renderTransactions(harian, 'harianList');
    renderTransactions(mingguan, 'mingguanList');
    renderTransactions(bulanan, 'bulananList');
    renderTransactions(tahunan, 'tahunanList');
    
    // Update summaries
    updateSummaries(harian, mingguan, bulanan, tahunan);
}

function renderTransactions(transactions, containerId) {
    const container = document.getElementById(containerId);
    
    if (transactions.length === 0) {
        let message = 'Belum ada transaksi untuk periode ini';
        if (containerId === 'harianList') {
            message = 'Tidak ada transaksi untuk hari ini';
        }
        
        container.innerHTML = `
            <div class="col-12">
                <div class="empty-state">
                    <div class="icon">📊</div>
                    <h3>Tidak ada transaksi</h3>
                    <p>${message}</p>
                    <button class="btn btn-primary mt-3" onclick="openTransactionModal()">
                        Tambah Transaksi
                    </button>
                </div>
            </div>
        `;
        return;
    }
    
    let html = '';
    
    transactions.forEach(trans => {
        const date = new Date(trans.tanggal).toLocaleDateString('id-ID', {
            weekday: 'short',
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
        
        const amount = parseFloat(trans.amount).toLocaleString('id-ID');
        const typeText = trans.type === 'income' ? 'Pemasukan' : 'Pengeluaran';
        const typeClass = trans.type === 'income' ? 'income' : 'expense';
        const typeIcon = trans.type === 'income' ? '💰' : '💸';
        const amountPrefix = trans.type === 'income' ? '+' : '-';
        const amountColor = trans.type === 'income' ? 'success' : 'danger';
        
        html += `
            <div class="col-md-6 col-lg-4">
                <div class="transaction-card ${typeClass}">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex align-items-center">
                            <span class="me-2 fs-5">${typeIcon}</span>
                            <strong class="text-${amountColor}">${typeText}</strong>
                        </div>
                        <small class="text-muted">${date}</small>
                    </div>
                    
                    <p class="mb-2">${trans.desc_transaksi || 'Tidak ada deskripsi'}</p>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-${amountColor} fs-6">
                            ${amountPrefix}Rp ${amount}
                        </span>
                        <span class="badge bg-light text-dark">${trans.kategori}</span>
                    </div>
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
}

function updateSummaries(harian, mingguan, bulanan, tahunan) {
    const harianTotal = calculateTotal(harian);
    const mingguanTotal = calculateTotal(mingguan);
    const bulananTotal = calculateTotal(bulanan);
    const tahunanTotal = calculateTotal(tahunan);
    
    // Update daily summary
    document.getElementById('harian-income').textContent = formatCurrency(harianTotal.income);
    document.getElementById('harian-expense').textContent = formatCurrency(harianTotal.expense);
    
    // Update weekly summary
    document.getElementById('mingguan-income').textContent = formatCurrency(mingguanTotal.income);
    document.getElementById('mingguan-expense').textContent = formatCurrency(mingguanTotal.expense);
    
    // Update monthly summary
    document.getElementById('bulanan-income').textContent = formatCurrency(bulananTotal.income);
    document.getElementById('bulanan-expense').textContent = formatCurrency(bulananTotal.expense);
    
    // Update yearly summary
    document.getElementById('tahunan-income').textContent = formatCurrency(tahunanTotal.income);
    document.getElementById('tahunan-expense').textContent = formatCurrency(tahunanTotal.expense);
}

function calculateTotal(transactions) {
    const income = transactions
        .filter(t => t.type === 'income')
        .reduce((sum, t) => sum + parseFloat(t.amount), 0);
    
    const expense = transactions
        .filter(t => t.type === 'expense')
        .reduce((sum, t) => sum + parseFloat(t.amount), 0);
    
    return { income, expense, net: income - expense };
}

function formatCurrency(amount) {
    return 'Rp ' + amount.toLocaleString('id-ID');
}

function getWeekNumber(date) {
    const firstDayOfYear = new Date(date.getFullYear(), 0, 1);
    const pastDaysOfYear = (date - firstDayOfYear) / 86400000;
    return Math.ceil((pastDaysOfYear + firstDayOfYear.getDay() + 1) / 7);
}

async function handleFormSubmit(e) {
    e.preventDefault();
    
    const form = e.target;
    const formData = new FormData(form);
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    
    // Show loading state
    submitBtn.disabled = true;
    submitBtn.textContent = 'Menyimpan...';
    submitBtn.style.opacity = '0.7';
    
    try {
        const qs = new URLSearchParams({ action: 'save' });
        const res = await fetch(location.pathname + '?' + qs.toString(), {
            method: 'POST',
            body: formData
        });
        
        const data = await res.json();
        
        if (data.success) {
            showSuccess(data.message || 'Transaksi berhasil disimpan!');
            form.reset();
            closeTransactionModal();
            loadAll(); // Reload data
        } else {
            throw new Error(data.error || 'Gagal menyimpan transaksi');
        }
    } catch (error) {
        console.error('Error saving transaction:', error);
        showError('Gagal menyimpan transaksi: ' + error.message);
    } finally {
        // Restore button state
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
        submitBtn.style.opacity = '1';
    }
}

function setCurrentDate() {
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('tanggal').value = today;
}

function showLoading() {
    document.getElementById('loadingSpinner').style.display = 'block';
}

function hideLoading() {
    document.getElementById('loadingSpinner').style.display = 'none';
    isLoading = false;
}

function showSuccess(message) {
    showNotification(message, 'success');
}

function showError(message) {
    showNotification(message, 'error');
}

function showNotification(message, type) {
    // Remove existing notifications
    const existingNotification = document.querySelector('.notification');
    if (existingNotification) {
        existingNotification.remove();
    }
    
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <span class="notification-icon">${type === 'success' ? '✅' : '❌'}</span>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Add styles if not already added
    if (!document.querySelector('#notification-styles')) {
        const styles = document.createElement('style');
        styles.id = 'notification-styles';
        styles.textContent = `
            .notification {
                position: fixed;
                top: 20px;
                right: 20px;
                background: white;
                padding: 16px 20px;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                z-index: 2000;
                animation: slideInRight 0.3s ease;
                border-left: 4px solid #27ae60;
            }
            .notification.error {
                border-left-color: #e74c3c;
            }
            .notification-content {
                display: flex;
                align-items: center;
                gap: 10px;
            }
            .notification-icon {
                font-size: 18px;
            }
            @keyframes slideInRight {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
        `;
        document.head.appendChild(styles);
    }
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }
    }, 5000);
}

// Category Management
let categories = [];

async function loadCategories() {
    try {
        // First try to load from localStorage for better performance
        const savedCategories = localStorage.getItem('transactionCategories');
        if (savedCategories) {
            categories = JSON.parse(savedCategories);
            updateCategorySelect();
        }
        
        // Then try to fetch from server in the background
        try {
            const response = await fetch('get_categories.php');
            if (response.ok) {
                const data = await response.json();
                if (data.success && Array.isArray(data.categories)) {
                    // Merge with existing categories, avoiding duplicates
                    const newCategories = data.categories.filter(cat => !categories.includes(cat));
                    if (newCategories.length > 0) {
                        categories = [...categories, ...newCategories];
                        saveCategories();
                        updateCategorySelect();
                    }
                }
            }
        } catch (error) {
            console.log('Using local categories due to server error:', error.message);
        }
        
        // If still no categories, use defaults
        if (categories.length === 0) {
            categories = ['Makan', 'Baju', 'Transportasi', 'Hiburan', 'Tagihan'];
            saveCategories();
            updateCategorySelect();
        }
    } catch (error) {
        console.error('Error in loadCategories:', error);
        // Fallback to default categories if something goes wrong
        categories = ['Makan', 'Baju', 'Transportasi', 'Hiburan', 'Tagihan'];
        saveCategories();
        updateCategorySelect();
    }
}

function saveCategories() {
    localStorage.setItem('transactionCategories', JSON.stringify(categories));
}

function updateCategorySelect() {
    const select = document.getElementById('kategori');
    if (!select) return;
    
    const currentValue = select.value;
    
    // Clear existing options except the first one
    while (select.options.length > 1) {
        select.remove(1);
    }
    
    // Sort categories alphabetically
    const sortedCategories = [...new Set(categories)].sort();
    
    // Add categories to select
    sortedCategories.forEach(category => {
        const option = document.createElement('option');
        option.value = category;
        option.textContent = category;
        select.appendChild(option);
    });
    
    // Restore selected value if it still exists
    if (currentValue && categories.includes(currentValue)) {
        select.value = currentValue;
    }
}

function showAddCategory() {
    const container = document.getElementById('addCategoryContainer');
    const input = document.getElementById('newCategory');
    container.style.display = 'block';
    input.value = '';
    input.focus();
    
    // Close on outside click
    const clickHandler = (e) => {
        if (!container.contains(e.target) && e.target.id !== 'kategori' && e.target.className !== 'add-category-btn') {
            container.style.display = 'none';
            document.removeEventListener('click', clickHandler);
        }
    };
    
    setTimeout(() => {
        document.addEventListener('click', clickHandler);
    }, 100);
}

function cancelAddCategory() {
    document.getElementById('addCategoryContainer').style.display = 'none';
}

async function addNewCategory() {
    const input = document.getElementById('newCategory');
    let newCategory = input.value.trim();
    
    // Validate input
    if (!newCategory) {
        showError('Nama kategori tidak boleh kosong');
        return;
    }
    
    if (newCategory.length > 255) {
        showError('Nama kategori terlalu panjang (maks 255 karakter)');
        return;
    }
    
    // Convert to title case
    newCategory = newCategory.toLowerCase()
        .split(' ')
        .map(word => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ');
    
    if (categories.includes(newCategory)) {
        showError('Kategori sudah ada');
        return;
    }
    
    // Add to local array and update UI
    categories.push(newCategory);
    saveCategories();
    updateCategorySelect();
    
    // Select the new category
    document.getElementById('kategori').value = newCategory;
    
    // Hide the add category form
    document.getElementById('addCategoryContainer').style.display = 'none';
    input.value = '';
    
    // Show success message
    showSuccess(`Kategori "${newCategory}" berhasil ditambahkan`);
    
    // Try to save to server in the background
    try {
        await fetch('save_category.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `category=${encodeURIComponent(newCategory)}`
        });
    } catch (error) {
        console.error('Failed to save category to server:', error);
    }
}

// Fungsi untuk menghilangkan border dan panah dropdown
function removeDropdownBorders() {
    const selects = document.querySelectorAll('select');
    selects.forEach(select => {
        // Hapus border dan panah secara paksa
        select.style.border = 'none';
        select.style.outline = 'none';
        select.style.boxShadow = 'none';
        select.style.backgroundImage = 'none';
        select.style.backgroundColor = '#ffffff';
        
        // Hilangkan panah di semua browser
        select.style.webkitAppearance = 'none';
        select.style.mozAppearance = 'none';
        select.style.appearance = 'none';
        
        // Event listener untuk menjaga tetap bersih
        select.addEventListener('focus', function() {
            this.style.border = 'none';
            this.style.outline = 'none';
            this.style.boxShadow = '0 0 0 2px rgba(0, 70, 255, 0.2)';
            this.style.backgroundImage = 'none';        
        });
        
        select.addEventListener('blur', function() {
            this.style.border = 'none';
            this.style.outline = 'none';
            this.style.boxShadow = 'none';
            this.style.backgroundImage = 'none';
        });
    });
}