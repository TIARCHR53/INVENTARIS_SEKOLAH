<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- Penting untuk responsive -->
    <title>Inventaris Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Warna link aktif */
        .navbar-nav .nav-link.active {
            color: #0d6efd !important;  /* Biru */
            background: none !important;
        }

        /* Warna default */
        .navbar-nav .nav-link {
            color: #fff !important;
            transition: all 0.2s ease-in-out;
        }

        /* Hover effect */
        .navbar-nav .nav-link:hover {
            color: #0d6efd !important;
        }

        /* Pastikan tabel bisa di-scroll di layar kecil */
        .table-responsive {
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('barang.index') }}">🗃️ Inventaris Sekolah</a>

            <!-- Tombol hamburger untuk mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu collapsible -->
            <div class="collapse navbar-collapse" id="navbarMenu">
                <div class="navbar-nav ms-auto">
                    <a href="{{ route('barang.index') }}" 
                       class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                        Barang
                    </a>
                    <a href="{{ route('peminjaman.index') }}" 
                       class="nav-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                        Peminjaman
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Konten -->
    <div class="container mb-5">
        <div class="row">
            <div class="col-12">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
