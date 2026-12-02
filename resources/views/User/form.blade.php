<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Formulir buku tamu SMK PGRI Wlingi">
    <title>Isi Buku Tamu | SMK PGRI Wlingi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            min-width: 320px;
            min-height: 100vh;
            background: #f5f7fb;
        }

        .guestbook-card {
            border: 0;
            border-radius: .85rem;
            box-shadow: 0 8px 24px rgb(22 49 88 / 8%);
        }

        .guestbook-heading-icon {
            display: grid;
            width: 3rem;
            height: 3rem;
            place-items: center;
            border-radius: .75rem;
            background: #eaf1ff;
            color: #0d6efd;
            font-size: 1.3rem;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-xl bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('img/Logo.smk.png') }}" alt="Logo SMK PGRI Wlingi" width="60" height="55" class="me-2">
                <strong>SMK PGRI Wlingi</strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#guestbookNavbar"
                aria-controls="guestbookNavbar" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="guestbookNavbar">
                <ul class="navbar-nav mb-0">
                    <li class="nav-item"><a class="nav-link active fw-semibold text-primary" aria-current="page"
                        href="{{ route('home') }}">Isi Buku Tamu</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4 py-lg-5" style="max-width: 980px">
        <div class="mb-4">
            <div class="small text-primary text-uppercase fw-bold mb-2">Pencatatan Kunjungan</div>
            <h1 class="display-6 fw-bold mb-2">Isi Buku Tamu</h1>
            <p class="text-secondary mb-0">Silakan lengkapi informasi kunjungan Anda kepada pihak sekolah.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <strong>Data belum dapat dikirim.</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="card guestbook-card">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="guestbook-heading-icon"><i class="bi bi-person-vcard"></i></span>
                    <div>
                        <h2 class="h5 fw-bold mb-1">Informasi Pengunjung</h2>
                        <p class="small text-secondary mb-0"><span class="text-danger">*</span> Wajib diisi</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('public.guestbook.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="nama">Nama <span class="text-danger">*</span></label>
                            <input class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama"
                                value="{{ old('nama') }}" maxlength="120" autocomplete="name" placeholder="Contoh: Budi Santoso" required>
                            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="status_pengunjung">Status pengunjung <span class="text-danger">*</span></label>
                            <input class="form-control @error('status_pengunjung') is-invalid @enderror" id="status_pengunjung" name="status_pengunjung"
                                value="{{ old('status_pengunjung') }}" maxlength="80" placeholder="Contoh: Orang tua/wali, alumni, instansi" required>
                            @error('status_pengunjung') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" for="alamat">Alamat <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat"
                                rows="3" maxlength="1000" autocomplete="street-address" placeholder="Contoh: Jl. Merdeka No. 10, Wlingi" required>{{ old('alamat') }}</textarea>
                            @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" for="tujuan">Tujuan <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('tujuan') is-invalid @enderror" id="tujuan" name="tujuan"
                                rows="4" maxlength="255" placeholder="Contoh: Mengurus surat keterangan dan bertemu bagian Tata Usaha" required>{{ old('tujuan') }}</textarea>
                            @error('tujuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="pihak_yg_dituju">Pihak yang dituju <span class="text-danger">*</span></label>
                            <select class="form-select @error('pihak_yg_dituju') is-invalid @enderror" id="pihak_yg_dituju" name="pihak_yg_dituju" required>
                                <option value="" disabled @selected(!old('pihak_yg_dituju'))>Pilih pihak yang dituju</option>
                                @foreach ($recipientOptions as $value => $label)
                                    <option value="{{ $value }}" @selected(old('pihak_yg_dituju') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('pihak_yg_dituju') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 {{ old('pihak_yg_dituju') === '__other__' ? '' : 'd-none' }}" id="otherRecipientWrapper">
                            <label class="form-label fw-semibold" for="pihak_yg_lainnya">Nama pihak yang dituju <span class="text-danger">*</span></label>
                            <input class="form-control @error('pihak_yg_lainnya') is-invalid @enderror" id="pihak_yg_lainnya" name="pihak_yg_lainnya"
                                value="{{ old('pihak_yg_lainnya') }}" maxlength="120" placeholder="Contoh: Kepala Perpustakaan" {{ old('pihak_yg_dituju') === '__other__' ? 'required' : 'disabled' }}>
                            @error('pihak_yg_lainnya') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" for="keterangan">Keterangan <span class="text-secondary fw-normal">(opsional)</span></label>
                            <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan"
                                rows="3" maxlength="2000" placeholder="Contoh: Sudah membuat janji dengan pihak yang dituju">{{ old('keterangan') }}</textarea>
                            @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 d-flex flex-column flex-sm-row justify-content-between gap-2 pt-2">
                            <button class="btn btn-outline-secondary" type="reset">Kosongkan Form</button>
                            <button class="btn btn-primary px-4" type="submit">
                                Kirim Data <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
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
