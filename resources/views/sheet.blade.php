<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Data Online Kecamatan</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts (Plus Jakarta Sans & JetBrains Mono) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-mono-data { font-family: 'JetBrains Mono', monospace; }
        
        /* Custom Smooth Scrollbar */
        .custom-scrollbar::-webkit-scrollbar { height: 6px; width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="bg-slate-100/70 flex min-h-screen text-slate-800 antialiased">

    <!-- SIDEBAR KIRI -->
    <aside class="w-64 bg-white border-r border-slate-200 hidden lg:flex flex-col justify-between shrink-0 shadow-sm z-20">
        <div>
            <!-- Header Brand Kecamatan -->
            <div class="h-20 flex items-center px-6 border-b border-slate-100 gap-3 bg-emerald-800 text-white">
                <div class="bg-white/10 p-2 rounded-xl text-emerald-300 backdrop-blur-md">
                    <i class="fa-solid fa-building-flag text-lg"></i>
                </div>
                <div>
                    <h1 class="font-bold text-sm tracking-tight">Data Kecamatan</h1>
                    <p class="text-[10px] text-emerald-200/80 font-medium tracking-wide uppercase">Portal Data Terpadu</p>
                </div>
            </div>

            <!-- Navigation Sheet Tabs -->
            <nav class="p-4 space-y-6">
                <div>
                    <div class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-3">Daftar Sheet / Data</div>
                    <div id="sidebar-tabs" class="space-y-1">
                        <div class="px-3 py-2 text-xs text-slate-400 italic flex items-center gap-2">
                            <i class="fa-solid fa-spinner fa-spin text-emerald-600"></i> Membaca sheet...
                        </div>
                    </div>
                </div>

                <div class="border-t border-slate-100 pt-4 space-y-2">
                    <div class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Aksi Cepat</div>
                    
                    <button onclick="exportToCSV()" class="w-full flex items-center gap-3 px-3 py-2.5 text-xs font-semibold text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 rounded-xl transition cursor-pointer">
                        <i class="fa-solid fa-file-csv text-emerald-600 text-sm"></i> Export Ke CSV
                    </button>
                    
                    <div class="flex items-center justify-between px-3 py-2.5 text-xs font-semibold text-slate-600 bg-slate-50 rounded-xl border border-slate-100">
                        <span class="flex items-center gap-2.5">
                            <i class="fa-solid fa-arrows-rotate text-slate-400"></i> Auto Sync
                        </span>
                        <input type="checkbox" id="auto-refresh-toggle" onchange="toggleAutoRefresh()" class="cursor-pointer accent-emerald-600 w-4 h-4 rounded">
                    </div>
                </div>
            </nav>
        </div>

        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            <div class="flex items-center gap-2 text-slate-400 text-[11px] font-medium">
                <i class="fa-solid fa-circle-check text-emerald-600"></i>
                <span>Data Live Google Sheet</span>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

        <!-- HEADER BANNER -->
        <header class="bg-gradient-to-r from-emerald-800 via-teal-800 to-slate-900 text-white pt-8 pb-16 px-6 md:px-8 shadow-md">
            <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <div class="inline-flex items-center gap-2 bg-emerald-500/20 border border-emerald-400/30 text-emerald-200 text-[11px] font-medium px-3 py-1 rounded-full mb-3 backdrop-blur-md">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Sistem Data Terintegrasi</span>
                    </div>
                    <h2 class="text-2xl md:text-3xl font-bold tracking-tight">Dashboard Spreadsheet Wilayah</h2>
                    <p class="text-xs md:text-sm text-emerald-100/80 mt-1">Sistem Pemantauan Data Laporan, Kelurahan & Rekapitulasi Digital</p>
                </div>

                <button onclick="fetchSheetData()" id="btn-refresh" 
                        class="bg-white/10 hover:bg-white/20 active:scale-95 border border-white/20 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition flex items-center gap-2 backdrop-blur-md cursor-pointer shadow-sm">
                    <i id="refresh-icon" class="fa-solid fa-arrows-rotate"></i>
                    <span id="btn-text">Sinkronkan Data</span>
                </button>
            </div>
        </header>

        <!-- MAIN WORKSPACE -->
        <main class="flex-1 overflow-y-auto px-4 md:px-8 -mt-10 pb-12 custom-scrollbar">
            <div class="max-w-7xl mx-auto space-y-6">

                <!-- STAT CARDS -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200/80 flex items-center gap-4">
                        <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-lg shrink-0">
                            <i class="fa-solid fa-table-cells"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Sheet Aktif</p>
                            <h4 id="stat-sheet-name" class="text-sm font-bold text-slate-800 truncate">Loading...</h4>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200/80 flex items-center gap-4">
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-lg shrink-0">
                            <i class="fa-solid fa-list-check"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Baris</p>
                            <h4 id="stat-total-rows" class="text-base font-bold text-slate-800">0 Baris</h4>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200/80 flex items-center gap-4">
                        <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center text-lg shrink-0">
                            <i class="fa-solid fa-columns"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jumlah Kolom</p>
                            <h4 id="stat-total-cols" class="text-base font-bold text-slate-800">0 Kolom</h4>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200/80 flex items-center gap-4">
                        <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center text-lg shrink-0">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Update Terakhir</p>
                            <h4 id="stat-last-update" class="text-xs font-bold text-slate-800">Belum dimuat</h4>
                        </div>
                    </div>
                </div>

                <!-- CONTROL BAR (SEARCH & ADVANCE FILTER MULTI-KOLOM) -->
                <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200/80 space-y-3">
                    <div class="flex flex-col lg:flex-row justify-between items-center gap-4">
                        
                        <!-- Search Input -->
                        <div class="relative w-full lg:w-72">
                            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-xs text-slate-400"></i>
                            <input type="text" id="search-input" oninput="handleSearch()" placeholder="Cari isi data..." 
                                   class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-4 py-2 text-xs font-medium text-slate-700 outline-none focus:border-emerald-600 focus:bg-white transition">
                        </div>

                        <!-- ADVANCE FILTER AREA (FITUR BARU) -->
                        <div class="flex flex-wrap items-center gap-2 w-full lg:w-auto">
                            <span class="text-xs font-bold text-slate-500 flex items-center gap-1">
                                <i class="fa-solid fa-filter text-emerald-600"></i> Filter Spesifik:
                            </span>
                            
                            <!-- Pilih Kolom -->
                            <select id="advance-filter-col" onchange="handleFilterColChange()" class="bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 rounded-xl px-3 py-2 outline-none focus:border-emerald-600 cursor-pointer">
                                <option value="">-- Pilih Kolom --</option>
                            </select>

                            <!-- Pilih Nilai Unik -->
                            <select id="advance-filter-val" onchange="handleFilterValChange()" disabled class="bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 rounded-xl px-3 py-2 outline-none focus:border-emerald-600 cursor-pointer disabled:opacity-50">
                                <option value="">-- Semua Nilai --</option>
                            </select>

                            <!-- Reset Filter Button -->
                            <button onclick="resetAdvanceFilter()" class="bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold px-3 py-2 rounded-xl transition cursor-pointer" title="Reset Filter">
                                <i class="fa-solid fa-rotate-left"></i>
                            </button>
                        </div>

                        <!-- Limit & Export -->
                        <div class="flex items-center gap-3 w-full lg:w-auto justify-end">
                            <div class="flex items-center gap-2 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200">
                                <span class="text-xs text-slate-500 font-semibold">Tampilkan:</span>
                                <select id="row-limit-select" onchange="handleSelectLimit()" class="bg-transparent text-xs font-bold text-slate-700 outline-none cursor-pointer">
                                    <option value="5">5 Baris</option>
                                    <option value="10" selected>10 Baris</option>
                                    <option value="25">25 Baris</option>
                                    <option value="50">50 Baris</option>
                                    <option value="all">Semua Data</option>
                                    <option value="custom">Custom...</option>
                                </select>

                                <input type="number" id="row-limit-input" min="1" placeholder="Jml" oninput="changeLimit()" 
                                       class="hidden w-16 bg-white border border-slate-300 rounded-lg px-2 py-0.5 text-xs font-bold text-slate-800 outline-none focus:border-emerald-600">
                            </div>

                            <button onclick="exportToCSV()" class="bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 text-xs font-semibold px-3.5 py-2 rounded-xl transition flex items-center gap-2 cursor-pointer">
                                <i class="fa-solid fa-download"></i>
                                <span>Export CSV</span>
                            </button>
                        </div>

                    </div>
                </div>

                <div id="error-container" class="hidden p-4 bg-red-50 text-red-700 text-xs rounded-2xl border border-red-200"></div>

                <!-- MAIN DATA GRID & SIDEBAR GRAPH -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    <!-- TABEL KECAMATAN -->
                    <div class="lg:col-span-2 space-y-4">
                        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80">
                            
                            <!-- Header Table Info -->
                            <div class="flex justify-between items-center mb-4 pb-3 border-b border-slate-100">
                                <div class="flex items-center gap-2">
                                    <div class="w-2.5 h-2.5 rounded-full bg-emerald-500"></div>
                                    <h3 class="font-bold text-slate-800 text-sm">Tabel Informasi Google Sheet</h3>
                                </div>
                                <span class="bg-slate-100 text-slate-600 text-[11px] font-semibold px-3 py-1 rounded-full">
                                    Menampilkan <span id="start-index">0</span> - <span id="end-index">0</span> dari <span id="total-rows">0</span> Data
                                </span>
                            </div>

                            <!-- TABLE WRAPPER -->
                            <div class="overflow-x-auto custom-scrollbar border border-slate-200 rounded-xl shadow-xs max-h-[620px]">
                                <table class="w-full text-left border-collapse min-w-max">
                                    <thead>
                                        <tr id="table-header">
                                            <th class="px-5 py-3.5 bg-slate-50 text-slate-500 text-[11px] uppercase tracking-wider font-semibold">Memuat Header...</th>
                                        </tr>
                                    </thead>
                                    <tbody id="table-body" class="divide-y divide-slate-100 text-xs text-slate-700">
                                        <tr>
                                            <td class="px-5 py-12 text-center text-slate-400">
                                                <i class="fa-solid fa-circle-notch fa-spin text-xl text-emerald-600 mb-2"></i>
                                                <p class="font-medium text-xs">Sedang mengambil & menyusun data...</p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- PAGINATION BAR -->
                            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-5 pt-4 border-t border-slate-100">
                                <p class="text-[11px] text-slate-400">Tips: Klik nama judul kolom untuk mengurutkan data (A-Z / 1-9)</p>
                                
                                <div class="flex items-center gap-1.5">
                                    <button onclick="goToPage(1)" id="btn-first" class="w-8 h-8 rounded-lg border border-slate-200 text-xs flex items-center justify-center text-slate-600 hover:bg-slate-50 disabled:opacity-30 cursor-pointer">&laquo;</button>
                                    <button onclick="prevPage()" id="btn-prev" class="w-8 h-8 rounded-lg border border-slate-200 text-xs flex items-center justify-center text-slate-600 hover:bg-slate-50 disabled:opacity-30 cursor-pointer">&lt;</button>
                                    
                                    <div id="page-numbers" class="flex items-center gap-1"></div>

                                    <button onclick="nextPage()" id="btn-next" class="w-8 h-8 rounded-lg border border-slate-200 text-xs flex items-center justify-center text-slate-600 hover:bg-slate-50 disabled:opacity-30 cursor-pointer">&gt;</button>
                                    <button onclick="goToLastPage()" id="btn-last" class="w-8 h-8 rounded-lg border border-slate-200 text-xs flex items-center justify-center text-slate-600 hover:bg-slate-50 disabled:opacity-30 cursor-pointer">&raquo;</button>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- GRAFIK & ANALISIS DATA -->
                    <div class="space-y-6">
                        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80">
                            <h4 class="font-bold text-slate-800 text-xs mb-2 flex items-center gap-2">
                                <i class="fa-solid fa-chart-pie text-emerald-600"></i> Sumber Data Grafik
                            </h4>
                            <select id="column-picker" onchange="renderCharts()" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-semibold text-slate-700 outline-none cursor-pointer focus:border-emerald-600">
                                <option value="">Pilih Kolom...</option>
                            </select>
                        </div>

                        <!-- Bar Chart -->
                        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80">
                            <h4 class="font-bold text-slate-800 text-xs mb-3" id="bar-chart-title">Grafik Sebaran Data</h4>
                            <div class="h-48 relative">
                                <canvas id="barChart"></canvas>
                            </div>
                        </div>

                        <!-- Donut Chart -->
                        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80">
                            <h4 class="font-bold text-slate-800 text-xs mb-3" id="pie-chart-title">Proporsi Distribusi</h4>
                            <div class="h-48 relative flex justify-center">
                                <canvas id="pieChart"></canvas>
                            </div>
                        </div>
                    </div>

                </div>

                <footer class="text-center pt-6 text-xs text-slate-400">
                    <p>Dashboard Laporan Kecamatan &copy; 2026</p>
                </footer>

            </div>
        </main>
    </div>

    <!-- JAVASCRIPT LOGIC -->
    <script>
        let currentSheetName = '{{ $activeSheetName ?? "" }}';
        let rawSheetData = { header: [], data: [], total: 0 };
        let currentPage = 1;
        let searchQuery = '';
        let filterColumn = '';
        let filterValue = '';
        let sortColumn = null;
        let sortDirection = 'asc';
        let autoRefreshInterval = null;

        let barChartInstance = null;
        let pieChartInstance = null;

        async function fetchSheetData() {
            const btnRefresh = document.getElementById('btn-refresh');
            const icon = document.getElementById('refresh-icon');
            const btnText = document.getElementById('btn-text');
            const errorContainer = document.getElementById('error-container');
            
            if (btnRefresh) btnRefresh.disabled = true;
            if (icon) icon.classList.add('fa-spin');
            if (btnText) btnText.innerText = 'Menyingkronkan...';
            
            try {
                const fetchUrl = `/api/sheet-data?sheet_name=${encodeURIComponent(currentSheetName)}&_nocache=${Date.now()}`;
                const response = await fetch(fetchUrl, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                });
                
                const result = await response.json();

                if (result.status === 'success') {
                    if (errorContainer) errorContainer.classList.add('hidden');
                    
                    rawSheetData = result;
                    currentSheetName = result.active_sheet;
                    
                    if (document.getElementById('stat-sheet-name')) document.getElementById('stat-sheet-name').innerText = result.active_sheet;
                    if (document.getElementById('stat-total-rows')) document.getElementById('stat-total-rows').innerText = `${result.total} Baris`;
                    if (document.getElementById('stat-total-cols')) document.getElementById('stat-total-cols').innerText = `${result.header.length} Kolom`;
                    if (document.getElementById('stat-last-update')) document.getElementById('stat-last-update').innerText = `${result.updated_at} WIB`;
                    
                    renderSidebarTabs(result.sheets, result.active_sheet);
                    updateColumnPicker(result.header);
                    setupAdvanceFilterColumns(result.header);
                    renderTable();
                    renderCharts();
                } else {
                    showError(result.message);
                }
            } catch (err) {
                showError('Gagal terhubung ke backend server Laravel.');
            } finally {
                if (btnRefresh) btnRefresh.disabled = false;
                if (icon) icon.classList.remove('fa-spin');
                if (btnText) btnText.innerText = 'Sinkronkan Data';
            }
        }

        // LOGIKA PENYARINGAN DATA (TERMASUK ADVANCE FILTER)
        function getProcessedData() {
            if (!rawSheetData.data) return [];
            let filtered = [...rawSheetData.data];

            // 1. Filter Pencarian Global (Search Input)
            if (searchQuery.trim() !== '') {
                const q = searchQuery.toLowerCase();
                filtered = filtered.filter(row => {
                    return Object.values(row).some(val => String(val || '').toLowerCase().includes(q));
                });
            }

            // 2. Filter Spesifik Kolom & Nilai (Advance Filter)
            if (filterColumn && filterValue) {
                filtered = filtered.filter(row => {
                    const cellVal = row[filterColumn] !== undefined && row[filterColumn] !== null ? String(row[filterColumn]).trim() : '';
                    return cellVal === filterValue;
                });
            }

            // 3. Sorting Data
            if (sortColumn) {
                filtered.sort((a, b) => {
                    let valA = a[sortColumn] ?? '';
                    let valB = b[sortColumn] ?? '';

                    if (!isNaN(valA) && !isNaN(valB) && valA !== '' && valB !== '') {
                        valA = Number(valA);
                        valB = Number(valB);
                    } else {
                        valA = String(valA).toLowerCase();
                        valB = String(valB).toLowerCase();
                    }

                    if (valA < valB) return sortDirection === 'asc' ? -1 : 1;
                    if (valA > valB) return sortDirection === 'asc' ? 1 : -1;
                    return 0;
                });
            }

            return filtered;
        }

        // SETUP DAN MANAJEMEN ADVANCE FILTER
        function setupAdvanceFilterColumns(headers) {
            const filterColSelect = document.getElementById('advance-filter-col');
            if (!filterColSelect || !headers) return;

            let html = '<option value="">-- Pilih Kolom --</option>';
            headers.forEach(h => {
                html += `<option value="${h}" ${filterColumn === h ? 'selected' : ''}>${h}</option>`;
            });
            filterColSelect.innerHTML = html;

            if (filterColumn) {
                handleFilterColChange();
            }
        }

        function handleFilterColChange() {
            filterColumn = document.getElementById('advance-filter-col').value;
            const filterValSelect = document.getElementById('advance-filter-val');
            filterValue = '';

            if (!filterColumn) {
                filterValSelect.innerHTML = '<option value="">-- Semua Nilai --</option>';
                filterValSelect.disabled = true;
                currentPage = 1;
                renderTable();
                return;
            }

            // Ambil Seluruh Nilai Unik dari Kolom yang Dipilih
            const uniqueValues = new Set();
            rawSheetData.data.forEach(row => {
                const val = row[filterColumn] !== undefined && row[filterColumn] !== null ? String(row[filterColumn]).trim() : '';
                if (val !== '') uniqueValues.add(val);
            });

            let html = '<option value="">-- Semua Nilai --</option>';
            Array.from(uniqueValues).sort().forEach(v => {
                html += `<option value="${v}">${v}</option>`;
            });

            filterValSelect.innerHTML = html;
            filterValSelect.disabled = false;
            currentPage = 1;
            renderTable();
        }

        function handleFilterValChange() {
            filterValue = document.getElementById('advance-filter-val').value;
            currentPage = 1;
            renderTable();
        }

        function resetAdvanceFilter() {
            filterColumn = '';
            filterValue = '';
            document.getElementById('advance-filter-col').value = '';
            const valSelect = document.getElementById('advance-filter-val');
            valSelect.innerHTML = '<option value="">-- Semua Nilai --</option>';
            valSelect.disabled = true;
            currentPage = 1;
            renderTable();
        }

        function renderTable() {
            const limitVal = getActiveRowLimit();
            const headerRow = document.getElementById('table-header');
            const bodyContainer = document.getElementById('table-body');

            const processedData = getProcessedData();
            const totalRows = processedData.length;

            if (totalRows === 0) {
                bodyContainer.innerHTML = `
                    <tr>
                        <td colspan="100%" class="px-5 py-12 text-center text-slate-400 bg-slate-50/50">
                            <i class="fa-regular fa-folder-open text-3xl mb-2 text-slate-300"></i>
                            <p class="font-semibold text-xs text-slate-500">Tidak ada data yang cocok dengan filter</p>
                        </td>
                    </tr>`;
                updatePaginationUI(0, 0, 0, 1);
                return;
            }

            let pageSize = limitVal === 'all' ? totalRows : parseInt(limitVal);
            let totalPages = Math.ceil(totalRows / pageSize) || 1;

            if (currentPage > totalPages) currentPage = totalPages;
            if (currentPage < 1) currentPage = 1;

            const startIndex = (currentPage - 1) * pageSize;
            const endIndex = limitVal === 'all' ? totalRows : Math.min(startIndex + pageSize, totalRows);
            const pageData = processedData.slice(startIndex, endIndex);

            // 1. STICKY HEADER
            headerRow.innerHTML = (rawSheetData.header || []).map(col => {
                let sortIcon = '<i class="fa-solid fa-sort text-slate-300 opacity-0 group-hover:opacity-100 transition"></i>';
                if (sortColumn === col) {
                    sortIcon = sortDirection === 'asc' 
                        ? '<i class="fa-solid fa-arrow-up-short-wide text-emerald-600"></i>' 
                        : '<i class="fa-solid fa-arrow-down-wide-short text-emerald-600"></i>';
                }

                return `
                    <th onclick="handleSort('${col}')" 
                        class="px-5 py-3.5 font-bold text-[11px] text-slate-600 uppercase tracking-wider cursor-pointer hover:bg-slate-100 transition select-none group sticky top-0 bg-slate-50 border-b border-slate-200">
                        <div class="flex items-center justify-between gap-3 min-w-[120px]">
                            <span>${col}</span>
                            ${sortIcon}
                        </div>
                    </th>
                `;
            }).join('');

            // 2. RENDER ROW
            bodyContainer.innerHTML = pageData.map((row, index) => {
                const rowBg = index % 2 === 0 ? 'bg-white' : 'bg-slate-50/60';

                return `
                    <tr class="${rowBg} hover:bg-emerald-50/60 transition-colors border-b border-slate-100 text-xs">
                        ${rawSheetData.header.map(col => {
                            let rawVal = row[col] !== undefined && row[col] !== null ? row[col].toString().trim() : '';
                            let displayVal = rawVal;
                            let cellClass = "px-5 py-3.5 align-middle text-slate-700 font-medium";

                            if (!rawVal || rawVal === '-') {
                                displayVal = '<span class="text-slate-300 font-normal select-none">-</span>';
                            } 
                            else if (!isNaN(rawVal) && rawVal.length > 3 && !rawVal.startsWith('0')) {
                                displayVal = Number(rawVal).toLocaleString('id-ID');
                                cellClass += " font-mono-data text-right text-slate-900 font-semibold";
                            }
                            else if (!isNaN(rawVal)) {
                                cellClass += " font-mono-data text-slate-800";
                            }
                            else {
                                let lower = rawVal.toLowerCase();
                                if (['aktif', 'active', 'terverifikasi', 'selesai', 'lunas', 'ada', 'setuju'].includes(lower)) {
                                    displayVal = `<span class="bg-emerald-100/90 text-emerald-800 border border-emerald-200 px-2.5 py-1 rounded-full text-[10px] font-bold inline-flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>${rawVal}</span>`;
                                } else if (['pending', 'proses', 'tidak', 'belum', 'verifikasi'].includes(lower)) {
                                    displayVal = `<span class="bg-amber-100/90 text-amber-800 border border-amber-200 px-2.5 py-1 rounded-full text-[10px] font-bold inline-flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>${rawVal}</span>`;
                                } else if (['ditolak', 'batal', 'gagal', 'drop', 'nonaktif'].includes(lower)) {
                                    displayVal = `<span class="bg-rose-100/90 text-rose-800 border border-rose-200 px-2.5 py-1 rounded-full text-[10px] font-bold inline-flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>${rawVal}</span>`;
                                }
                            }

                            return `<td class="${cellClass}">${displayVal}</td>`;
                        }).join('')}
                    </tr>
                `;
            }).join('');

            updatePaginationUI(startIndex + 1, endIndex, totalRows, totalPages);
        }

        function handleSearch() {
            searchQuery = document.getElementById('search-input').value;
            currentPage = 1;
            renderTable();
        }

        function handleSort(col) {
            if (sortColumn === col) {
                sortDirection = sortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                sortColumn = col;
                sortDirection = 'asc';
            }
            renderTable();
        }

        function exportToCSV() {
            const dataToExport = getProcessedData();
            if (!dataToExport || dataToExport.length === 0) {
                alert('Data tidak tersedia!');
                return;
            }

            const headers = rawSheetData.header;
            let csvContent = "data:text/csv;charset=utf-8,";
            csvContent += headers.map(h => `"${h}"`).join(",") + "\n";

            dataToExport.forEach(row => {
                const rowValues = headers.map(h => `"${(row[h] || '').toString().replace(/"/g, '""')}"`);
                csvContent += rowValues.join(",") + "\n";
            });

            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", `Data_${currentSheetName || 'Sheet'}.csv`);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        function toggleAutoRefresh() {
            const isChecked = document.getElementById('auto-refresh-toggle').checked;
            if (isChecked) {
                autoRefreshInterval = setInterval(() => { fetchSheetData(); }, 30000);
            } else {
                if (autoRefreshInterval) clearInterval(autoRefreshInterval);
            }
        }

        function handleSelectLimit() {
            const selectVal = document.getElementById('row-limit-select').value;
            const customInput = document.getElementById('row-limit-input');

            if (selectVal === 'custom') {
                customInput.classList.remove('hidden');
                customInput.focus();
            } else {
                customInput.classList.add('hidden');
                changeLimit();
            }
        }

        function getActiveRowLimit() {
            const selectVal = document.getElementById('row-limit-select').value;
            if (selectVal === 'custom') {
                const inputVal = parseInt(document.getElementById('row-limit-input').value);
                return (inputVal && inputVal > 0) ? inputVal : 10;
            }
            return selectVal;
        }

        function updatePaginationUI(start, end, total, totalPages) {
            document.getElementById('start-index').innerText = total === 0 ? 0 : start;
            document.getElementById('end-index').innerText = end;
            document.getElementById('total-rows').innerText = total;

            document.getElementById('btn-first').disabled = currentPage <= 1;
            document.getElementById('btn-prev').disabled = currentPage <= 1;
            document.getElementById('btn-next').disabled = currentPage >= totalPages || totalPages === 0;
            document.getElementById('btn-last').disabled = currentPage >= totalPages || totalPages === 0;

            const pageNumbersContainer = document.getElementById('page-numbers');
            pageNumbersContainer.innerHTML = '';

            for (let i = 1; i <= totalPages; i++) {
                if (i <= 5) {
                    const activeClass = i === currentPage 
                        ? 'bg-emerald-700 text-white font-bold shadow-xs' 
                        : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200';
                    
                    pageNumbersContainer.innerHTML += `
                        <button onclick="goToPage(${i})" class="w-8 h-8 rounded-lg text-xs transition ${activeClass} cursor-pointer">
                            ${i}
                        </button>
                    `;
                }
            }
        }

        function renderSidebarTabs(sheets, activeSheet) {
            const sidebarContainer = document.getElementById('sidebar-tabs');
            if (!sidebarContainer || !sheets) return;

            sidebarContainer.innerHTML = sheets.map(sheet => {
                const isActive = sheet === activeSheet;
                const activeClass = isActive 
                    ? 'bg-emerald-50 text-emerald-800 font-bold border-r-4 border-emerald-600' 
                    : 'text-slate-600 hover:bg-slate-50 font-medium';

                return `
                    <button onclick="changeTab('${sheet}')" 
                            class="w-full text-left px-3 py-2.5 rounded-xl text-xs transition flex items-center justify-between cursor-pointer ${activeClass}">
                        <span class="truncate">${sheet}</span>
                        ${isActive ? '<i class="fa-solid fa-angle-right text-xs"></i>' : ''}
                    </button>
                `;
            }).join('');
        }

        function updateColumnPicker(headers) {
            const picker = document.getElementById('column-picker');
            if (!picker || !headers) return;
            picker.innerHTML = headers.map(h => `<option value="${h}">${h}</option>`).join('');
        }

        function renderCharts() {
            if (!rawSheetData.data || rawSheetData.data.length === 0 || !rawSheetData.header.length) return;

            const selectedCol = document.getElementById('column-picker').value || rawSheetData.header[0];
            document.getElementById('bar-chart-title').innerText = `Sebaran ${selectedCol}`;
            document.getElementById('pie-chart-title').innerText = `Proporsi ${selectedCol}`;

            const counts = {};
            rawSheetData.data.forEach(row => {
                const val = row[selectedCol] || 'Lainnya';
                counts[val] = (counts[val] || 0) + 1;
            });

            const labels = Object.keys(counts).slice(0, 6);
            const dataValues = Object.values(counts).slice(0, 6);

            if (barChartInstance) barChartInstance.destroy();
            if (pieChartInstance) pieChartInstance.destroy();

            const ctxBar = document.getElementById('barChart').getContext('2d');
            barChartInstance = new Chart(ctxBar, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        data: dataValues,
                        backgroundColor: ['#047857', '#10b981', '#3b82f6', '#f59e0b', '#8b5cf6', '#ec4899'],
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            });

            const ctxPie = document.getElementById('pieChart').getContext('2d');
            pieChartInstance = new Chart(ctxPie, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: dataValues,
                        backgroundColor: ['#047857', '#10b981', '#06b6d4', '#3b82f6', '#f59e0b', '#f43f5e']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } } }
                }
            });
        }

        function nextPage() { currentPage++; renderTable(); }
        function prevPage() { currentPage--; renderTable(); }
        function goToPage(p) { currentPage = p; renderTable(); }
        function goToLastPage() { 
            const processedData = getProcessedData();
            const pageSize = getActiveRowLimit() === 'all' ? processedData.length : parseInt(getActiveRowLimit());
            currentPage = Math.ceil(processedData.length / pageSize) || 1; 
            renderTable(); 
        }
        function changeLimit() { currentPage = 1; renderTable(); }
        
        function changeTab(sheet) { 
            if (currentSheetName === sheet) return;
            currentSheetName = sheet; 
            searchQuery = '';
            resetAdvanceFilter();
            const searchInput = document.getElementById('search-input');
            if (searchInput) searchInput.value = '';
            currentPage = 1;
            fetchSheetData(); 
        }

        function showError(msg) {
            const errorContainer = document.getElementById('error-container');
            if (errorContainer) {
                errorContainer.classList.remove('hidden');
                errorContainer.innerText = msg;
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            fetchSheetData();
        });
    </script>
</body>
</html>