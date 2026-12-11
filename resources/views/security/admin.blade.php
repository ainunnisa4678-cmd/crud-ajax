<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Panel Admin - Manajemen Role & Keamanan</title>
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
        <div class="alert alert-success d-flex align-items-center gap-2 shadow-sm">
            <i class="bi bi-shield-fill-check fs-5"></i>
            <div>
                <strong>Akses Administrator Terverifikasi:</strong> Halaman ini dilindungi oleh middleware <code>auth</code>, middleware <code>role:admin</code>, dan Laravel <code>Gate::authorize('access-admin')</code>.
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-people-fill text-primary me-2"></i>Manajemen Role Pengguna
                </h5>
                <span class="badge bg-dark">Total Mahasiswa: {{ $totalMahasiswa }}</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role Saat Ini</th>
                                <th style="width: 280px;">Ubah Role (CSRF + Validasi)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $item)
                                <tr>
                                    <td>{{ $item->id }}</td>
                                    <td class="fw-semibold">{{ $item->name }}</td>
                                    <td>{{ $item->email }}</td>
                                    <td>
                                        <span class="badge {{ $item->isAdmin() ? 'bg-warning text-dark' : 'bg-secondary' }}">
                                            {{ $item->role->label() }}
                                        </span>
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.users.role', $item) }}" class="d-flex gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <select name="role" class="form-select form-select-sm">
                                                @foreach($roles as $roleOption)
                                                    <option value="{{ $roleOption->value }}" @selected($item->role === $roleOption)>
                                                        {{ $roleOption->label() }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
