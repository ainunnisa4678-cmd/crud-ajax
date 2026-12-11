<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Demo SQL Injection vs Metode Aman - Laravel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
        }
        pre.code-block {
            background-color: #1e293b;
            color: #e2e8f0;
            padding: 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            overflow-x: auto;
            margin-bottom: 0;
        }
        .sql-preview {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 0.75rem 1rem;
            border-radius: 6px;
            font-family: monospace;
            font-size: 0.88rem;
            word-break: break-all;
        }
        .sql-preview.danger {
            background-color: #f8d7da;
            border-left-color: #dc3545;
            color: #842029;
        }
        .sql-preview.safe {
            background-color: #d1e7dd;
            border-left-color: #198754;
            color: #0f5132;
        }
    </style>
</head>
<body>

    @include('partials.navbar')

    <div class="container py-4">
        <div class="alert alert-warning d-flex align-items-start gap-2 shadow-sm mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5 mt-1"></i>
            <div>
                <strong>Simulasi Edukasi Keamanan (Local Environment Only):</strong>
                Halaman ini membandingkan implementasi query Laravel yang <strong>rentan terhadap SQL Injection</strong>
                dengan <strong>metode perbaikannya yang aman</strong> (Eloquent ORM, Query Builder, dan Parameter Binding).
            </div>
        </div>

        <!-- Form Pengujian Interaktif -->
        <div class="card mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-terminal-fill text-primary me-2"></i>Uji Pencarian NIM (Simulasi Payload)
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label for="input-nim" class="form-label fw-semibold">Input Parameter <code>nim</code></label>
                        <input type="text" id="input-nim" class="form-control font-monospace" value="' OR '1'='1" placeholder="Masukkan NIM atau payload SQL Injection">
                    </div>
                    <div class="col-md-3">
                        <label for="safe-method" class="form-label fw-semibold">Metode Perbaikan Aman</label>
                        <select id="safe-method" class="form-select">
                            <option value="eloquent">Eloquent ORM</option>
                            <option value="query_builder">Query Builder</option>
                            <option value="parameter_binding">Raw SQL Parameter Binding (?)</option>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex gap-2 flex-wrap">
                        <button type="button" id="btn-test-vulnerable" class="btn btn-danger flex-fill">
                            <i class="bi bi-bug-fill me-1"></i> Uji Rentan
                        </button>
                        <button type="button" id="btn-test-safe" class="btn btn-success flex-fill">
                            <i class="bi bi-shield-check me-1"></i> Uji Aman
                        </button>
                    </div>
                </div>
                <div class="mt-3 d-flex align-items-center gap-2 flex-wrap">
                    <span class="small text-muted">Contoh input cepat:</span>
                    <button type="button" class="btn btn-xs btn-outline-danger btn-sm preset-input" data-val="' OR '1'='1">
                        Payload Tautologi: <code>' OR '1'='1</code>
                    </button>
                    <button type="button" class="btn btn-xs btn-outline-secondary btn-sm preset-input" data-val="20261001">
                        NIM Normal: <code>20261001</code>
                    </button>
                </div>
            </div>
        </div>

        <!-- Perbandingan Kode Sumber & Hasil -->
        <div class="row g-4">
            <!-- Panel Rentan -->
            <div class="col-lg-6">
                <div class="card h-100 border-top border-danger border-4">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-danger fw-bold">
                            <i class="bi bi-unlock-fill me-2"></i>1. Implementasi Rentan (Vulnerable)
                        </h5>
                        <span class="badge bg-danger">Tidak Aman</span>
                    </div>
                    <div class="card-body d-flex flex-column gap-3">
                        <div>
                            <div class="small fw-semibold text-muted mb-1">Contoh Kode Laravel Rentan (String Concatenation):</div>
                            <pre class="code-block"><code>$nim = $request->query('nim');

// BAHAYA: input digabung langsung ke string SQL
$rawQuery = "SELECT id, nim, nama, jurusan, email FROM mahasiswa WHERE nim = '{$nim}'";
$results = DB::select($rawQuery);</code></pre>
                        </div>

                        <div>
                            <div class="small fw-semibold text-muted mb-1">Query yang Dieksekusi:</div>
                            <div id="vulnerable-query-box" class="sql-preview danger">
                                Klik <strong>Uji Rentan</strong> untuk melihat query dan kebocoran data.
                            </div>
                        </div>

                        <div>
                            <div class="small fw-semibold text-muted mb-1">Hasil Respons (<span id="vulnerable-count">0</span> baris):</div>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>NIM</th>
                                            <th>Nama</th>
                                            <th>Jurusan</th>
                                        </tr>
                                    </thead>
                                    <tbody id="vulnerable-result-body">
                                        <tr><td colspan="3" class="text-center text-muted">Belum diuji</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panel Aman -->
            <div class="col-lg-6">
                <div class="card h-100 border-top border-success border-4">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-success fw-bold">
                            <i class="bi bi-shield-lock-fill me-2"></i>2. Perbaikan Aman (Prepared Statement)
                        </h5>
                        <span class="badge bg-success">Aman</span>
                    </div>
                    <div class="card-body d-flex flex-column gap-3">
                        <div>
                            <div class="small fw-semibold text-muted mb-1">Contoh Kode Laravel Aman:</div>
                            <pre class="code-block"><code>$validated = $request->validate([
    'nim' => ['required', 'string', 'max:50'],
]);

// 1. Eloquent ORM (otomatis parameter binding)
$results = Mahasiswa::where('nim', $validated['nim'])->get();

// 2. Query Builder (otomatis parameter binding)
$results = DB::table('mahasiswa')->where('nim', '=', $validated['nim'])->get();

// 3. Raw SQL dengan Parameter Binding (?)
$results = DB::select('SELECT id, nim, nama, jurusan, email FROM mahasiswa WHERE nim = ?', [$validated['nim']]);</code></pre>
                        </div>

                        <div>
                            <div class="small fw-semibold text-muted mb-1">Template Query & Parameter Terikat:</div>
                            <div id="safe-query-box" class="sql-preview safe">
                                Klik <strong>Uji Aman</strong> untuk memverifikasi proteksi SQL Injection.
                            </div>
                        </div>

                        <div>
                            <div class="small fw-semibold text-muted mb-1">Hasil Respons (<span id="safe-count">0</span> baris):</div>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>NIM</th>
                                            <th>Nama</th>
                                            <th>Jurusan</th>
                                        </tr>
                                    </thead>
                                    <tbody id="safe-result-body">
                                        <tr><td colspan="3" class="text-center text-muted">Belum diuji</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function () {
            function escapeHtml(string) {
                if (!string) return '';
                return String(string)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function renderRows(tbodySelector, rows) {
                const tbody = $(tbodySelector);
                tbody.empty();
                if (!rows || rows.length === 0) {
                    tbody.html('<tr><td colspan="3" class="text-center text-muted">0 data ditemukan (tidak ada kebocoran data)</td></tr>');
                    return;
                }
                $.each(rows, function (_, row) {
                    tbody.append(`
                        <tr>
                            <td class="font-monospace">${escapeHtml(row.nim)}</td>
                            <td>${escapeHtml(row.nama)}</td>
                            <td>${escapeHtml(row.jurusan)}</td>
                        </tr>
                    `);
                });
            }

            $('.preset-input').on('click', function () {
                $('#input-nim').val($(this).data('val'));
            });

            $('#btn-test-vulnerable').on('click', function () {
                const nim = $('#input-nim').val();
                $.ajax({
                    url: '/api/sql-injection/vulnerable',
                    method: 'GET',
                    data: { nim: nim },
                    success: function (res) {
                        $('#vulnerable-query-box').text(res.query_executed);
                        $('#vulnerable-count').text(res.total);
                        renderRows('#vulnerable-result-body', res.data);
                    },
                    error: function (xhr) {
                        Swal.fire('Error', xhr.responseJSON?.message || 'Gagal menguji endpoint rentan.', 'error');
                    }
                });
            });

            $('#btn-test-safe').on('click', function () {
                const nim = $('#input-nim').val();
                const method = $('#safe-method').val();
                $.ajax({
                    url: '/api/sql-injection/safe',
                    method: 'GET',
                    data: { nim: nim, method: method },
                    success: function (res) {
                        $('#safe-query-box').html(`<strong>${escapeHtml(res.method)}</strong><br>SQL: ${escapeHtml(res.query_template)}<br>Param: <code>${escapeHtml(res.bound_parameter)}</code>`);
                        $('#safe-count').text(res.total);
                        renderRows('#safe-result-body', res.data);
                    },
                    error: function (xhr) {
                        Swal.fire('Validasi / Error', xhr.responseJSON?.message || 'Gagal menguji endpoint aman.', 'warning');
                    }
                });
            });
        });
    </script>
</body>
</html>
