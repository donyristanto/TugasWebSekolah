<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Form data buku tamu" />
    <title>{{ $entry->exists ? 'Edit Data Tamu' : 'Tambah Data Tamu' }} - Penerima Tamu</title>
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
                    @php
                        $requestedRecipient = (string) old('pihak_yg_dituju', $entry->pihak_yg_dituju ?? '');
                        $selectedRecipient = array_key_exists($requestedRecipient, $recipientOptions)
                            ? $requestedRecipient
                            : ($requestedRecipient !== '' ? '__other__' : '');
                        $otherRecipientValue = old('pihak_yg_lainnya', $selectedRecipient === '__other__' ? $requestedRecipient : '');
                    @endphp

                    <h1 class="mt-4">{{ $entry->exists ? 'Edit Data Tamu' : 'Tambah Data Tamu' }}</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.guestbook.index') }}">Data Buku Tamu</a></li>
                        <li class="breadcrumb-item active">{{ $entry->exists ? 'Edit Data' : 'Tambah Data' }}</li>
                    </ol>

                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <strong>Periksa kembali data yang diisi.</strong>
                            <ul class="mb-0 mt-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-{{ $entry->exists ? 'pen' : 'user-plus' }} me-1"></i>
                            {{ $entry->exists ? 'Perbarui informasi kunjungan' : 'Masukkan informasi kunjungan' }}
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ $entry->exists ? route('admin.guestbook.update', $entry) : route('admin.guestbook.store') }}">
                                @csrf
                                @if ($entry->exists)
                                    @method('PUT')
                                @endif

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label" for="nama">Nama <span class="text-danger">*</span></label>
                                        <input class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama"
                                            value="{{ old('nama', $entry->nama) }}" maxlength="120" required>
                                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="status_pengunjung">Status pengunjung <span class="text-danger">*</span></label>
                                        <input class="form-control @error('status_pengunjung') is-invalid @enderror" id="status_pengunjung" name="status_pengunjung"
                                            value="{{ old('status_pengunjung', $entry->status_pengunjung) }}" maxlength="80" required>
                                        @error('status_pengunjung') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label" for="alamat">Alamat <span class="text-danger">*</span></label>
                                        <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat"
                                            rows="3" maxlength="1000" required>{{ old('alamat', $entry->alamat) }}</textarea>
                                        @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="pihak_yg_dituju">Pihak yang dituju <span class="text-danger">*</span></label>
                                        <select class="form-select @error('pihak_yg_dituju') is-invalid @enderror" id="pihak_yg_dituju" name="pihak_yg_dituju" required>
                                            <option value="" disabled @selected($selectedRecipient === '')>Pilih pihak yang dituju</option>
                                            @foreach ($recipientOptions as $value => $label)
                                                <option value="{{ $value }}" @selected($selectedRecipient === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        @error('pihak_yg_dituju') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-6 {{ $selectedRecipient === '__other__' ? '' : 'd-none' }}" id="otherRecipientWrapper">
                                        <label class="form-label" for="pihak_yg_lainnya">Nama pihak yang dituju <span class="text-danger">*</span></label>
                                        <input class="form-control @error('pihak_yg_lainnya') is-invalid @enderror" id="pihak_yg_lainnya" name="pihak_yg_lainnya"
                                            value="{{ $otherRecipientValue }}" maxlength="120"
                                            {{ $selectedRecipient === '__other__' ? 'required' : 'disabled' }}>
                                        @error('pihak_yg_lainnya') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label" for="tujuan">Tujuan <span class="text-danger">*</span></label>
                                        <textarea class="form-control @error('tujuan') is-invalid @enderror" id="tujuan" name="tujuan"
                                            rows="3" maxlength="255" required>{{ old('tujuan', $entry->tujuan) }}</textarea>
                                        @error('tujuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label" for="keterangan">Keterangan <span class="text-secondary">(opsional)</span></label>
                                        <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan"
                                            rows="3" maxlength="2000">{{ old('keterangan', $entry->keterangan) }}</textarea>
                                        @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-12 d-flex justify-content-end gap-2">
                                        <a class="btn btn-secondary" href="{{ route('admin.guestbook.index') }}">Batal</a>
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fas fa-save me-1"></i>{{ $entry->exists ? 'Simpan Perubahan' : 'Simpan Data Tamu' }}
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </main>
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="small text-muted">&copy; {{ now()->format('Y') }} Sistem Penerima Tamu</div>
                </div>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('js/scripts.js') }}"></script>
    <script>
        const recipientSelect = document.getElementById('pihak_yg_dituju');
        const otherRecipientWrapper = document.getElementById('otherRecipientWrapper');
        const otherRecipientInput = document.getElementById('pihak_yg_lainnya');

        function toggleOtherRecipient() {
            const isOther = recipientSelect.value === '__other__';
            otherRecipientWrapper.classList.toggle('d-none', !isOther);
            otherRecipientInput.disabled = !isOther;
            otherRecipientInput.required = isOther;
        }

        recipientSelect.addEventListener('change', toggleOtherRecipient);
        toggleOtherRecipient();
    </script>
</body>

</html>
