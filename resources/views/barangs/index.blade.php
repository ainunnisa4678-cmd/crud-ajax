<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manajemen Data Barang - Laravel RESTful API</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05);
        }
        .table th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            background-color: #f1f5f9;
        }
        .badge-stok-low {
            background-color: #fee2e2;
            color: #dc2626;
        }
        .badge-stok-safe {
            background-color: #dcfce7;
            color: #16a34a;
        }
        .btn-action {
            padding: 0.25rem 0.6rem;
            font-size: 0.875rem;
            border-radius: 6px;
        }
        .modal-content {
            border-radius: 14px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        .api-badge {
            font-size: 0.75rem;
            background: #e0e7ff;
            color: #3730a3;
            padding: 4px 10px;
            border-radius: 20px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="#">
            <i class="bi bi-box-seam-fill"></i>
            <span>Manajemen Data Barang</span>
        </a>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-white text-primary px-3 py-2 fw-semibold">
                <i class="bi bi-hdd-network"></i> RESTful API Integrated
            </span>
        </div>
    </div>
</nav>

<div class="container mb-5">
    <!-- Header Card -->
    <div class="card mb-4">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h3 class="fw-bold mb-1 text-dark">Manajemen Data Barang</h3>
                    <p class="text-muted mb-0">
                        Kelola data barang terintegrasi langsung dengan <strong>Laravel RESTful API</strong> (metode GET, POST, PUT, DELETE).
                    </p>
                    <div class="mt-2">
                        <span class="api-badge"><i class="bi bi-link-45deg"></i> Endpoint: <code>/api/barangs</code></span>
                    </div>
                </div>
                <div class="col-md-5 text-md-end mt-3 mt-md-0">
                    <button class="btn btn-primary px-4 py-2 fw-semibold shadow-sm" onclick="openAddModal()">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Barang
                    </button>
                    <button class="btn btn-outline-secondary px-3 py-2 fw-semibold" onclick="fetchBarangList()">
                        <i class="bi bi-arrow-clockwise"></i> Refresh
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Message Banner -->
    <div id="alertContainer"></div>

    <!-- Table Card -->
    <div class="card">
        <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="mb-0 fw-bold text-secondary">
                <i class="bi bi-table me-2"></i>Daftar Barang
            </h5>
            <div class="d-flex align-items-center gap-2">
                <div class="input-group input-group-sm" style="width: 260px;">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" id="searchInput" class="form-control bg-light border-start-0" placeholder="Cari nama atau kategori..." onkeyup="filterTable()">
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="barangTable">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 70px;">ID</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th class="text-end">Harga</th>
                            <th class="text-center" style="width: 120px;">Stok</th>
                            <th class="text-center" style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="barangTableBody">
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <div class="spinner-border spinner-border-sm text-primary mb-2" role="status"></div>
                                <div>Memuat data dari REST API...</div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white py-3 border-0 d-flex justify-content-between align-items-center text-muted small">
            <div>Total data: <span id="totalBarangCount" class="fw-bold text-dark">0</span> barang</div>
            <div>Format Data: JSON | Backend: Laravel 13</div>
        </div>
    </div>
</div>

<!-- Modal Tambah / Edit Barang -->
<div class="modal fade" id="barangModal" tabindex="-1" aria-labelledby="barangModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="barangModalTitle">Tambah Barang Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="barangForm" onsubmit="handleFormSubmit(event)">
                <div class="modal-body pt-3">
                    <input type="hidden" id="barangId">

                    <!-- Validation Errors Banner in Modal -->
                    <div id="modalAlertError" class="alert alert-danger d-none" role="alert"></div>

                    <div class="mb-3">
                        <label for="nama_barang" class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_barang" required placeholder="Contoh: Laptop Asus VivoBook">
                        <div class="invalid-feedback" id="error_nama_barang"></div>
                    </div>

                    <div class="mb-3">
                        <label for="kategori" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="kategori" required placeholder="Contoh: Elektronik / Aksesoris">
                        <div class="invalid-feedback" id="error_kategori"></div>
                    </div>

                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label for="harga" class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="harga" required min="0" step="100" placeholder="0">
                            </div>
                            <div class="invalid-feedback" id="error_harga"></div>
                        </div>
                        <div class="col-md-5 mb-3">
                            <label for="stok" class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="stok" required min="0" step="1" placeholder="0">
                            <div class="invalid-feedback" id="error_stok"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btnSubmitForm" class="btn btn-primary px-4 fw-semibold">
                        <span id="btnSubmitSpinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
                        <span id="btnSubmitText">Simpan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content text-center p-3">
            <div class="modal-body">
                <div class="text-danger mb-3">
                    <i class="bi bi-exclamation-triangle-fill display-4"></i>
                </div>
                <h5 class="fw-bold mb-2">Konfirmasi Hapus</h5>
                <p class="text-muted small mb-3">
                    Apakah Anda yakin ingin menghapus barang <strong id="deleteBarangName" class="text-dark"></strong>? Tindakan ini tidak dapat dibatalkan.
                </p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger px-3" id="btnConfirmDelete">Hapus</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const API_BASE_URL = '/api/barangs';
    let allBarangData = [];
    let barangModalInstance = null;
    let deleteModalInstance = null;
    let itemToDeleteId = null;

    document.addEventListener('DOMContentLoaded', () => {
        barangModalInstance = new bootstrap.Modal(document.getElementById('barangModal'));
        deleteModalInstance = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
        
        // Load initial data
        fetchBarangList();

        // Bind delete confirm button
        document.getElementById('btnConfirmDelete').addEventListener('click', executeDelete);
    });

    // Helper: format Rupiah
    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(number);
    }

    // Helper: Show alert banner
    function showAlert(message, type = 'success') {
        const container = document.getElementById('alertContainer');
        container.innerHTML = `
            <div class="alert alert-${type} alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-${type === 'success' ? 'check-circle-fill' : 'exclamation-circle-fill'} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
        setTimeout(() => {
            const alert = container.querySelector('.alert');
            if (alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 5000);
    }

    // 1. READ: Fetch all barang (GET /api/barangs)
    async function fetchBarangList() {
        const tbody = document.getElementById('barangTableBody');
        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="text-center py-5 text-muted">
                    <div class="spinner-border spinner-border-sm text-primary mb-2" role="status"></div>
                    <div>Memuat data dari REST API...</div>
                </td>
            </tr>
        `;

        try {
            const response = await fetch(API_BASE_URL, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const result = await response.json();
            allBarangData = result.data || [];
            renderTable(allBarangData);
        } catch (error) {
            console.error('Error fetching data:', error);
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center py-4 text-danger">
                        <i class="bi bi-x-circle display-6 d-block mb-2"></i>
                        Gagal mengambil data dari API.<br>
                        <small class="text-muted">${error.message}</small>
                    </td>
                </tr>
            `;
            showAlert('Gagal memuat data dari RESTful API.', 'danger');
        }
    }

    // Render table rows
    function renderTable(data) {
        const tbody = document.getElementById('barangTableBody');
        document.getElementById('totalBarangCount').textContent = data.length;

        if (!data || data.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox display-6 d-block mb-2 text-secondary"></i>
                        Belum ada data barang tersimpan. Silakan klik tombol <strong>Tambah Barang</strong>.
                    </td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = data.map((item, index) => {
            const stokBadge = item.stok <= 5
                ? `<span class="badge badge-stok-low px-2 py-1"><i class="bi bi-exclamation-triangle me-1"></i>${item.stok}</span>`
                : `<span class="badge badge-stok-safe px-2 py-1">${item.stok}</span>`;

            return `
                <tr>
                    <td class="text-center fw-bold text-muted">${item.id}</td>
                    <td>
                        <div class="fw-semibold text-dark">${escapeHtml(item.nama_barang)}</div>
                    </td>
                    <td><span class="badge bg-light text-secondary border">${escapeHtml(item.kategori)}</span></td>
                    <td class="text-end fw-semibold text-primary">${formatRupiah(item.harga)}</td>
                    <td class="text-center">${stokBadge}</td>
                    <td class="text-center">
                        <div class="d-inline-flex gap-1">
                            <button class="btn btn-sm btn-outline-warning btn-action text-dark" onclick="openEditModal(${item.id})" title="Edit Barang">
                                <i class="bi bi-pencil-square me-1"></i>Edit
                            </button>
                            <button class="btn btn-sm btn-outline-danger btn-action" onclick="confirmDelete(${item.id}, '${escapeHtml(item.nama_barang)}')" title="Hapus Barang">
                                <i class="bi bi-trash me-1"></i>Hapus
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }

    // Filter table by search term
    function filterTable() {
        const query = document.getElementById('searchInput').value.toLowerCase().trim();
        const filtered = allBarangData.filter(item => 
            item.nama_barang.toLowerCase().includes(query) ||
            item.kategori.toLowerCase().includes(query)
        );
        renderTable(filtered);
    }

    // Reset Form Errors
    function clearFormErrors() {
        document.querySelectorAll('#barangForm .form-control').forEach(input => {
            input.classList.remove('is-invalid');
        });
        document.querySelectorAll('#barangForm .invalid-feedback').forEach(el => {
            el.textContent = '';
        });
        const modalAlert = document.getElementById('modalAlertError');
        modalAlert.classList.add('d-none');
        modalAlert.innerHTML = '';
    }

    // 2. CREATE: Open Add Modal
    function openAddModal() {
        clearFormErrors();
        document.getElementById('barangForm').reset();
        document.getElementById('barangId').value = '';
        document.getElementById('barangModalTitle').textContent = 'Tambah Barang Baru';
        document.getElementById('btnSubmitText').textContent = 'Simpan';
        barangModalInstance.show();
    }

    // 3. UPDATE: Open Edit Modal (GET /api/barangs/{id})
    async function openEditModal(id) {
        clearFormErrors();
        document.getElementById('barangForm').reset();
        document.getElementById('barangId').value = id;
        document.getElementById('barangModalTitle').textContent = 'Edit Data Barang';
        document.getElementById('btnSubmitText').textContent = 'Perbarui';

        try {
            const response = await fetch(`${API_BASE_URL}/${id}`, {
                headers: { 'Accept': 'application/json' }
            });

            if (!response.ok) {
                throw new Error('Data barang tidak ditemukan');
            }

            const result = await response.json();
            const data = result.data;

            document.getElementById('nama_barang').value = data.nama_barang;
            document.getElementById('kategori').value = data.kategori;
            document.getElementById('harga').value = Math.round(data.harga);
            document.getElementById('stok').value = data.stok;

            barangModalInstance.show();
        } catch (error) {
            showAlert('Gagal mengambil detail barang: ' + error.message, 'danger');
        }
    }

    // Handle Submit Form (Create or Update)
    async function handleFormSubmit(event) {
        event.preventDefault();
        clearFormErrors();

        const id = document.getElementById('barangId').value;
        const isEdit = Boolean(id);

        const payload = {
            nama_barang: document.getElementById('nama_barang').value.trim(),
            kategori: document.getElementById('kategori').value.trim(),
            harga: parseFloat(document.getElementById('harga').value),
            stok: parseInt(document.getElementById('stok').value, 10),
        };

        const url = isEdit ? `${API_BASE_URL}/${id}` : API_BASE_URL;
        const method = isEdit ? 'PUT' : 'POST';

        const btnSpinner = document.getElementById('btnSubmitSpinner');
        const btnSubmit = document.getElementById('btnSubmitForm');
        btnSpinner.classList.remove('d-none');
        btnSubmit.disabled = true;

        try {
            const response = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(payload)
            });

            const result = await response.json();

            if (response.status === 422) {
                // Validation error
                const errors = result.errors || {};
                let errorHtml = '<strong>Validasi gagal:</strong><ul class="mb-0 mt-1">';
                for (const [field, messages] of Object.entries(errors)) {
                    const inputEl = document.getElementById(field);
                    const errorEl = document.getElementById(`error_${field}`);
                    if (inputEl) inputEl.classList.add('is-invalid');
                    if (errorEl) errorEl.textContent = messages.join(', ');
                    errorHtml += `<li>${messages.join(', ')}</li>`;
                }
                errorHtml += '</ul>';
                const modalAlert = document.getElementById('modalAlertError');
                modalAlert.innerHTML = errorHtml;
                modalAlert.classList.remove('d-none');
                return;
            }

            if (!response.ok) {
                throw new Error(result.message || 'Terjadi kesalahan pada server');
            }

            // Success
            barangModalInstance.hide();
            showAlert(result.message || (isEdit ? 'Data barang berhasil diperbarui' : 'Data barang berhasil ditambahkan'));
            fetchBarangList();
        } catch (error) {
            console.error('Submit error:', error);
            const modalAlert = document.getElementById('modalAlertError');
            modalAlert.innerHTML = `<strong>Error:</strong> ${error.message}`;
            modalAlert.classList.remove('d-none');
        } finally {
            btnSpinner.classList.add('d-none');
            btnSubmit.disabled = false;
        }
    }

    // 4. DELETE: Open Delete Confirmation Modal
    function confirmDelete(id, name) {
        itemToDeleteId = id;
        document.getElementById('deleteBarangName').textContent = `"${name}"`;
        deleteModalInstance.show();
    }

    // Execute Delete (DELETE /api/barangs/{id})
    async function executeDelete() {
        if (!itemToDeleteId) return;

        const btnConfirm = document.getElementById('btnConfirmDelete');
        btnConfirm.disabled = true;
        btnConfirm.textContent = 'Menghapus...';

        try {
            const response = await fetch(`${API_BASE_URL}/${itemToDeleteId}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Gagal menghapus barang');
            }

            deleteModalInstance.hide();
            showAlert(result.message || 'Data barang berhasil dihapus');
            fetchBarangList();
        } catch (error) {
            console.error('Delete error:', error);
            showAlert('Gagal menghapus: ' + error.message, 'danger');
        } finally {
            btnConfirm.disabled = false;
            btnConfirm.textContent = 'Hapus';
            itemToDeleteId = null;
        }
    }

    function escapeHtml(text) {
        if (text === null || text === undefined) return '';
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return String(text).replace(/[&<>"']/g, function(m) { return map[m]; });
    }
</script>
</body>
</html>
