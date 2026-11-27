@php
    $icons = [
        'Korban Bencana Alam' => 'bi-cloud-lightning-rain',
        'Panti Asuhan'        => 'bi-house-heart',
        'Pendidikan'          => 'bi-book',
        'Kesehatan'           => 'bi-heart-pulse',
        'Rumah Ibadah'        => 'bi-building',
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Donasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f5; }
        .hero { background: linear-gradient(135deg, #198754, #0f5132); color: #fff; padding: 60px 0 100px; }
        .card { border: 0; border-radius: 14px; box-shadow: 0 2px 10px rgba(0, 0, 0, .06); }
        .icon-box { width: 46px; height: 46px; border-radius: 12px; background: #e8f5ee; color: #198754;
                    display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
        .avatar { width: 38px; height: 38px; border-radius: 50%; background: #198754; color: #fff;
                  display: flex; align-items: center; justify-content: center; font-weight: 600; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark" style="background:#0f5132">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('donations.index') }}">
                <i class="bi bi-heart-fill me-1"></i> Portal Donasi
            </a>
            <div class="ms-auto">
                @if (session('is_admin'))
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-outline-light">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light">Login Admin</a>
                @endif
            </div>
        </div>
    </nav>

    <section class="hero text-center">
        <div class="container">
            <h2 class="fw-bold">Berbagi Kebaikan, Salurkan Sesuai Tujuan</h2>
            <p class="mb-4 opacity-75">Pilih ke mana donasi Anda ingin disalurkan, dan lihat perkembangannya di sini.</p>
            <a href="{{ route('donations.create') }}" class="btn btn-light btn-lg fw-semibold px-4">
                <i class="bi bi-heart me-1"></i> Donasi Sekarang
            </a>
        </div>
    </section>

    <div class="container" style="margin-top:-60px">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm">
                <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-box"><i class="bi bi-cash-coin"></i></div>
                    <div>
                        <small class="text-muted">Total Dana Terkumpul</small>
                        <h5 class="mb-0 fw-bold">Rp {{ number_format($total, 0, ',', '.') }}</h5>
                    </div>
                </div></div>
            </div>
            <div class="col-md-4">
                <div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-box"><i class="bi bi-people"></i></div>
                    <div>
                        <small class="text-muted">Jumlah Donasi</small>
                        <h5 class="mb-0 fw-bold">{{ $donations->count() }}</h5>
                    </div>
                </div></div>
            </div>
            <div class="col-md-4">
                <div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-box"><i class="bi bi-geo-alt"></i></div>
                    <div>
                        <small class="text-muted">Tujuan Penyaluran</small>
                        <h5 class="mb-0 fw-bold">{{ count(\App\Models\Donation::TUJUAN) }}</h5>
                    </div>
                </div></div>
            </div>
        </div>

        <h5 class="fw-bold mb-3">Penyaluran per Tujuan</h5>
        <div class="row g-3 mb-4">
            @foreach (\App\Models\Donation::TUJUAN as $t)
                @php
                    $jumlah = $perTujuan[$t] ?? 0;
                    $persen = $total > 0 ? round($jumlah / $total * 100) : 0;
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100"><div class="card-body">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="icon-box"><i class="bi {{ $icons[$t] ?? 'bi-heart' }}"></i></div>
                            <div>
                                <div class="fw-semibold">{{ $t }}</div>
                                <small class="text-muted">Rp {{ number_format($jumlah, 0, ',', '.') }}</small>
                            </div>
                        </div>
                        <div class="progress" style="height:8px">
                            <div class="progress-bar bg-success" style="width: {{ $persen }}%"></div>
                        </div>
                        <small class="text-muted">{{ $persen }}% dari total donasi</small>
                    </div></div>
                </div>
            @endforeach
        </div>

        <div class="card mb-5">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Daftar Donasi</h5>
                    <a href="{{ route('donations.create') }}" class="btn btn-success">
                        <i class="bi bi-plus-lg"></i> Donasi Baru
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Donatur</th>
                                <th>Tujuan</th>
                                <th>Nominal</th>
                                <th>Pesan</th>
                                @if (session('is_admin'))
                                    <th>Bukti</th>
                                    <th class="text-end">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($donations as $d)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar">{{ strtoupper(mb_substr($d->donor_name, 0, 1)) }}</div>
                                            <div>
                                                <div class="fw-semibold">{{ $d->donor_name }}</div>
                                                <small class="text-muted">{{ $d->created_at->format('d M Y') }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-success-subtle text-success-emphasis">{{ $d->tujuan }}</span></td>
                                    <td class="fw-semibold">Rp {{ number_format($d->amount, 0, ',', '.') }}</td>
                                    <td class="text-muted">{{ \Illuminate\Support\Str::limit($d->message, 40) ?: '-' }}</td>
                                    @if (session('is_admin'))
                                        <td>
                                            @if ($d->bukti)
                                                <a href="{{ asset('storage/' . $d->bukti) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                                    <i class="bi bi-image"></i> Lihat
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('donations.edit', $d) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('donations.destroy', $d) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Hapus donasi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ session('is_admin') ? 6 : 4 }}" class="text-center text-muted py-5">
                                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                        Belum ada donasi. Jadilah yang pertama.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center text-muted small pb-4">&copy; {{ date('Y') }} Portal Donasi</footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>