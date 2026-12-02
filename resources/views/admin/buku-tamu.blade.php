<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Data buku tamu" />
    <title>Data Buku Tamu - Penerima Tamu</title>
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        #guestTable {
            width: 100%;
            table-layout: fixed;
        }

        #guestTable th,
        #guestTable td {
            padding: .45rem .35rem;
            overflow-wrap: anywhere;
            white-space: normal;
            vertical-align: middle;
            font-size: .75rem;
        }

        #guestTable th:nth-child(1) {
            width: 27%;
        }

        #guestTable th:nth-child(2) {
            width: 19%;
        }

        #guestTable th:nth-child(3) {
            width: 19%;
        }

        #guestTable th:nth-child(4) {
            width: 12%;
        }

        #guestTable th:nth-child(5) {
            width: 23%;
        }

        #guestTable .guest-details {
            display: block;
            margin-top: .2rem;
            color: #6c757d;
            font-size: .68rem;
        }

        #guestTable .guest-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .25rem;
            margin-top: .35rem;
        }

        #guestTable .guest-actions .btn {
            display: inline-flex;
            width: 26px;
            height: 26px;
            align-items: center;
            justify-content: center;
            padding: .15rem;
            font-size: .68rem;
        }

        #guestTable .guest-actions .guest-status-action {
            width: auto;
            padding-inline: .35rem;
        }

        #guestTable .guest-actions form {
            margin: 0;
        }

        @media (max-width: 575px) {
            .guestbook-search {
                width: 100%;
            }
        }
    </style>
</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="{{ route('admin.dashboard') }}">Penerima Tamu</a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" type="button"
            aria-label="Buka/tutup menu"><i class="fas fa-bars"></i></button>
        <div class="ms-auto me-3 text-white small d-none d-md-block">
            <i class="far fa-calendar-alt me-1"></i>{{ now()->translatedFormat('l, d F Y') }}
        </div>
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i> Admin</a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><span class="dropdown-item-text">Admin Resepsionis</span></li>
                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a></li>
                </ul>
            </li>
        </ul>
    </nav>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Menu Utama</div>
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>Dashboard
                        </a>
                        <a class="nav-link active" href="{{ route('admin.guestbook.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>Data Buku Tamu
                        </a>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Masuk sebagai:</div>Admin Resepsionis
                </div>
            </nav>
        </div>

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Data Buku Tamu</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Data Buku Tamu</li>
                    </ol>

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Tutup"></button>
                        </div>
                    @endif

                    <div class="card mb-4">
                        <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <span><i class="fas fa-book-open me-1"></i> Buku Tamu</span>
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <form class="guestbook-search" method="GET" action="{{ route('admin.guestbook.index') }}" role="search">
                                    <div class="input-group input-group-sm">
                                        <input class="form-control" type="search" name="q" value="{{ $search }}"
                                            placeholder="Cari nama tamu..." aria-label="Cari nama tamu">
                                        <button class="btn btn-primary" type="submit" aria-label="Cari"><i class="fas fa-search"></i></button>
                                        @if ($search !== '')
                                            <a class="btn btn-outline-secondary" href="{{ route('admin.guestbook.index') }}" aria-label="Hapus pencarian">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        @endif
                                    </div>
                                </form>
                                <a class="btn btn-sm btn-success" href="{{ route('admin.guestbook.create') }}">
                                    <i class="fas fa-plus me-1"></i>Tambah Data Tamu
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            @if ($entries->count())
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover align-middle" id="guestTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Tamu</th>
                                                <th>Bertemu Dengan</th>
                                                <th>Tujuan</th>
                                                <th>Masuk</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($entries as $entry)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $entry->nama }}</strong>
                                                        <span class="guest-details">{{ $entry->status_pengunjung ?: 'Pengunjung umum' }}</span>
                                                        @if ($entry->alamat)
                                                            <span class="guest-details">{{ $entry->alamat }}</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $entry->pihak_yg_dituju }}</td>
                                                    <td>
                                                        {{ $entry->tujuan }}
                                                        @if ($entry->keterangan)
                                                            <span class="guest-details">Keterangan: {{ $entry->keterangan }}</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $entry->waktu_kunjungan->timezone(config('app.timezone'))->format('H:i') }}</td>
                                                    <td>
                                                        <span class="badge bg-primary">Tercatat</span>
                                                        <div class="guest-actions">
                                                            <a class="btn btn-outline-primary" href="{{ route('admin.guestbook.edit', $entry) }}"
                                                                aria-label="Edit data {{ $entry->nama }}" title="Edit data">
                                                                <i class="fas fa-pen"></i>
                                                            </a>
                                                            <form method="POST" action="{{ route('admin.guestbook.destroy', $entry) }}"
                                                                onsubmit="return confirm('Hapus data tamu ini?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button class="btn btn-outline-danger" type="submit"
                                                                    aria-label="Hapus data {{ $entry->nama }}" title="Hapus data">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @if ($entries->hasPages())
                                    <div class="mt-3">{{ $entries->links() }}</div>
                                @endif
                            @else
                                <div class="alert alert-secondary mb-0" id="emptyGuests">
                                    Belum ada data tamu. Tambahkan melalui formulir pengunjung atau tombol Tambah Data Tamu.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </main>
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">&copy; {{ now()->format('Y') }} Sistem Penerima Tamu</div>
                        <a href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('js/scripts.js') }}"></script>
</body>

</html>
