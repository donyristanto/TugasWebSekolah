<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Dashboard administrasi penerima tamu" />
    <title>Dashboard Penerima Tamu</title>
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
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
                    <li><a class="dropdown-item" href="{{ route('admin.guestbook.index') }}">Data Buku Tamu</a></li>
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
                        <a class="nav-link active" href="{{ route('admin.dashboard') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>Dashboard
                        </a>
                        <a class="nav-link" href="{{ route('admin.guestbook.index') }}">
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
                    <h1 class="mt-4">Dashboard Penerima Tamu</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Ringkasan aktivitas kunjungan</li>
                    </ol>

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Tutup"></button>
                        </div>
                    @endif

                    <div class="row" id="ringkasan">
                        <div class="col-xl-4 col-md-6">
                            <div class="card bg-primary text-white mb-4">
                                <div class="card-body">
                                    <div class="small">Total Kunjungan</div><strong class="fs-4">{{ number_format($totalEntries) }}</strong>
                                </div>
                                <div class="card-footer d-flex align-items-center justify-content-between">
                                    <span class="small text-white">Semua kunjungan tercatat</span><i class="fas fa-users"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <div class="card bg-success text-white mb-4">
                                <div class="card-body">
                                    <div class="small">Kunjungan Hari Ini</div><strong class="fs-4">{{ number_format($todayEntries) }}</strong>
                                </div>
                                <div class="card-footer d-flex align-items-center justify-content-between">
                                    <span class="small text-white">Tercatat sejak tengah malam</span><i class="fas fa-calendar-day"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <div class="card bg-info text-white mb-4">
                                <div class="card-body">
                                    <div class="small">Kunjungan Bulan Ini</div><strong class="fs-4">{{ number_format($monthEntries) }}</strong>
                                </div>
                                <div class="card-footer d-flex align-items-center justify-content-between">
                                    <span class="small text-white">Bulan berjalan</span><i class="fas fa-chart-line"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-8">
                            <div class="card mb-4">
                                <div class="card-header"><i class="fas fa-chart-area me-1"></i> Kunjungan 7 Hari Terakhir</div>
                                <div class="card-body"><canvas id="myAreaChart" width="100%" height="40"></canvas></div>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="card mb-4">
                                <div class="card-header"><i class="fas fa-book-open me-1"></i> Buku Tamu</div>
                                <div class="card-body">
                                    <p class="mb-3">Tabel kunjungan tersedia di halaman Data Buku Tamu.</p>
                                    <a class="btn btn-primary" href="{{ route('admin.guestbook.index') }}">
                                        <i class="fas fa-table me-1"></i> Buka Data Buku Tamu
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4">
                                <div class="card-header"><i class="fas fa-user-tag me-1"></i> Kunjungan berdasarkan Pihak yang Dituju</div>
                                <div class="card-body">
                                    @if (count($recipientChartLabels))
                                        <canvas id="recipientChart" height="90"></canvas>
                                    @else
                                        <p class="text-muted mb-0">Grafik akan menampilkan jumlah kunjungan untuk setiap pihak setelah data buku tamu masuk.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">&copy; {{ now()->format('Y') }} Sistem Penerima Tamu</div>
                        <div><span class="text-muted">Buku Tamu Digital</span></div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('js/scripts.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script>
        new Chart(document.getElementById('myAreaChart'), {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Jumlah kunjungan',
                    lineTension: 0.3,
                    backgroundColor: 'rgba(2,117,216,0.2)',
                    borderColor: 'rgba(2,117,216,1)',
                    pointRadius: 4,
                    data: @json($chartValues)
                }]
            },
            options: {
                scales: { yAxes: [{ ticks: { beginAtZero: true, precision: 0 } }] },
                legend: { display: false }
            }
        });

        @if (count($recipientChartLabels))
            new Chart(document.getElementById('recipientChart'), {
                type: 'bar',
                data: {
                    labels: @json($recipientChartLabels),
                    datasets: [{
                        label: 'Jumlah kunjungan',
                        backgroundColor: 'rgba(2,117,216,0.75)',
                        borderColor: 'rgba(2,117,216,1)',
                        borderWidth: 1,
                        data: @json($recipientChartValues)
                    }]
                },
                options: {
                    scales: { yAxes: [{ ticks: { beginAtZero: true, precision: 0 } }] },
                    legend: { display: false }
                }
            });
        @endif
    </script>
</body>

</html>
