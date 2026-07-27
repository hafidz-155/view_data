<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- JUDUL TAB BROWSER -->
    <title>Dashboard Data Online Kantor Kecamatan</title>
    
    <!-- FAVICON LOGO KECAMATAN / PEMKAB -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-kecamatan.png') }}">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                            950: '#022c22',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .custom-scrollbar::-webkit-scrollbar { height: 6px; width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .dark .custom-scrollbar::-webkit-scrollbar-track { background: #0f172a; }
        .dark .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; }

        /* STYLING TABEL TERPERBAIKI (OPSI 3 + HOVER & BORDER) */
        .custom-table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
        }

        /* Header Tabel */
        .custom-table th {
            background-color: #065f46 !important;
            color: #ffffff !important;
            font-weight: 700;
            font-size: 0.725rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            padding: 12px 16px;
            border: none;
            white-space: nowrap;
        }

        .custom-table tr.filter-row th {
            background-color: #047857 !important;
            padding: 8px 12px;
            border-bottom: 2px solid #064e3b;
        }

        .custom-table tr.filter-row input {
            width: 100%;
            background-color: rgba(255, 255, 255, 0.95);
            border: 1px solid #a7f3d0;
            border-radius: 6px;
            padding: 6px 10px;
            font-size: 0.75rem;
            color: #064e3b;
            outline: none;
            font-weight: 500;
            transition: all 0.2s;
        }

        .custom-table tr.filter-row input::placeholder {
            color: #059669;
            opacity: 0.7;
        }

        .custom-table tr.filter-row input:focus {
            background-color: #ffffff;
            border-color: #34d399;
            box-shadow: 0 0 0 2px rgba(52, 211, 153, 0.3);
        }

        /* Isi Sel Tabel */
        .custom-table tbody tr {
            transition: background-color 0.15s ease-in-out;
            border-bottom: 1px solid #e2e8f0; /* Garis penyekat horizontal yang jelas */
        }

        .dark .custom-table tbody tr {
            border-bottom: 1px solid #334155;
        }

        /* Efek Hover Baris Soft Emerald */
        .custom-table tbody tr:hover {
            background-color: #f0fdf4 !important; /* Hijau pastel lembut */
        }

        .dark .custom-table tbody tr:hover {
            background-color: #064e3b33 !important;
        }

        .custom-table tbody tr td {
            padding: 14px 16px; /* Padding ditingkatkan agar lega */
            vertical-align: top; /* Teks sejajar di atas saat narasi panjang */
            color: #334155;
            font-size: 0.8125rem;
            line-height: 1.6; /* Line-height direnggangkan untuk teks paragraf */
        }

        .dark .custom-table tbody tr td {
            color: #cbd5e1;
        }

        /* Penyelarasan Alignment Kolom */
        .custom-table tbody tr td:nth-child(1),
        .custom-table tbody tr td:nth-child(2) {
            text-align: center; /* Kolom TANDA & NO dibuat Rata Tengah */
            font-weight: 600;
        }

        .custom-table tbody tr td:nth-child(3),
        .custom-table tbody tr td:nth-child(4) {
            white-space: nowrap; /* Tanggal & No SK tidak terpotong sembarangan */
            font-weight: 500;
        }

        @keyframes targetHighlight {
            0% { 
                background-color: #fef08a !important; 
                box-shadow: inset 0 0 0 2px #eab308;
            }
            100% { 
                background-color: #fef9c3 !important;
                box-shadow: inset 0 0 0 2px #f59e0b;
            }
        }

        .row-selected-active {
            animation: targetHighlight 2.5s ease-in-out infinite alternate;
            border-left: 5px solid #d97706 !important;
        }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-100 flex min-h-screen antialiased transition-colors duration-200">

    <!-- BACKDROP MOBILE SIDEBAR -->
    <div id="sidebar-backdrop" onclick="toggleMobileSidebar()" class="fixed inset-0 bg-slate-900/60 z-30 hidden lg:hidden backdrop-blur-xs transition-opacity duration-300 opacity-0"></div>

    <!-- SIDEBAR KIRI -->
    <aside id="main-sidebar" class="fixed lg:static inset-y-0 left-0 -translate-x-full lg:translate-x-0 w-64 bg-white dark:bg-slate-800 border-r border-slate-200/80 dark:border-slate-700/80 flex flex-col justify-between shrink-0 shadow-xl lg:shadow-xs z-40 transition-transform duration-300">
        <div>
            <!-- Header Brand & Dropdown Sheet -->
            <div class="p-4 border-b border-slate-100 dark:border-slate-700/50 bg-gradient-to-br from-emerald-800 to-teal-900 text-white space-y-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="bg-white/10 p-2 rounded-xl text-emerald-300 backdrop-blur-md border border-white/10">
                            <i class="fa-solid fa-building-flag text-lg"></i>
                        </div>
                        <div>
                            <h1 class="font-bold text-sm tracking-tight text-white">Data Kecamatan</h1>
                            <p class="text-[10px] text-emerald-200/80 font-medium tracking-wide uppercase">Portal Data Terpadu</p>
                        </div>
                    </div>
                    <!-- Close button di mobile -->
                    <button onclick="toggleMobileSidebar()" class="lg:hidden text-emerald-200 hover:text-white text-lg p-1">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="pt-1">
                    <label class="block text-[10px] text-emerald-200/90 font-bold uppercase tracking-wider mb-1 flex items-center gap-1.5">
                        <i class="fa-solid fa-layer-group text-[10px]"></i> Pilih Data Sheet:
                    </label>
                    <select id="sidebar-sheet-dropdown" onchange="changeTab(this.value)" 
                            class="w-full bg-emerald-950/60 dark:bg-slate-900 border border-emerald-500/30 dark:border-slate-700 text-white text-xs font-semibold rounded-xl px-3 py-2 outline-none cursor-pointer focus:border-emerald-400 transition">
                        @forelse($sheets as $s)
                            <option value="{{ $s->gid }}" class="bg-slate-800 text-white">📊 {{ $s->name }}</option>
                        @empty
                            <option value="" class="bg-slate-800 text-white">Belum Ada Sheet</option>
                        @endforelse
                    </select>
                </div>
            </div>

            <!-- Navigasi Mode Tampilan -->
            <nav class="p-3 space-y-4">
                <div>
                    <div class="px-3 text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-2">Mode Tampilan</div>
                    <div class="space-y-1">
                        <!-- 1. Ringkasan (Semua) -->
                        <button id="btn-view-all" onclick="switchView('all')" 
                                class="view-mode-btn w-full flex items-center justify-start gap-3 px-3 py-2 text-xs font-semibold rounded-xl transition cursor-pointer bg-emerald-50/80 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border border-emerald-200/60 dark:border-emerald-800/50">
                            <i class="fa-solid fa-border-all text-sm w-5 text-center shrink-0"></i>
                            <span class="truncate">Ringkasan (Semua)</span>
                        </button>
                        
                        <!-- 2. Tabel Laporan -->
                        <button id="btn-view-table" onclick="switchView('table')" 
                                class="view-mode-btn w-full flex items-center justify-start gap-3 px-3 py-2 text-xs font-semibold rounded-xl transition cursor-pointer text-slate-600 dark:text-slate-300 hover:bg-slate-100/80 dark:hover:bg-slate-700/50">
                            <i class="fa-solid fa-table-list text-sm w-5 text-center shrink-0"></i>
                            <span class="truncate">Tabel Laporan</span>
                        </button>

                        <!-- 3. Surat Ditandai -->
                        <button id="btn-view-marked" onclick="switchView('marked')" 
                                class="view-mode-btn w-full flex items-center justify-between px-3 py-2 text-xs font-semibold rounded-xl transition cursor-pointer text-slate-600 dark:text-slate-300 hover:bg-slate-100/80 dark:hover:bg-slate-700/50">
                            <div class="flex items-center gap-3 min-w-0">
                                <i class="fa-solid fa-bookmark text-amber-500 text-sm w-5 text-center shrink-0"></i>
                                <span class="truncate">Surat Ditandai</span>
                            </div>
                            <span id="marked-badge" class="bg-amber-100 text-amber-700 dark:bg-amber-950 dark:text-amber-400 text-[10px] font-bold px-2 py-0.5 rounded-full shrink-0">0</span>
                        </button>
                        
                        <!-- 4. Grafik Analisis -->
                        <button id="btn-view-chart" onclick="switchView('chart')" 
                                class="view-mode-btn w-full flex items-center justify-start gap-3 px-3 py-2 text-xs font-semibold rounded-xl transition cursor-pointer text-slate-600 dark:text-slate-300 hover:bg-slate-100/80 dark:hover:bg-slate-700/50">
                            <i class="fa-solid fa-chart-column text-sm w-5 text-center shrink-0"></i>
                            <span class="truncate">Grafik Analisis</span>
                        </button>
                    </div>
                </div>

                <div class="border-t border-slate-100 dark:border-slate-700/60 pt-3 space-y-1">
                    <div class="px-3 text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-1">Pengaturan UI</div>
                    
                    <button onclick="toggleAutoUpdate()" class="w-full flex items-center justify-between px-3 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100/80 dark:hover:bg-slate-700/50 rounded-xl transition cursor-pointer">
                        <span class="flex items-center gap-3">
                            <i id="autoupdate-icon" class="fa-solid fa-rotate text-emerald-600 text-sm w-5 text-center"></i> Auto-Update
                        </span>
                        <span id="autoupdate-status" class="text-[10px] bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-400 font-bold px-2 py-0.5 rounded-full">ON</span>
                    </button>

                    <button onclick="toggleDarkMode()" class="w-full flex items-center justify-between px-3 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100/80 dark:hover:bg-slate-700/50 rounded-xl transition cursor-pointer">
                        <span class="flex items-center gap-3">
                            <i id="theme-icon" class="fa-solid fa-moon text-sm w-5 text-center"></i> Mode Gelap
                        </span>
                        <span id="theme-status" class="text-[10px] bg-slate-200 dark:bg-slate-700 px-2 py-0.5 rounded-full">OFF</span>
                    </button>

                    <button onclick="toggleFullscreen()" class="w-full flex items-center justify-between px-3 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100/80 dark:hover:bg-slate-700/50 rounded-xl transition cursor-pointer">
                        <span class="flex items-center gap-3">
                            <i class="fa-solid fa-expand text-sm w-5 text-center"></i> Layar Penuh
                        </span>
                        <i class="fa-solid fa-up-right-and-down-left-from-center text-[10px] text-slate-400"></i>
                    </button>
                </div>
            </nav>
        </div>

        <!-- FOOTER SIDEBAR -->
        <div class="p-3 border-t border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-800/50 flex justify-between items-center">
            <div class="flex items-center gap-2 text-slate-400 text-[11px] font-medium">
                <i class="fa-solid fa-circle-check text-emerald-600"></i>
                <span>Data Live Google Sheet</span>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

        <!-- HEADER BANNER -->
        <header id="main-header" class="bg-gradient-to-r from-emerald-800 via-teal-800 to-slate-900 text-white pt-6 pb-14 px-4 sm:px-6 md:px-8 shadow-sm transition-all">
            <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                
                <div class="flex items-start gap-3 w-full md:w-auto">
                    <!-- HAMBURGER BUTTON -->
                    <button onclick="toggleMobileSidebar()" class="lg:hidden mt-0.5 bg-white/10 hover:bg-white/20 text-white p-2.5 rounded-xl border border-white/20 active:scale-95 transition shrink-0" title="Buka Menu">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>

                    <div>
                        <div class="inline-flex items-center gap-2 bg-white/10 border border-white/15 text-emerald-100 text-[11px] font-medium px-3 py-1 rounded-full mb-2 backdrop-blur-md">
                            <span id="sync-dot" class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span id="sync-text">Sistem Data Terintegrasi (Auto-Sync Aktif)</span>
                        </div>
                        <h2 class="text-xl sm:text-2xl md:text-3xl font-bold tracking-tight text-white">Dashboard Spreadsheet Wilayah</h2>
                        <p class="text-xs sm:text-sm text-emerald-100/80 mt-0.5">Sistem Pemantauan Data Laporan, Kelurahan & Rekapitulasi Digital</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 w-full md:w-auto justify-end">
                    <button onclick="fetchSheetData()" id="btn-refresh" 
                            class="w-full md:w-auto justify-center bg-white/10 hover:bg-white/20 active:scale-95 border border-white/20 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition flex items-center gap-2 backdrop-blur-md cursor-pointer shadow-xs">
                        <i id="refresh-icon" class="fa-solid fa-arrows-rotate"></i>
                        <span id="btn-text">Sinkronkan Data</span>
                    </button>
                </div>
            </div>
        </header>

        <!-- MAIN WORKSPACE -->
        <main class="flex-1 overflow-y-auto px-3 sm:px-6 md:px-8 -mt-8 pb-12 custom-scrollbar">
            <div class="max-w-7xl mx-auto space-y-5">

                <!-- STAT CARDS -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                    <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 shadow-xs border border-slate-200/70 dark:border-slate-700/70 flex items-center gap-4 transition hover:shadow-md">
                        <div class="w-11 h-11 bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 rounded-xl flex items-center justify-center text-lg shrink-0 border border-emerald-100 dark:border-emerald-900/40">
                            <i class="fa-solid fa-table-cells"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Sheet Aktif</p>
                            <h4 id="stat-sheet-name" class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate mt-0.5">Loading...</h4>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 shadow-xs border border-slate-200/70 dark:border-slate-700/70 flex items-center gap-4 transition hover:shadow-md">
                        <div class="w-11 h-11 bg-teal-50 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400 rounded-xl flex items-center justify-center text-lg shrink-0 border border-teal-100 dark:border-teal-900/40">
                            <i class="fa-solid fa-list-check"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Baris</p>
                            <h4 id="stat-total-rows" class="text-sm font-bold text-slate-800 dark:text-slate-100 mt-0.5">0 Baris</h4>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 shadow-xs border border-slate-200/70 dark:border-slate-700/70 flex items-center gap-4 transition hover:shadow-md">
                        <div class="w-11 h-11 bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 rounded-xl flex items-center justify-center text-lg shrink-0 border border-amber-100 dark:border-amber-900/40">
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Ditandai (Sheet Ini)</p>
                            <h4 id="stat-marked-count" class="text-sm font-bold text-slate-800 dark:text-slate-100 mt-0.5">0 Surat</h4>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 shadow-xs border border-slate-200/70 dark:border-slate-700/70 flex items-center gap-4 transition hover:shadow-md">
                        <div class="w-11 h-11 bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 rounded-xl flex items-center justify-center text-lg shrink-0 border border-indigo-100 dark:border-indigo-900/40">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Update Terakhir</p>
                            <h4 id="stat-last-update" class="text-xs font-bold text-slate-800 dark:text-slate-100 mt-0.5">Belum dimuat</h4>
                        </div>
                    </div>
                </div>

                <!-- CONTROL BAR -->
                <div class="bg-white dark:bg-slate-800 p-3.5 rounded-2xl shadow-xs border border-slate-200/70 dark:border-slate-700/70">
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-3">
                        <div class="relative w-full sm:w-80">
                            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-xs text-slate-400"></i>
                            <input type="text" id="search-input" oninput="handleSearch()" placeholder="Cari isi data umum..." 
                                   class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl pl-9 pr-4 py-2 text-xs font-medium text-slate-700 dark:text-slate-200 outline-none focus:border-emerald-500 focus:bg-white dark:focus:bg-slate-900 transition">
                        </div>

                        <div class="flex items-center gap-3 w-full sm:w-auto justify-between sm:justify-end">
                            <div class="flex items-center gap-2 bg-slate-50 dark:bg-slate-900 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 w-full sm:w-auto justify-between">
                                <span class="text-[11px] text-slate-500 dark:text-slate-400 font-semibold">Tampilkan:</span>
                                <select id="row-limit-select" onchange="handleSelectLimit()" class="bg-transparent text-xs font-bold text-slate-700 dark:text-slate-200 outline-none cursor-pointer">
                                    <option value="6">6 Baris</option>
                                    <option value="12" selected>12 Baris</option>
                                    <option value="24">24 Baris</option>
                                    <option value="all">Semua Data</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="error-container" class="hidden p-4 bg-red-50 dark:bg-red-950 text-red-700 dark:text-red-300 text-xs rounded-2xl border border-red-200 dark:border-red-800"></div>

                <!-- MAIN DISPLAY CONTAINERS -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-5" id="main-view-grid">

                    <!-- 1. SECTION TABEL -->
                    <div class="lg:col-span-2 space-y-4" id="section-table">
                        <div class="bg-white dark:bg-slate-800 rounded-2xl p-3 sm:p-5 shadow-xs border border-slate-200/70 dark:border-slate-700/70">
                            <div class="flex justify-between items-center mb-4 pb-3 border-b border-slate-100 dark:border-slate-700/60">
                                <div class="flex items-center gap-2">
                                    <div class="w-2.5 h-2.5 rounded-full bg-emerald-500"></div>
                                    <h3 class="font-bold text-slate-800 dark:text-slate-100 text-xs sm:text-sm">Tabel Laporan Data</h3>
                                </div>
                                <span class="bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 text-[10px] sm:text-[11px] font-semibold px-2.5 py-1 rounded-full border border-slate-200/50 dark:border-slate-600/50">
                                    <span id="start-index">0</span> - <span id="end-index">0</span> dari <span id="total-rows">0</span>
                                </span>
                            </div>

                            <!-- WRAPPER SCROLL DENGAN STICKY HEADER -->
                            <div id="table-scroll-wrapper" class="overflow-x-auto overflow-y-auto custom-scrollbar border border-slate-200/80 dark:border-slate-700 rounded-xl max-h-[550px] relative">
                                <table class="w-full text-left custom-table">
                                    <thead id="table-head" class="sticky top-0 z-10">
                                        <tr id="table-header">
                                            <th class="px-4 py-3 font-bold text-[11px] text-white">Memuat Header...</th>
                                        </tr>
                                    </thead>
                                    <tbody id="table-body" class="divide-y divide-slate-100 dark:divide-slate-700/50 text-xs text-slate-700 dark:text-slate-300">
                                    </tbody>
                                </table>
                            </div>

                            <!-- PAGINATION -->
                            <div class="flex items-center justify-between gap-4 mt-4 pt-3 border-t border-slate-100 dark:border-slate-700/60">
                                <p class="text-[10px] sm:text-[11px] text-slate-400">Menampilkan data laporan</p>
                                <div class="flex items-center gap-1.5">
                                    <button onclick="prevPage()" id="btn-prev" class="w-8 h-8 rounded-lg border border-slate-200 dark:border-slate-700 text-xs flex items-center justify-center text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 cursor-pointer transition">&lt;</button>
                                    <div id="page-numbers" class="flex items-center gap-1"></div>
                                    <button onclick="nextPage()" id="btn-next" class="w-8 h-8 rounded-lg border border-slate-200 dark:border-slate-700 text-xs flex items-center justify-center text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 cursor-pointer transition">&gt;</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. SECTION GRAFIK ANALISIS -->
                    <div class="space-y-5" id="section-chart">
                        <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 shadow-xs border border-slate-200/70 dark:border-slate-700/70">
                            <h4 class="font-bold text-slate-800 dark:text-slate-100 text-xs mb-2 flex items-center gap-2">
                                <i class="fa-solid fa-chart-pie text-emerald-600"></i> Sumber Data Grafik
                            </h4>
                            <select id="column-picker" onchange="renderCharts()" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-3 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 outline-none cursor-pointer focus:border-emerald-500 transition">
                                <option value="">Pilih Kolom...</option>
                            </select>
                        </div>

                        <div id="charts-grid-wrapper" class="space-y-5">
                            <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 shadow-xs border border-slate-200/70 dark:border-slate-700/70">
                                <h4 class="font-bold text-slate-800 dark:text-slate-100 text-xs mb-3" id="bar-chart-title">Grafik Sebaran Data</h4>
                                <div class="h-52 relative"><canvas id="barChart"></canvas></div>
                            </div>

                            <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 shadow-xs border border-slate-200/70 dark:border-slate-700/70">
                                <h4 class="font-bold text-slate-800 dark:text-slate-100 text-xs mb-3" id="pie-chart-title">Proporsi Distribusi</h4>
                                <div class="h-52 relative flex justify-center"><canvas id="pieChart"></canvas></div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. SECTION SURAT DITANDAI -->
                    <div class="lg:col-span-3 hidden space-y-4" id="section-marked">
                        <div class="flex justify-between items-center bg-white dark:bg-slate-800 p-4 rounded-2xl border border-slate-200/70 dark:border-slate-700/70 shadow-xs">
                            <h3 class="font-bold text-slate-800 dark:text-slate-100 text-xs sm:text-sm flex items-center gap-2">
                                <i class="fa-solid fa-bookmark text-amber-500"></i> Daftar Surat Ditandai (<span id="marked-sheet-title">Sheet Aktif</span>)
                            </h3>
                            <button onclick="clearAllMarkedCurrentSheet()" class="text-xs text-red-500 hover:text-red-700 font-semibold cursor-pointer transition">
                                <i class="fa-solid fa-trash-can"></i> Hapus Tanda
                            </button>
                        </div>
                        <div id="marked-cards-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        </div>
                    </div>

                </div>

                <footer class="text-center pt-4 text-xs text-slate-400">
                    <p>Dashboard Laporan Kantor Kecamatan &copy; 2026</p>
                </footer>

            </div>
        </main>
    </div>

    <!-- JAVASCRIPT LOGIC -->
    <script>
        let currentSheetGid = document.getElementById('sidebar-sheet-dropdown')?.value || '';
        let rawSheetData = { header: [], data: [], total: 0 };
        let currentPage = 1;
        let searchQuery = '';
        let currentMode = 'all';
        let columnSearchFilters = {};

        let markedItems = JSON.parse(localStorage.getItem('marked_letters') || '[]');

        let barChartInstance = null;
        let pieChartInstance = null;

        let autoUpdateTimer = null;
        let isAutoUpdateActive = true;
        const AUTO_UPDATE_INTERVAL = 30000;

        // TOGGLE MOBILE SIDEBAR
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('main-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            
            const isHidden = sidebar.classList.contains('-translate-x-full');

            if (isHidden) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
                setTimeout(() => backdrop.classList.remove('opacity-0'), 10);
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('opacity-0');
                setTimeout(() => backdrop.classList.add('hidden'), 300);
            }
        }

        function cleanText(text) {
            if (text === null || text === undefined) return '';
            return String(text)
                .replace(/\u00a0/g, ' ')
                .trim();
        }

        function updateMarkedBadge() {
            const currentSheetMarked = markedItems.filter(id => id.startsWith(currentSheetGid + '_'));
            const count = currentSheetMarked.length;
            
            document.getElementById('marked-badge').innerText = count;
            document.getElementById('stat-marked-count').innerText = `${count} Surat`;
            localStorage.setItem('marked_letters', JSON.stringify(markedItems));
        }

        function toggleMarkItem(itemId, event) {
            if (event) event.stopPropagation();
            
            const idx = markedItems.indexOf(itemId);
            if (idx > -1) {
                markedItems.splice(idx, 1);
            } else {
                markedItems.push(itemId);
            }
            updateMarkedBadge();
            renderTable();
            if (currentMode === 'marked') renderMarkedView();
        }

        function clearAllMarkedCurrentSheet() {
            if (confirm('Yakin ingin menghapus semua tanda surat untuk sheet ini?')) {
                markedItems = markedItems.filter(id => !id.startsWith(currentSheetGid + '_'));
                updateMarkedBadge();
                renderTable();
                if (currentMode === 'marked') renderMarkedView();
            }
        }

        function goToTableItem(itemId) {
            switchView('table');
            
            searchQuery = '';
            const searchInput = document.getElementById('search-input');
            if (searchInput) searchInput.value = '';

            const limitSelect = document.getElementById('row-limit-select');
            if (limitSelect) limitSelect.value = 'all';

            currentPage = 1;
            renderTable();

            setTimeout(() => {
                document.querySelectorAll('.row-selected-active').forEach(el => el.classList.remove('row-selected-active'));

                const targetRow = document.getElementById(`row-${itemId}`);
                if (targetRow) {
                    targetRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    targetRow.classList.add('row-selected-active');

                    setTimeout(() => {
                        targetRow.classList.remove('row-selected-active');
                    }, 6000);
                }
            }, 300);
        }

        function startAutoUpdate() {
            if (autoUpdateTimer) clearInterval(autoUpdateTimer);
            if (!isAutoUpdateActive) return;
            autoUpdateTimer = setInterval(() => { fetchSheetData(true); }, AUTO_UPDATE_INTERVAL);
        }

        function stopAutoUpdate() {
            if (autoUpdateTimer) { clearInterval(autoUpdateTimer); autoUpdateTimer = null; }
        }

        function toggleAutoUpdate() {
            isAutoUpdateActive = !isAutoUpdateActive;
            const statusEl = document.getElementById('autoupdate-status');
            const iconEl = document.getElementById('autoupdate-icon');
            const syncDot = document.getElementById('sync-dot');
            const syncText = document.getElementById('sync-text');

            if (isAutoUpdateActive) {
                statusEl.innerText = 'ON';
                statusEl.className = 'text-[10px] bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-400 font-bold px-2 py-0.5 rounded-full';
                iconEl.className = 'fa-solid fa-rotate text-emerald-600 text-sm w-5 text-center';
                syncDot.className = 'w-2 h-2 rounded-full bg-emerald-400 animate-pulse';
                syncText.innerText = 'Sistem Data Terintegrasi (Auto-Sync Aktif)';
                startAutoUpdate();
            } else {
                statusEl.innerText = 'OFF';
                statusEl.className = 'text-[10px] bg-slate-200 text-slate-600 dark:bg-slate-700 dark:text-slate-300 font-bold px-2 py-0.5 rounded-full';
                iconEl.className = 'fa-solid fa-pause text-slate-400 text-sm w-5 text-center';
                syncDot.className = 'w-2 h-2 rounded-full bg-slate-400';
                syncText.innerText = 'Sistem Data Terintegrasi (Auto-Sync Nonaktif)';
                stopAutoUpdate();
            }
        }

        function toggleDarkMode() {
            const html = document.documentElement;
            const isDark = html.classList.toggle('dark');
            document.getElementById('theme-status').innerText = isDark ? 'ON' : 'OFF';
            document.getElementById('theme-icon').className = isDark ? 'fa-solid fa-sun text-amber-400 text-sm w-5 text-center' : 'fa-solid fa-moon text-sm w-5 text-center';
            if (barChartInstance) renderCharts();
        }

        function toggleFullscreen() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().catch(err => alert(`Gagal Fullscreen: ${err.message}`));
            } else {
                if (document.exitFullscreen) document.exitFullscreen();
            }
        }

        function switchView(mode) {
            currentMode = mode;
            
            if (window.innerWidth < 1024) {
                const sidebar = document.getElementById('main-sidebar');
                if (!sidebar.classList.contains('-translate-x-full')) {
                    toggleMobileSidebar();
                }
            }

            const secTable = document.getElementById('section-table');
            const secChart = document.getElementById('section-chart');
            const secMarked = document.getElementById('section-marked');
            const chartsGrid = document.getElementById('charts-grid-wrapper');

            [secTable, secChart, secMarked].forEach(el => el.classList.add('hidden'));

            const baseBtnClass = "view-mode-btn w-full flex items-center justify-start gap-3 px-3 py-2 text-xs font-semibold rounded-xl transition cursor-pointer text-slate-600 dark:text-slate-300 hover:bg-slate-100/80 dark:hover:bg-slate-700/50";
            const activeBtnClass = "view-mode-btn w-full flex items-center justify-start gap-3 px-3 py-2 text-xs font-semibold rounded-xl transition cursor-pointer bg-emerald-50/80 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border border-emerald-200/60 dark:border-emerald-800/50";

            document.getElementById('btn-view-all').className = baseBtnClass;
            document.getElementById('btn-view-table').className = baseBtnClass;
            document.getElementById('btn-view-chart').className = baseBtnClass;
            document.getElementById('btn-view-marked').className = "view-mode-btn w-full flex items-center justify-between px-3 py-2 text-xs font-semibold rounded-xl transition cursor-pointer text-slate-600 dark:text-slate-300 hover:bg-slate-100/80 dark:hover:bg-slate-700/50";

            if (mode === 'all') {
                secTable.classList.remove('hidden');
                secTable.className = 'lg:col-span-2 space-y-4';
                secChart.classList.remove('hidden');
                secChart.className = 'space-y-5';
                chartsGrid.className = 'space-y-5';
                document.getElementById('btn-view-all').className = activeBtnClass;
            } 
            else if (mode === 'table') {
                secTable.classList.remove('hidden');
                secTable.className = 'lg:col-span-3 space-y-4';
                document.getElementById('btn-view-table').className = activeBtnClass;
            } 
            else if (mode === 'marked') {
                secMarked.classList.remove('hidden');
                renderMarkedView();
                document.getElementById('btn-view-marked').className = "view-mode-btn w-full flex items-center justify-between px-3 py-2 text-xs font-semibold rounded-xl transition cursor-pointer bg-amber-50/80 dark:bg-amber-950/40 text-amber-700 dark:text-amber-400 border border-amber-200/60 dark:border-amber-800/50";
            }
            else if (mode === 'chart') {
                secChart.classList.remove('hidden');
                secChart.className = 'lg:col-span-3 space-y-5';
                chartsGrid.className = 'grid grid-cols-1 md:grid-cols-2 gap-5 space-y-0';
                document.getElementById('btn-view-chart').className = activeBtnClass;
            }

            setTimeout(() => { window.dispatchEvent(new Event('resize')); }, 100);
        }

        function getCellValue(row, colName, index) {
            if (row === null || row === undefined) return '';

            let val = '';
            if (Array.isArray(row)) {
                val = row[index];
            } else if (typeof row === 'object') {
                if (row[index] !== undefined && row[index] !== null) {
                    val = row[index];
                } else if (colName && row[colName] !== undefined && row[colName] !== null) {
                    val = row[colName];
                }
            }

            return cleanText(val);
        }

        function getRowUniqueId(row, originalIndex) {
            const firstCol = getCellValue(row, rawSheetData.header[0] || '', 0);
            const secondCol = getCellValue(row, rawSheetData.header[1] || '', 1);
            return `${currentSheetGid}_${firstCol}_${secondCol}_${originalIndex}`.replace(/[^a-zA-Z0-9_-]/g, '_');
        }

        function getProcessedData() {
            if (!rawSheetData.data || !Array.isArray(rawSheetData.data)) return [];

            let processedData = rawSheetData.data.map((row, idx) => ({
                row: row,
                origIndex: idx,
                id: getRowUniqueId(row, idx)
            }));

            if (searchQuery.trim() !== '') {
                const q = searchQuery.toLowerCase();
                processedData = processedData.filter(item => {
                    return (rawSheetData.header || []).some((h, i) => {
                        const val = getCellValue(item.row, h, i);
                        return String(val).toLowerCase().includes(q);
                    });
                });
            }

            Object.keys(columnSearchFilters).forEach(colIdx => {
                const queryVal = columnSearchFilters[colIdx];
                if (queryVal && queryVal.trim() !== '') {
                    const q = queryVal.toLowerCase().trim();
                    const headerName = rawSheetData.header[colIdx];
                    processedData = processedData.filter(item => {
                        const val = getCellValue(item.row, headerName, parseInt(colIdx));
                        return String(val).toLowerCase().includes(q);
                    });
                }
            });

            return processedData;
        }

        async function fetchSheetData(isBackground = false) {
            const dropdown = document.getElementById('sidebar-sheet-dropdown');
            if (dropdown && dropdown.value) currentSheetGid = dropdown.value;
            if (!currentSheetGid) return;

            const refreshIcon = document.getElementById('refresh-icon');
            if (refreshIcon && !isBackground) refreshIcon.classList.add('fa-spin');

            try {
                const fetchUrl = `/sheet-data?gid=${encodeURIComponent(currentSheetGid)}&_nocache=${Date.now()}`;
                
                const response = await fetch(fetchUrl, { 
                    cache: 'no-store',
                    headers: { 
                        'Accept': 'application/json',
                        'Cache-Control': 'no-cache, no-store, must-revalidate'
                    } 
                });
                
                if (!response.ok) {
                    throw new Error(`Server Response Error: ${response.status} ${response.statusText}`);
                }

                const result = await response.json();

                if (result.status === 'success') {
                    rawSheetData = result;

                    if (rawSheetData.header && Array.isArray(rawSheetData.header)) {
                        rawSheetData.header = rawSheetData.header.map(h => cleanText(h));
                    }

                    const activeSheetName = dropdown?.options[dropdown.selectedIndex]?.text.replace('📊 ', '') || 'Sheet';
                    const totalData = result.total !== undefined ? result.total : (result.data ? result.data.length : 0);
                    
                    document.getElementById('stat-sheet-name').innerText = activeSheetName;
                    document.getElementById('stat-total-rows').innerText = `${totalData} Baris`;
                    
                    const sekarang = new Date();
                    const jamMenit = sekarang.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: false });
                    document.getElementById('stat-last-update').innerText = `${jamMenit}`;
                    
                    const sheetTitleEl = document.getElementById('marked-sheet-title');
                    if(sheetTitleEl) sheetTitleEl.innerText = activeSheetName;

                    updateMarkedBadge();
                    updateColumnPicker(rawSheetData.header);
                    renderTableHeader();
                    renderTable();
                    renderCharts();
                    if (currentMode === 'marked') renderMarkedView();
                } else {
                    console.error("Gagal mengambil data:", result.message);
                }
            } catch (err) {
                console.error('Error fetching data:', err);
                document.getElementById('stat-sheet-name').innerText = "Gagal Memuat";
            } finally {
                if (refreshIcon) refreshIcon.classList.remove('fa-spin');
            }
        }

        function handleColumnSearch(colIndex, val) {
            columnSearchFilters[colIndex] = val;
            currentPage = 1;
            renderTable();
            if (currentMode === 'marked') renderMarkedView();
        }

        function renderTableHeader() {
            const tableHeadContainer = document.getElementById('table-head');
            let headerRowHtml = '<tr id="table-header"><th class="w-10 text-center">TANDA</th>';
            let filterRowHtml = '<tr class="filter-row"><th></th>';

            (rawSheetData.header || []).forEach((col, idx) => {
                const currentSearchVal = columnSearchFilters[idx] || '';
                headerRowHtml += `<th>${col}</th>`;
                filterRowHtml += `
                    <th>
                        <input type="text" 
                               placeholder="Cari..." 
                               value="${currentSearchVal}" 
                               oninput="handleColumnSearch(${idx}, this.value)">
                    </th>`;
            });

            headerRowHtml += '</tr>';
            filterRowHtml += '</tr>';

            tableHeadContainer.innerHTML = headerRowHtml + filterRowHtml;
        }

        function renderTable() {
            const processedData = getProcessedData();
            const totalRows = processedData.length;
            const bodyContainer = document.getElementById('table-body');
            const limitVal = document.getElementById('row-limit-select').value;
            let pageSize = limitVal === 'all' ? totalRows : parseInt(limitVal);
            let totalPages = Math.ceil(totalRows / pageSize) || 1;

            if (currentPage > totalPages) currentPage = totalPages;
            if (currentPage < 1) currentPage = 1;

            const startIndex = (currentPage - 1) * pageSize;
            const endIndex = limitVal === 'all' ? totalRows : Math.min(startIndex + pageSize, totalRows);
            const pageData = processedData.slice(startIndex, endIndex);

            if (pageData.length === 0) {
                bodyContainer.innerHTML = `<tr><td colspan="${(rawSheetData.header ? rawSheetData.header.length : 1) + 1}" class="px-4 py-8 text-center text-slate-400 font-medium">Tidak ada data yang cocok dengan pencarian.</td></tr>`;
            } else {
                bodyContainer.innerHTML = pageData.map((item) => {
                    const row = item.row;
                    const isMarked = markedItems.includes(item.id);

                    return `
                    <tr id="row-${item.id}" class="hover:bg-emerald-50/40 dark:hover:bg-slate-700/50 border-b border-slate-100 dark:border-slate-700/50 transition-colors ${isMarked ? 'bg-amber-50/60 dark:bg-amber-950/20' : ''}">
                        <td class="text-center align-top">
                            <button onclick="toggleMarkItem('${item.id}', event)" class="text-base cursor-pointer transition hover:scale-110">
                                <i class="${isMarked ? 'fa-solid fa-star text-amber-500' : 'fa-regular fa-star text-slate-300 dark:text-slate-600 hover:text-amber-400'}"></i>
                            </button>
                        </td>
                        ${(rawSheetData.header || []).map((col, index) => {
                            const val = getCellValue(row, col, index);
                            const displayVal = (val !== '' && val !== null && val !== undefined) ? val : '-';
                            return `<td class="align-top">${displayVal}</td>`;
                        }).join('')}
                    </tr>
                `}).join('');
            }

            document.getElementById('start-index').innerText = totalRows === 0 ? 0 : startIndex + 1;
            document.getElementById('end-index').innerText = endIndex;
            document.getElementById('total-rows').innerText = totalRows;
        }

        function renderMarkedView() {
            const container = document.getElementById('marked-cards-container');
            const allProcessed = getProcessedData();
            
            const markedData = allProcessed.filter(item => 
                item.id.startsWith(currentSheetGid + '_') && markedItems.includes(item.id)
            );

            if (!markedData || markedData.length === 0) {
                container.innerHTML = `
                    <div class="col-span-full py-16 text-center bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/70 dark:border-slate-700">
                        <i class="fa-solid fa-star text-amber-400 text-3xl mb-3"></i>
                        <p class="font-bold text-slate-700 dark:text-slate-200 text-sm">Belum ada surat yang ditandai pada sheet ini</p>
                        <p class="text-xs text-slate-400 mt-1">Klik ikon bintang (⭐) pada tabel untuk menandai surat penting.</p>
                    </div>`;
                return;
            }

            container.innerHTML = markedData.map((item, idx) => {
                const row = item.row;
                const titleVal = getCellValue(row, rawSheetData.header[0] || '', 0) || 'Surat';

                return `
                    <div onclick="goToTableItem('${item.id}')" 
                         class="bg-white dark:bg-slate-800 rounded-2xl p-4 border border-amber-200/80 dark:border-amber-900/50 shadow-xs hover:shadow-md hover:border-amber-400 transition cursor-pointer relative group">
                        
                        <div class="flex items-start justify-between gap-2 border-b border-slate-100 dark:border-slate-700/60 pb-3 mb-3">
                            <div>
                                <span class="text-[10px] font-bold uppercase text-amber-600 dark:text-amber-400 flex items-center gap-1">
                                    <i class="fa-solid fa-star"></i> Ditandai #${idx + 1}
                                </span>
                                <h4 class="font-bold text-slate-800 dark:text-slate-100 text-sm truncate max-w-[200px] mt-0.5 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition">${titleVal}</h4>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] text-emerald-600 dark:text-emerald-400 font-bold bg-emerald-50 dark:bg-emerald-950 px-2.5 py-1 rounded-md transition hover:bg-emerald-100">
                                    Lihat <i class="fa-solid fa-arrow-right"></i>
                                </span>
                                <button onclick="toggleMarkItem('${item.id}', event)" class="text-amber-500 hover:text-red-500 text-base cursor-pointer transition p-1" title="Hapus Tanda">
                                    <i class="fa-solid fa-star"></i>
                                </button>
                            </div>
                        </div>

                        <div class="space-y-1.5 text-xs">
                            ${(rawSheetData.header || []).slice(0, 5).map((h, i) => `
                                <div class="flex justify-between items-center text-slate-500 dark:text-slate-400">
                                    <span class="text-[11px] font-medium">${h}:</span>
                                    <span class="font-semibold text-slate-700 dark:text-slate-200 truncate max-w-[150px]">${getCellValue(row, h, i) || '-'}</span>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                `;
            }).join('');
        }

        function updateColumnPicker(headers) {
            const picker = document.getElementById('column-picker');
            if (!picker || !headers) return;
            
            picker.innerHTML = headers.map((h, i) => `<option value="${h}">${h}</option>`).join('');

            if (headers.length >= 5) {
                picker.selectedIndex = 4;
            }
        }

        function renderCharts() {
            if (!rawSheetData.data || !rawSheetData.data.length) return;
            
            const selectedCol = document.getElementById('column-picker').value || rawSheetData.header[0];
            const colIdx = (rawSheetData.header || []).findIndex(h => String(h).trim() === String(selectedCol).trim());

            const counts = {};

            rawSheetData.data.forEach(row => {
                let val = getCellValue(row, selectedCol, colIdx);
                let strVal = val !== null && val !== undefined ? String(val).trim() : '';

                if (!strVal) {
                    strVal = 'Tidak Ada Keterangan';
                } else {
                    const lowerVal = strVal.toLowerCase();

                    if (lowerVal.includes('pengantar')) {
                        strVal = 'Surat Pengantar';
                    } else if (lowerVal.includes('rekomendasi')) {
                        strVal = 'Rekomendasi';
                    } else if (lowerVal.includes('undangan')) {
                        strVal = 'Undangan';
                    } else if (lowerVal.includes('edaran')) {
                        strVal = 'Surat Edaran';
                    } else if (lowerVal.includes('keterangan')) {
                        strVal = 'Surat Keterangan';
                    } else if (lowerVal.includes('pemberitahuan')) {
                        strVal = 'Pemberitahuan';
                    } else if (strVal.length > 25) {
                        strVal = strVal.substring(0, 22) + '...';
                    }
                }

                counts[strVal] = (counts[strVal] || 0) + 1;
            });

            const sortedCategories = Object.entries(counts)
                .sort((a, b) => b[1] - a[1])
                .slice(0, 7);

            const labels = sortedCategories.map(item => item[0]);
            const dataValues = sortedCategories.map(item => item[1]);

            const colors = [
                '#059669', '#10b981', '#14b8a6', 
                '#0284c7', '#f59e0b', '#8b5cf6', '#ec4899'
            ];

            if (barChartInstance) barChartInstance.destroy();
            if (pieChartInstance) pieChartInstance.destroy();

            const ctxBar = document.getElementById('barChart').getContext('2d');
            barChartInstance = new Chart(ctxBar, {
                type: 'bar',
                data: { 
                    labels: labels, 
                    datasets: [{ 
                        label: 'Jumlah Surat',
                        data: dataValues, 
                        backgroundColor: colors.slice(0, labels.length), 
                        borderRadius: 6 
                    }] 
                },
                options: { 
                    responsive: true, 
                    maintainAspectRatio: false, 
                    plugins: { 
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return ` Total: ${context.raw} surat`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(226, 232, 240, 0.6)' } },
                        x: { grid: { display: false } }
                    }
                }
            });

            const ctxPie = document.getElementById('pieChart').getContext('2d');
            pieChartInstance = new Chart(ctxPie, {
                type: 'doughnut',
                data: { 
                    labels: labels, 
                    datasets: [{ 
                        data: dataValues, 
                        backgroundColor: colors.slice(0, labels.length),
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }] 
                },
                options: { 
                    responsive: true, 
                    maintainAspectRatio: false, 
                    plugins: { 
                        legend: { 
                            position: 'bottom',
                            labels: { boxWidth: 10, font: { size: 10 } } 
                        } 
                    } 
                }
            });
        }

        function handleSearch() { searchQuery = document.getElementById('search-input').value; currentPage = 1; renderTable(); }
        function nextPage() { currentPage++; renderTable(); }
        function prevPage() { currentPage--; renderTable(); }
        function handleSelectLimit() { currentPage = 1; renderTable(); }

        function changeTab(gid) {
            currentSheetGid = gid;
            columnSearchFilters = {};
            fetchSheetData();
            if (isAutoUpdateActive) startAutoUpdate();
        }

        document.addEventListener('DOMContentLoaded', () => { 
            fetchSheetData(); 
            startAutoUpdate(); 
        });
    </script>
</body>
</html>