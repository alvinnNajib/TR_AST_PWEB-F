<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($donation) ? 'Edit Donasi' : 'Donasi Baru' }} - Portal Donasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f5; }
        .card { border: 0; border-radius: 14px; box-shadow: 0 2px 10px rgba(0, 0, 0, .06); }
        .card-header-green { background: linear-gradient(135deg, #198754, #0f5132); color: #fff;
                             border-radius: 14px 14px 0 0; padding: 20px 24px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark mb-4" style="background:#0f5132">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('donations.index') }}">
                <i class="bi bi-heart-fill me-1"></i> Portal Donasi
            </a>
        </div>
    </nav>

    <div class="container pb-5" style="max-width: 560px;">

        @unless (isset($donation))
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-2"><i class="bi bi-bank me-1"></i> Tujuan Transfer</h6>
                    <p class="small text-muted mb-2">
                        Transfer terlebih dahulu ke salah satu rekening berikut, lalu unggah bukti transfernya pada form di bawah.
                    </p>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>Bank BCA</span><strong>1234 5678 90</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>Bank BRI</span><strong>0987 6543 21</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>Bank Mandiri</span><strong>1122 3344 55</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>DANA</span><strong>0812 3456 7890</strong>
                        </li>
                    </ul>
                    <small class="text-muted">a.n. Yayasan Portal Donasi (data contoh)</small>
                </div>
            </div>
        @endunless

        <div class="card">
            <div class="card-header-green">
                <h5 class="mb-1">{{ isset($donation) ? 'Edit Donasi' : 'Form Donasi' }}</h5>
                <small class="opacity-75">Pilih tujuan penyaluran, lalu isi nominal donasi Anda.</small>
            </div>

            <div class="card-body p-4">
                <form action="{{ isset($donation) ? route('donations.update', $donation) : route('donations.store') }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @if (isset($donation))
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Donatur</label>
                        <input type="text" name="donor_name" value="{{ old('donor_name', $donation->donor_name ?? '') }}"
                               class="form-control @error('donor_name') is-invalid @enderror" placeholder="Nama lengkap">
                        @error('donor_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Disalurkan Untuk</label>
                        <select name="tujuan" class="form-select @error('tujuan') is-invalid @enderror">
                            <option value="">-- Pilih tujuan --</option>
                            @foreach (\App\Models\Donation::TUJUAN as $t)
                                <option value="{{ $t }}" {{ old('tujuan', $donation->tujuan ?? '') == $t ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                        @error('tujuan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nominal Donasi</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="amount" value="{{ old('amount', $donation->amount ?? '') }}"
                                   class="form-control @error('amount') is-invalid @enderror" placeholder="Minimal 1.000">
                            @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pesan / Doa (opsional)</label>
                        <textarea name="message" rows="3" class="form-control"
                                  placeholder="Tulis pesan untuk penerima donasi">{{ old('message', $donation->message ?? '') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Bukti Transfer</label>
                        <input type="file" name="bukti" accept="image/*"
                               class="form-control @error('bukti') is-invalid @enderror">
                        @error('bukti')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <small class="text-muted">
                            Format gambar (JPG/PNG), maksimal 2 MB.
                            @if (isset($donation) && $donation->bukti)
                                Bukti saat ini: <a href="{{ asset('storage/' . $donation->bukti) }}" target="_blank">lihat</a>.
                                Kosongkan jika tidak diganti.
                            @endif
                        </small>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success flex-grow-1">
                            <i class="bi bi-heart me-1"></i> Simpan
                        </button>
                        <a href="{{ route('donations.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>