<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Akses Ditolak - Keamanan Aplikasi Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <div class="card border-0 shadow-sm p-4">
                    <div class="card-body">
                        <i class="bi bi-shield-x text-danger" style="font-size: 4rem;"></i>
                        <h1 class="display-5 fw-bold text-danger mt-2">403 Forbidden</h1>
                        <p class="lead text-muted">
                            {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses (role) untuk membuka halaman ini.' }}
                        </p>
                        <div class="d-flex justify-content-center gap-2 mt-4">
                            <a href="{{ route('dashboard') }}" class="btn btn-primary">
                                <i class="bi bi-speedometer2 me-1"></i> Kembali ke Dashboard
                            </a>
                            <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-secondary">
                                Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
