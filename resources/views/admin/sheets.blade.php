<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Console Admin - Pengaturan GID Sheet</title>
    
    <!-- Google Fonts & Bootstrap 5 CSS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #334155;
        }
        .code-gid {
            font-family: 'JetBrains Mono', monospace;
            background-color: #f1f5f9;
            color: #0f172a;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 0.85rem;
            border: 1px solid #e2e8f0;
        }
        .card {
            border-radius: 16px;
            border: 1px solid rgba(226, 232, 240, 0.8);
        }
        .table > :not(caption) > * > * {
            padding: 0.85rem 1.25rem;
        }
        .btn {
            border-radius: 10px;
            font-weight: 600;
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 0.6rem 1rem;
            border-color: #cbd5e1;
            font-size: 0.9rem;
        }
        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
            border-color: #6366f1;
        }
        .stat-card {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: #fff;
        }
    </style>
</head>
<body>

    <!-- TOPBAR NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top border-bottom border-slate-800 py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 font-bold" href="#">
                <span class="badge bg-primary rounded-3 p-2 me-2">
                    <i class="bi bi-shield-lock-fill fs-6"></i>
                </span>
                <span class="fw-bold tracking-tight">ADMIN CONSOLE</span>
            </a>
            
            <div class="d-flex align-items-center gap-3">
                <a href="{{ url('/') }}" class="btn btn-sm btn-outline-light d-flex align-items-center gap-2" target="_blank">
                    <i class="bi bi-globe"></i>
                    <span>Buka Web Utama</span>
                    <i class="bi bi-box-arrow-up-right small"></i>
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-4">

        <!-- ALERT NOTIFIKASI -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center gap-3" role="alert">
                <i class="bi bi-check-circle-fill fs-4 text-success"></i>
                <div>
                    <strong>Berhasil!</strong> {{ session('success') }}
                </div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- HEADER BANNER & STATS -->
        <div class="row g-3 mb-4">
            <div class="col-md-8">
                <div class="card stat-card border-0 shadow-sm p-4 h-100 d-flex justify-content-center">
                    <span class="text-indigo-400 text-uppercase fw-bold small tracking-widest text-warning mb-1">Konfigurasi Integration</span>
                    <h2 class="fw-extrabold mb-1">Manajemen GID Google Sheets</h2>
                    <p class="text-slate-400 mb-0 small text-white-50">Kelola pemetaan ID sheet (*gid*) serta posisi baris & kolom header ke halaman publik secara langsung.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-4 h-100 bg-white">
                    <span class="text-muted fw-bold text-uppercase small">Total Sheet Terhubung</span>
                    <div class="d-flex align-items-baseline gap-2 mt-2">
                        <h1 class="fw-extrabold text-primary mb-0">{{ count($sheets ?? []) }}</h1>
                        <span class="text-muted font-semibold">Tab Sheet</span>
                    </div>
                    <small class="text-success fw-semibold mt-2 d-flex align-items-center gap-1">
                        <i class="bi bi-activity"></i> Sistem Sinkronisasi Aktif
                    </small>
                </div>
            </div>
        </div>

        <!-- FORM TAMBAH SHEET BARU -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 border-0 d-flex align-items-center gap-2">
                <i class="bi bi-plus-circle-fill text-primary"></i>
                <h6 class="fw-bold mb-0">Tambah Sheet / Tab Baru</h6>
            </div>
            <div class="card-body pt-0">
                <form action="{{ route('admin.sheets.store') }}" method="POST" class="row g-3">
                    @csrf
                    <div class="col-md-3">
                        <label class="form-label text-muted small fw-bold">Nama Sheet / Label Tab</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-tag"></i></span>
                            <input type="text" name="name" class="form-control border-start-0" placeholder="Contoh: Laporan 2026" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted small fw-bold">Kode GID Google Sheet</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-hash"></i></span>
                            <input type="text" name="gid" class="form-control border-start-0 font-monospace" placeholder="Contoh: 184920482" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label text-muted small fw-bold">Baris Header</label>
                        <input type="number" name="header_row" class="form-control" value="3" min="1" placeholder="Misal: 3" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label text-muted small fw-bold">Mulai Kolom</label>
                        <select name="start_col" class="form-select" required>
                            <option value="A">Kolom A</option>
                            <option value="B" selected>Kolom B</option>
                            <option value="C">Kolom C</option>
                            <option value="D">Kolom D</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100 py-2 d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- TABEL DAFTAR SHEET -->
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-table text-primary"></i>
                    <h6 class="fw-bold mb-0">Daftar Sheet Terdaftar</h6>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-muted small text-uppercase">
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th>Nama Sheet / Tab</th>
                            <th>Kode GID</th>
                            <th>Baris Header</th>
                            <th>Mulai Kolom</th>
                            <th>Status Publik</th>
                            <th class="text-end" style="width: 150px;">Aksi Admin</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @forelse($sheets as $index => $sheet)
                        @php
                            // Penanganan tipe data integer maupun string untuk kolom
                            $startColVal = $sheet->start_col ?? 1;
                            if (is_numeric($startColVal)) {
                                $colLetter = chr((int)$startColVal + 65);
                            } else {
                                $colLetter = strtoupper((string)$startColVal);
                            }

                            // Penanganan tipe data integer maupun string untuk baris
                            $rowDisplay = is_numeric($sheet->header_row) ? (int)$sheet->header_row + 1 : 3;
                        @endphp
                        <tr>
                            <td class="fw-bold text-muted">{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $sheet->name }}</div>
                            </td>
                            <td>
                                <span class="code-gid"><i class="bi bi-file-earmark-spreadsheet me-1 text-success"></i>{{ $sheet->gid }}</span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1"><i class="bi bi-arrow-down-short"></i> Baris {{ $rowDisplay }}</span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1"><i class="bi bi-arrow-right-short"></i> Kolom {{ $colLetter }}</span>
                            </td>
                            <td>
                                <form action="{{ route('admin.sheets.toggle', $sheet->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm rounded-pill px-3 {{ $sheet->is_active ? 'btn-success-subtle text-success border-success-subtle' : 'btn-secondary-subtle text-secondary border-secondary-subtle' }} fw-bold" style="font-size: 0.75rem;">
                                        <i class="bi {{ $sheet->is_active ? 'bi-eye-fill' : 'bi-eye-slash-fill' }} me-1"></i>
                                        {{ $sheet->is_active ? 'Aktif (Tampil)' : 'Non-Aktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-end">
                                <div class="btn-group gap-1">
                                    <!-- Tombol Edit Modal -->
                                    <button class="btn btn-sm btn-outline-warning border-0 rounded-2" data-bs-toggle="modal" data-bs-target="#editModal{{ $sheet->id }}" title="Edit Sheet">
                                        <i class="bi bi-pencil-square fs-6"></i>
                                    </button>

                                    <!-- Form Hapus -->
                                    <form action="{{ route('admin.sheets.destroy', $sheet->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus sheet ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger border-0 rounded-2" title="Hapus Sheet">
                                            <i class="bi bi-trash fs-6"></i>
                                        </button>
                                    </form>
                                </div>

                                <!-- Modal Edit -->
                                <div class="modal fade text-start" id="editModal{{ $sheet->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow-lg rounded-4">
                                            <form action="{{ route('admin.sheets.update', $sheet->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header border-bottom-0 pb-0">
                                                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square text-warning me-2"></i>Edit Configuration</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body py-4">
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold text-muted">Nama Sheet</label>
                                                        <input type="text" name="name" class="form-control" value="{{ $sheet->name }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-bold text-muted">Kode GID</label>
                                                        <input type="text" name="gid" class="form-control font-monospace" value="{{ $sheet->gid }}" required>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label small fw-bold text-muted">Baris Header di Excel</label>
                                                            <input type="number" name="header_row" class="form-control" value="{{ $rowDisplay }}" min="1" required>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label small fw-bold text-muted">Mulai Kolom Excel</label>
                                                            <select name="start_col" class="form-select" required>
                                                                <option value="A" {{ $colLetter == 'A' ? 'selected' : '' }}>Kolom A</option>
                                                                <option value="B" {{ $colLetter == 'B' ? 'selected' : '' }}>Kolom B</option>
                                                                <option value="C" {{ $colLetter == 'C' ? 'selected' : '' }}>Kolom C</option>
                                                                <option value="D" {{ $colLetter == 'D' ? 'selected' : '' }}>Kolom D</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-top-0 pt-0">
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2 text-slate-300"></i>
                                    <p class="fw-bold mb-1">Belum ada data sheet terdaftar</p>
                                    <small>Gunakan form di atas untuk menambahkan GID sheet baru.</small>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>