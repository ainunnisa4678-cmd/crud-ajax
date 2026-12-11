<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pusat Keamanan Aplikasi Laravel</title>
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
        pre.code-block {
            background-color: #1e293b;
            color: #e2e8f0;
            padding: 0.9rem;
            border-radius: 8px;
            font-size: 0.82rem;
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    @include('partials.navbar')

    <div class="container py-4">
        <div class="mb-4">
            <h3 class="fw-bold mb-1">
                <i class="bi bi-shield-lock-fill text-primary me-2"></i>Pusat Implementasi Keamanan Laravel
            </h3>
            <p class="text-muted mb-0">
                Ringkasan dan pengujian interaktif untuk 5 lapisan keamanan: SQL Injection, Validasi Input, XSS, CSRF, dan Authentication/Authorization.
            </p>
        </div>

        <div class="row g-4">
            <!-- 1. XSS & CSRF Interactive Form -->
            <div class="col-lg-6">
                <div class="card h-100 border-top border-primary border-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-code-slash text-primary me-2"></i>Uji Proteksi XSS, Validasi Input & CSRF
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="small text-muted">
                            Form ini dilindungi oleh <code>&#64;csrf</code> token, validasi server-side Laravel, serta Blade auto-escaping <code>&#123;&#123; ... &#125;&#125;</code> untuk menetralkan script berbahaya seperti <code>&lt;script&gt;alert('XSS')&lt;/script&gt;</code>.
                        </p>

                        @if($errors->any())
                            <div class="alert alert-danger small">
                                <ul class="mb-0 ps-3">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('security.xss-csrf') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="nama_pengirim" class="form-label fw-semibold">Nama Pengirim (2-60 karakter)</label>
                                <input type="text" class="form-control @error('nama_pengirim') is-invalid @enderror" id="nama_pengirim" name="nama_pengirim" value="{{ old('nama_pengirim', 'Mahasiswa Penguji') }}" required minlength="2" maxlength="60">
                            </div>

                            <div class="mb-3">
                                <label for="pesan" class="form-label fw-semibold">Pesan / Payload Uji XSS</label>
                                <textarea class="form-control font-monospace @error('pesan') is-invalid @enderror" id="pesan" name="pesan" rows="3" required minlength="3" maxlength="300">{{ old('pesan', "<script>alert('XSS')</script> Halo <b>Admin</b>!") }}</textarea>
                            </div>

                            <div class="d-flex gap-2 mb-3 flex-wrap">
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="document.getElementById('pesan').value='<script>alert(\'XSS\')</script> Uji Skrip'">
                                    Isi Payload &lt;script&gt;
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="document.getElementById('pesan').value='<img src=x onerror=alert(1)> Uji Onerror'">
                                    Isi Payload &lt;img onerror&gt;
                                </button>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-send-check me-1"></i> Kirim dengan CSRF & Proteksi XSS
                            </button>
                        </form>

                        @if(session('xss_result'))
                            @php($xssResult = session('xss_result'))
                            <div class="alert alert-success mt-3 mb-0">
                                <div class="fw-bold mb-2"><i class="bi bi-shield-check me-1"></i> Output Aman (Tidak Ada Script Dieksekusi):</div>
                                <div class="small mb-1"><strong>Pengirim:</strong> {{ $xssResult['nama_pengirim'] }}</div>
                                <div class="small mb-1"><strong>Output Escaped Blade (<code>@{{ ... }}</code>):</strong> <span class="bg-white px-2 py-1 rounded border d-inline-block">{{ $xssResult['raw_input'] }}</span></div>
                                <div class="small"><strong>Output Setelah <code>strip_tags()</code>:</strong> <span class="bg-white px-2 py-1 rounded border d-inline-block">{{ $xssResult['stripped_input'] }}</span></div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- 2. Ringkasan 5 Lapisan Keamanan -->
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="bi bi-list-check text-success me-2"></i>Ringkasan 5 Implementasi Keamanan
                        </h5>
                    </div>
                    <div class="card-body d-flex flex-column gap-3">
                        <div class="p-3 bg-light rounded border">
                            <div class="fw-bold text-dark">1. Pencegahan SQL Injection</div>
                            <div class="small text-muted mb-2">
                                Menggunakan Eloquent ORM (<code>Mahasiswa::where(...)</code>), Query Builder, dan Parameter Binding (<code>?</code>) agar input tidak pernah dieksekusi sebagai perintah SQL.
                            </div>
                            <a href="{{ route('sql-injection.demo') }}" class="btn btn-sm btn-outline-danger">Buka Simulasi SQL Injection</a>
                        </div>

                        <div class="p-3 bg-light rounded border">
                            <div class="fw-bold text-dark">2. Validasi Input Berlapis</div>
                            <div class="small text-muted">
                                Validasi Form Request (<code>StoreMahasiswaRequest</code>, <code>UpdateMahasiswaRequest</code>) dengan aturan <code>required</code>, <code>regex</code>, <code>min</code>, <code>max</code>, <code>email</code>, dan <code>unique</code>, serta validasi HTML5/AJAX di frontend.
                            </div>
                        </div>

                        <div class="p-3 bg-light rounded border">
                            <div class="fw-bold text-dark">3. Pencegahan XSS & 4. Proteksi CSRF</div>
                            <div class="small text-muted">
                                Blade auto-escaping <code>&#123;&#123; ... &#125;&#125;</code>, fungsi <code>escapeHtml()</code> di JavaScript, <code>SecurityHeadersMiddleware</code>, serta <code>&#64;csrf</code> token dan header <code>X-CSRF-TOKEN</code> pada seluruh form & AJAX.
                            </div>
                        </div>

                        <div class="p-3 bg-light rounded border">
                            <div class="fw-bold text-dark">5. Authentication & Authorization (RBAC)</div>
                            <div class="small text-muted mb-2">
                                Fitur Login/Register dengan hashing password (<code>Hash::make</code> + cast <code>hashed</code>), regenerasi session, middleware <code>auth</code>, middleware <code>role:admin</code>, dan <code>Gate::define('access-admin')</code>.
                            </div>
                            <div class="d-flex gap-2">
                                @auth
                                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-primary">Buka Dashboard</a>
                                    <a href="{{ route('admin.panel') }}" class="btn btn-sm btn-warning">Buka Panel Admin</a>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-sm btn-primary">Login Sekarang</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
