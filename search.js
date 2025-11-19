// search.js - Advanced search interactions for search.php

let debounceTimer = null;
let lastQuery = null;
let sidebarOpen = false;
let advancedSearchVisible = false;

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

function toggleAdvancedSearch() {
  const advancedSection = document.getElementById('advancedSearch');
  advancedSearchVisible = !advancedSearchVisible;
  if (advancedSearchVisible) {
    advancedSection.style.display = 'block';
  } else {
    advancedSection.style.display = 'none';
    // Reset advanced fields when hiding
    document.getElementById('date_from').value = '';
    document.getElementById('date_to').value = '';
    document.getElementById('min_amount').value = '';
    document.getElementById('max_amount').value = '';
  }
}

function formatRupiah(n){
  try { return 'Rp ' + Number(n || 0).toLocaleString('id-ID'); } catch { return 'Rp ' + n; }
}

function calcSummary(items){
  let income = 0, expense = 0;
  items.forEach(t => {
    const amt = parseFloat(t.amount) || 0;
    if (t.type === 'income') income += amt; else expense += amt;
  });
  return { count: items.length, income, expense, net: income - expense };
}

function renderSummary(sum){
  const wrap = document.getElementById('summary');
  if (!wrap) return;
  if (sum.count === 0) { wrap.style.display = 'none'; return; }
  wrap.style.display = '';
  document.getElementById('sumCount').textContent = sum.count;
  document.getElementById('sumIncome').textContent = formatRupiah(sum.income);
  document.getElementById('sumExpense').textContent = formatRupiah(sum.expense);
  document.getElementById('sumNet').textContent = formatRupiah(sum.net);
}

function renderResults(items){
  const container = document.getElementById('results');
  if (!container) return;
  if (!items || items.length === 0) {
    container.innerHTML = '<div class="empty">Tidak ada hasil. Coba ubah kata kunci atau filter.</div>';
    renderSummary({count:0,income:0,expense:0,net:0});
    return;
  }
  const html = items.map(t => {
    const date = new Date(t.tanggal);
    const dateStr = isNaN(date) ? t.tanggal : date.toLocaleDateString('id-ID');
    const amtCls = 'amount ' + (t.type === 'income' ? 'income' : 'expense');
    return `
      <div class="result-item">
        <div class="desc">
          <div><strong>${t.desc_transaksi || '(Tanpa deskripsi)'}</strong><span class="badge-cat">${t.kategori || 'Lainnya'}</span></div>
          <div class="meta"><span>${dateStr}</span><span>•</span><span>${t.type}</span></div>
        </div>
        <div class="${amtCls}">${formatRupiah(t.amount)}</div>
      </div>`;
  }).join('');
  container.innerHTML = html;
  renderSummary(calcSummary(items));
}

function buildQuery(){
  const q = new URLSearchParams();
  q.set('action','search');
  const kw = document.getElementById('kw').value.trim();
  if (kw) q.set('keyword', kw);
  const type = document.getElementById('type').value;
  if (type) q.set('type', type);
  const kategori = document.getElementById('kategori').value;
  if (kategori) q.set('kategori', kategori);
  
  // Prioritize month/year search over date range
  const month = document.getElementById('month').value;
  const year = document.getElementById('year').value;
  
  if (month && year) {
    // Jika bulan dan tahun dipilih, gunakan pencarian bulan
    const date_from = `${year}-${month}-01`;
    const nextMonth = parseInt(month) + 1;
    const nextYear = nextMonth > 12 ? parseInt(year) + 1 : year;
    const nextMonthStr = nextMonth > 12 ? '01' : nextMonth.toString().padStart(2, '0');
    const date_to = `${nextYear}-${nextMonthStr}-01`;
    q.set('date_from', date_from);
    q.set('date_to', date_to);
  } else if (month && !year) {
    // Jika hanya bulan dipilih, gunakan tahun berjalan
    const currentYear = new Date().getFullYear();
    const date_from = `${currentYear}-${month}-01`;
    const nextMonth = parseInt(month) + 1;
    const nextYear = nextMonth > 12 ? currentYear + 1 : currentYear;
    const nextMonthStr = nextMonth > 12 ? '01' : nextMonth.toString().padStart(2, '0');
    const date_to = `${nextYear}-${nextMonthStr}-01`;
    q.set('date_from', date_from);
    q.set('date_to', date_to);
  } else if (!month && year) {
    // Jika hanya tahun dipilih
    q.set('date_from', `${year}-01-01`);
    q.set('date_to', `${year}-12-31`);
  } else {
    // Gunakan date range jika tidak ada bulan/tahun
    const df = document.getElementById('date_from').value;
    const dt = document.getElementById('date_to').value;
    if (df) q.set('date_from', df);
    if (dt) q.set('date_to', dt);
  }
  
  const mi = document.getElementById('min_amount').value;
  const ma = document.getElementById('max_amount').value;
  if (mi) q.set('min_amount', mi);
  if (ma) q.set('max_amount', ma);
  const sort = document.getElementById('sort').value;
  if (sort) q.set('sort', sort);
  return q.toString();
}

async function doSearch(){
  const qs = buildQuery();
  if (qs === lastQuery) return; // avoid duplicate
  lastQuery = qs;
  const results = document.getElementById('results');
  results.innerHTML = '<div class="empty">Memuat...</div>';
  try {
    const res = await fetch('search.php?' + qs);
    const data = await res.json();
    renderResults(data);
  } catch (e) {
    console.error('Search error', e);
    results.innerHTML = '<div class="empty">Gagal memuat hasil</div>';
  }
}

function debounceSearch(){
  clearTimeout(debounceTimer);
  debounceTimer = setTimeout(doSearch, 350);
}

async function loadMeta(){
  try {
    const res = await fetch('search.php?action=meta');
    const meta = await res.json();
    const sel = document.getElementById('kategori');
    if (Array.isArray(meta.kategori)) {
      meta.kategori.forEach(k => {
        const opt = document.createElement('option');
        opt.value = k; opt.textContent = k; sel.appendChild(opt);
      });
    }
  } catch(e){ console.warn('meta load failed', e); }
}

function resetFilters(){
  document.getElementById('kw').value = '';
  document.getElementById('type').value = '';
  document.getElementById('kategori').value = '';
  document.getElementById('month').value = '';
  document.getElementById('year').value = '';
  document.getElementById('date_from').value = '';
  document.getElementById('date_to').value = '';
  document.getElementById('min_amount').value = '';
  document.getElementById('max_amount').value = '';
  document.getElementById('sort').value = 'date_desc';
  if (advancedSearchVisible) {
    toggleAdvancedSearch();
  }
  lastQuery = null;
  doSearch();
}

// Set tahun berjalan sebagai default
function setCurrentPeriod() {
  const currentDate = new Date();
  const currentMonth = (currentDate.getMonth() + 1).toString().padStart(2, '0');
  const currentYear = currentDate.getFullYear().toString();
  
  document.getElementById('month').value = currentMonth;
  document.getElementById('year').value = currentYear;
}

document.addEventListener('DOMContentLoaded', () => {
  loadMeta();
  setCurrentPeriod(); // Set periode berjalan secara otomatis

  const kw = document.getElementById('kw');
  kw.addEventListener('input', debounceSearch);

  // Tambahkan event listener untuk bulan dan tahun
  document.getElementById('month').addEventListener('change', doSearch);
  document.getElementById('year').addEventListener('change', doSearch);

  document.getElementById('applyBtn').addEventListener('click', doSearch);
  document.getElementById('resetBtn').addEventListener('click', resetFilters);

  // Also trigger search on enter key
  kw.addEventListener('keydown', (e)=>{ if (e.key === 'Enter') { e.preventDefault(); doSearch(); } });

  // Trigger initial search with current period
  doSearch();
});