<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pengelolaan Data Mahasiswa - CRUD AJAX Laravel</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
        }
        .table thead th {
            background-color: #212529;
            color: #ffffff;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            vertical-align: middle;
        }
        .table tbody td {
            vertical-align: middle;
        }
        .badge-jurusan {
            background-color: #e7f1ff;
            color: #0d6efd;
            font-weight: 500;
            padding: 6px 12px;
            border-radius: 20px;
        }
        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    @include('partials.navbar')

    <!-- Konten Utama -->
    <div class="container py-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-white py-3 border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                        <div>
                            <h4 class="card-title mb-0 fw-bold text-dark">
                                <i class="bi bi-people-fill text-primary me-2"></i>Daftar Mahasiswa
                            </h4>
                            <small class="text-muted">Kelola data mahasiswa secara interaktif tanpa reload halaman</small>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-secondary" id="btn-refresh" title="Muat Ulang Data">
                                <i class="bi bi-arrow-clockwise"></i> Refresh
                            </button>
                            <button type="button" class="btn btn-primary" id="btn-tambah">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Mahasiswa
                            </button>
                        </div>
                    </div>

                    <div class="card-body p-3 p-md-4">
                        <!-- Pencarian Cepat -->
                        <div class="row mb-3">
                            <div class="col-md-4 col-sm-6 ms-auto">
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                                    <input type="text" id="search-input" class="form-control" placeholder="Cari NIM, Nama, Jurusan...">
                                </div>
                            </div>
                        </div>

                        <!-- Tabel Data Mahasiswa -->
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="tabel-mahasiswa">
                                <thead>
                                    <tr>
                                        <th style="width: 60px;" class="text-center">No</th>
                                        <th style="width: 140px;">NIM</th>
                                        <th>Nama Lengkap</th>
                                        <th>Jurusan</th>
                                        <th>Email</th>
                                        <th style="width: 160px;" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="data-mahasiswa-body">
                                    <!-- Baris data di-render secara dinamis melalui AJAX -->
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                                            Memuat data mahasiswa...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card-footer bg-light py-2 text-muted small d-flex justify-content-between">
                        <span id="info-total-data">Total: 0 mahasiswa</span>
                        <span>RESTful API Endpoint: <code>/api/mahasiswa</code></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Form (Tambah / Edit) -->
    <div class="modal fade" id="modalMahasiswa" tabindex="-1" aria-labelledby="modalMahasiswaLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="form-mahasiswa" novalidate>
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="modalMahasiswaLabel">
                            <i class="bi bi-person-plus text-primary me-2"></i>Tambah Mahasiswa
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Hidden ID untuk mode update -->
                        <input type="hidden" id="mahasiswa-id" name="id">

                        <div class="mb-3">
                            <label for="nim" class="form-label fw-semibold">NIM <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nim" name="nim" placeholder="Contoh: 20261001" maxlength="20" required>
                            <div class="invalid-feedback" id="feedback-nim"></div>
                        </div>

                        <div class="mb-3">
                            <label for="nama" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama" name="nama" placeholder="Contoh: Budi Santoso" maxlength="100" required>
                            <div class="invalid-feedback" id="feedback-nama"></div>
                        </div>

                        <div class="mb-3">
                            <label for="jurusan" class="form-label fw-semibold">Jurusan / Program Studi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="jurusan" name="jurusan" placeholder="Contoh: Teknik Informatika" maxlength="100" required>
                            <div class="invalid-feedback" id="feedback-jurusan"></div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Contoh: budi@kampus.ac.id" maxlength="100" required>
                            <div class="invalid-feedback" id="feedback-email"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-1"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-primary" id="btn-simpan">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Pustaka JavaScript -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Skrip AJAX CRUD -->
    <script>
        $(document).ready(function () {
            // Setup CSRF dan Accept header untuk semua panggilan AJAX
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': 'application/json'
                }
            });

            const API_URL = '/api/mahasiswa';
            const modalEl = document.getElementById('modalMahasiswa');
            const modalMahasiswa = new bootstrap.Modal(modalEl);
            let semuaMahasiswa = [];

            // ==========================================
            // 1. READ: Mengambil dan Menampilkan Data
            // ==========================================
            function loadDataMahasiswa() {
                $('#data-mahasiswa-body').html(`
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                            Memuat data mahasiswa...
                        </td>
                    </tr>
                `);

                $.ajax({
                    url: API_URL,
                    method: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        semuaMahasiswa = response.data || [];
                        renderTabel(semuaMahasiswa);
                    },
                    error: function (xhr) {
                        $('#data-mahasiswa-body').html(`
                            <tr>
                                <td colspan="6" class="text-center py-4 text-danger">
                                    <i class="bi bi-exclamation-triangle me-1"></i> Gagal memuat data dari server.
                                </td>
                            </tr>
                        `);
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Memuat Data',
                            text: xhr.responseJSON?.message || 'Terjadi kesalahan saat menghubungi API.'
                        });
                    }
                });
            }

            // Render data ke dalam tabel HTML
            function renderTabel(data) {
                const tbody = $('#data-mahasiswa-body');
                tbody.empty();

                $('#info-total-data').text(`Total: ${data.length} mahasiswa`);

                if (data.length === 0) {
                    tbody.html(`
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                                Belum ada data mahasiswa. Silakan klik tombol <strong>Tambah Mahasiswa</strong>.
                            </td>
                        </tr>
                    `);
                    return;
                }

                $.each(data, function (index, mhs) {
                    const row = `
                        <tr id="row-${mhs.id}">
                            <td class="text-center fw-semibold text-secondary">${index + 1}</td>
                            <td><span class="badge bg-light text-dark border font-monospace">${escapeHtml(mhs.nim)}</span></td>
                            <td class="fw-bold text-dark">${escapeHtml(mhs.nama)}</td>
                            <td><span class="badge-jurusan">${escapeHtml(mhs.jurusan)}</span></td>
                            <td><a href="mailto:${escapeHtml(mhs.email)}" class="text-decoration-none">${escapeHtml(mhs.email)}</a></td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="btn btn-warning btn-action btn-edit" data-id="${mhs.id}" title="Edit Data">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                    <button class="btn btn-danger btn-action btn-hapus" data-id="${mhs.id}" data-nama="${escapeHtml(mhs.nama)}" title="Hapus Data">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `;
                    tbody.append(row);
                });
            }

            // Fitur Pencarian Cepat pada Tabel
            $('#search-input').on('keyup', function () {
                const keyword = $(this).val().toLowerCase();
                const filtered = semuaMahasiswa.filter(function (mhs) {
                    return mhs.nim.toLowerCase().includes(keyword) ||
                           mhs.nama.toLowerCase().includes(keyword) ||
                           mhs.jurusan.toLowerCase().includes(keyword) ||
                           mhs.email.toLowerCase().includes(keyword);
                });
                renderTabel(filtered);
            });

            // Tombol Refresh
            $('#btn-refresh').on('click', function () {
                $('#search-input').val('');
                loadDataMahasiswa();
            });

            // ==========================================
            // 2. CREATE: Buka Modal Tambah Data
            // ==========================================
            $('#btn-tambah').on('click', function () {
                resetFormValidation();
                $('#form-mahasiswa')[0].reset();
                $('#mahasiswa-id').val('');
                $('#modalMahasiswaLabel').html('<i class="bi bi-person-plus text-primary me-2"></i>Tambah Mahasiswa');
                $('#btn-simpan').html('<i class="bi bi-save me-1"></i> Simpan');
                modalMahasiswa.show();
            });

            // ==========================================
            // 3. UPDATE: Buka Modal Edit & Isi Data
            // ==========================================
            $(document).on('click', '.btn-edit', function () {
                const id = $(this).data('id');
                resetFormValidation();

                // Ambil data detail via GET /api/mahasiswa/{id}
                $.ajax({
                    url: `${API_URL}/${id}`,
                    method: 'GET',
                    dataType: 'json',
                    beforeSend: function () {
                        Swal.showLoading();
                    },
                    success: function (response) {
                        Swal.close();
                        const mhs = response.data;
                        $('#mahasiswa-id').val(mhs.id);
                        $('#nim').val(mhs.nim);
                        $('#nama').val(mhs.nama);
                        $('#jurusan').val(mhs.jurusan);
                        $('#email').val(mhs.email);

                        $('#modalMahasiswaLabel').html('<i class="bi bi-pencil-square text-warning me-2"></i>Edit Data Mahasiswa');
                        $('#btn-simpan').html('<i class="bi bi-check-circle me-1"></i> Perbarui');
                        modalMahasiswa.show();
                    },
                    error: function (xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Mengambil Data',
                            text: xhr.responseJSON?.message || 'Data mahasiswa tidak ditemukan.'
                        });
                    }
                });
            });

            // ==========================================
            // 4. SUBMIT: Simpan (POST) / Perbarui (PUT)
            // ==========================================
            $('#form-mahasiswa').on('submit', function (e) {
                e.preventDefault();
                resetFormValidation();

                const id = $('#mahasiswa-id').val();
                const isEdit = id !== '';
                const url = isEdit ? `${API_URL}/${id}` : API_URL;
                const method = isEdit ? 'PUT' : 'POST';

                const formData = {
                    nim: $('#nim').val().trim(),
                    nama: $('#nama').val().trim(),
                    jurusan: $('#jurusan').val().trim(),
                    email: $('#email').val().trim()
                };

                // Validasi Frontend Sederhana
                let isValidFrontend = true;
                if (!formData.nim) {
                    showFieldError('nim', 'NIM wajib diisi.');
                    isValidFrontend = false;
                }
                if (!formData.nama) {
                    showFieldError('nama', 'Nama mahasiswa wajib diisi.');
                    isValidFrontend = false;
                }
                if (!formData.jurusan) {
                    showFieldError('jurusan', 'Jurusan wajib diisi.');
                    isValidFrontend = false;
                }
                if (!formData.email) {
                    showFieldError('email', 'Email wajib diisi.');
                    isValidFrontend = false;
                } else if (!validateEmail(formData.email)) {
                    showFieldError('email', 'Format email tidak valid.');
                    isValidFrontend = false;
                }

                if (!isValidFrontend) {
                    return;
                }

                const btnSimpan = $('#btn-simpan');
                const originalText = btnSimpan.html();
                btnSimpan.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status"></span> Menyimpan...');

                $.ajax({
                    url: url,
                    method: method,
                    data: formData,
                    dataType: 'json',
                    success: function (response) {
                        modalMahasiswa.hide();
                        btnSimpan.prop('disabled', false).html(originalText);

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });

                        // Muat ulang data tabel via AJAX tanpa reload halaman
                        loadDataMahasiswa();
                    },
                    error: function (xhr) {
                        btnSimpan.prop('disabled', false).html(originalText);

                        if (xhr.status === 422) {
                            // Validasi backend gagal
                            const errors = xhr.responseJSON.errors || {};
                            $.each(errors, function (field, messages) {
                                showFieldError(field, messages[0]);
                            });
                            Swal.fire({
                                icon: 'warning',
                                title: 'Periksa Inputan Anda',
                                text: 'Terdapat kesalahan pada data yang Anda masukkan.'
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal Menyimpan',
                                text: xhr.responseJSON?.message || 'Terjadi kesalahan pada server.'
                            });
                        }
                    }
                });
            });

            // ==========================================
            // 5. DELETE: Hapus Data Mahasiswa
            // ==========================================
            $(document).on('click', '.btn-hapus', function () {
                const id = $(this).data('id');
                const nama = $(this).data('nama');

                Swal.fire({
                    title: 'Konfirmasi Penghapusan',
                    html: `Apakah Anda yakin ingin menghapus data mahasiswa <strong>${escapeHtml(nama)}</strong>?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: '<i class="bi bi-trash"></i> Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `${API_URL}/${id}`,
                            method: 'DELETE',
                            dataType: 'json',
                            beforeSend: function () {
                                Swal.showLoading();
                            },
                            success: function (response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Terhapus!',
                                    text: response.message,
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                                // Muat ulang data tabel via AJAX tanpa reload halaman
                                loadDataMahasiswa();
                            },
                            error: function (xhr) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal Menghapus',
                                    text: xhr.responseJSON?.message || 'Gagal menghapus data mahasiswa.'
                                });
                            }
                        });
                    }
                });
            });

            // ==========================================
            // Helper Functions
            // ==========================================
            function showFieldError(field, message) {
                const input = $(`#${field}`);
                input.addClass('is-invalid');
                $(`#feedback-${field}`).text(message);
            }

            function resetFormValidation() {
                $('.form-control').removeClass('is-invalid');
                $('.invalid-feedback').text('');
            }

            function validateEmail(email) {
                const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return re.test(email);
            }

            function escapeHtml(string) {
                if (!string) return '';
                return String(string)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            // Inisialisasi: Panggil Read saat halaman pertama kali dibuka
            loadDataMahasiswa();
        });
    </script>
</body>
</html>
