<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Pengguna - Keamanan Aplikasi Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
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
    </style>
</head>
<body>
    @include('partials.navbar')

    <div class="container py-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row g-4">
            <div class="col-md-7">
                <div class="card h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-person-badge-fill text-primary me-2"></i>Profil & Status Autentikasi
                        </h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <th style="width: 180px;">Nama</th>
                                <td>{{ $user->name }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $user->email }}</td>
                            </tr>
                            <tr>
                                <th>Role Akses</th>
                                <td>
                                    <span class="badge {{ $user->isAdmin() ? 'bg-warning text-dark' : 'bg-info text-dark' }}">
                                        {{ $user->role->label() }} ({{ $user->role->value }})
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Enkripsi Password</th>
                                <td><code>{{ substr($user->password, 0, 24) }}...</code> <span class="badge bg-success ms-1">Hashed</span></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-key-fill text-warning me-2"></i>Pembatasan Hak Akses (Authorization)
                        </h5>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <p class="text-muted small">
                                Halaman ini dilindungi middleware <code>auth</code>. Hanya pengguna dengan role <code>admin</code> yang dapat membuka Panel Admin.
                            </p>
                            <ul class="list-group list-group-flush mb-3">
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span>Akses Dashboard (<code>auth</code>)</span>
                                    <span class="badge bg-success">Diizinkan</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span>Akses Panel Admin (<code>role:admin</code>)</span>
                                    @if($user->isAdmin())
                                        <span class="badge bg-success">Diizinkan</span>
                                    @else
                                        <span class="badge bg-danger">Ditolak (403)</span>
                                    @endif
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span>Total Data Mahasiswa</span>
                                    <span class="badge bg-primary">{{ $totalMahasiswa }}</span>
                                </li>
                            </ul>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.panel') }}" class="btn btn-warning fw-semibold flex-fill">
                                <i class="bi bi-person-lock me-1"></i> Uji Akses Panel Admin
                            </a>
                            <a href="{{ route('security.lab') }}" class="btn btn-outline-primary flex-fill">
                                <i class="bi bi-shield-check me-1"></i> Pusat Keamanan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
