<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Tour Guide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f8f5;">

<nav class="navbar navbar-dark bg-success py-3">
    <div class="container-fluid px-5">
        <a class="navbar-brand fw-bold fs-4">Dashboard Tour Guide</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-light rounded-pill px-4">Logout</button>
        </form>
    </div>
</nav>

<section class="container-fluid p-0">
    <div class="position-relative">
        <img src="https://images.unsplash.com/photo-1522199710521-72d69614c702"
             style="width:100%; height:330px; object-fit:cover; filter:brightness(55%);">

        <div class="position-absolute top-50 start-0 translate-middle-y text-white px-5">
            <h1 class="fw-bold display-5">Halo, {{ session('user_nama') }}</h1>
            <p class="fs-5">Kelola profil tour guide kamu agar bisa ditemukan wisatawan.</p>
        </div>
    </div>
</section>

<div class="container py-5">

    @if(session('success'))
        <div class="alert alert-success" id="notif">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow rounded-4 h-100">
                <div class="card-body p-4">
                    <h4 class="fw-bold">Tambah Profil Guide</h4>
                    <p class="text-muted">Isi nama, bahasa, kontak, harga, pengalaman, dan foto profil.</p>
                    <a href="/tour-guide-dashboard/tambah" class="btn btn-success rounded-pill px-4">Tambah Profil</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow rounded-4 h-100">
                <div class="card-body p-4">
                    <h4 class="fw-bold">Lihat Tour Guide</h4>
                    <p class="text-muted">Cek profil guide yang tampil di halaman wisatawan.</p>
                    <a href="/tour-guide" class="btn btn-outline-success rounded-pill px-4">Lihat Halaman</a>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== PROFIL GUIDE ===== --}}
    <h4 class="fw-bold mt-5 mb-3">Profil Guide</h4>

    <div class="row g-4">
        @forelse($guides as $guide)
            @php
                $foto = $guide->gambar
                    ? (\Illuminate\Support\Str::startsWith($guide->gambar, 'http') ? $guide->gambar : asset($guide->gambar))
                    : null;
            @endphp
            <div class="col-md-4">
                <div class="card border-0 shadow rounded-4 h-100 overflow-hidden">
                    @if($foto)
                        <img src="{{ $foto }}" alt="{{ $guide->nama_guide }}"
                             style="height:200px; object-fit:cover;">
                    @endif
                    <div class="card-body p-4">
                        <h4 class="fw-bold">{{ $guide->nama_guide }}</h4>
                        <p class="text-muted mb-1">{{ $guide->bahasa }}</p>
                        <p class="text-muted">Rp {{ number_format($guide->harga, 0, ',', '.') }}</p>

                        <a href="/tour-guide-dashboard/edit/{{ $guide->id }}"
                           class="btn btn-success rounded-pill px-4">Edit</a>

                        <form action="{{ route('tourguide.delete', $guide->id) }}" method="POST"
                              onsubmit="return confirm('Yakin hapus guide ini?')" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger rounded-pill px-4">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada profil guide.</p>
        @endforelse
    </div>

    {{-- ===== BOOKING MASUK ===== --}}
    <h4 class="fw-bold mt-5 mb-3">Booking Masuk</h4>

    <div class="card border-0 shadow rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Guide</th>
                            <th>Pemesan</th>
                            <th>Tanggal</th>
                            <th>Orang</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $b)
                            <tr>
                                <td class="ps-4">{{ $guideNames[$b->tour_guide_id] ?? '-' }}</td>
                                <td>
                                    {{ $b->nama_pemesan }}<br>
                                    <small class="text-muted">{{ $b->email }}</small>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($b->tanggal_booking)->format('d M Y') }}</td>
                                <td>{{ $b->jumlah_orang }}</td>
                                <td>Rp {{ number_format($b->total_harga, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge {{ $b->status === 'Lunas' ? 'bg-success' : 'bg-secondary' }}">{{ $b->status }}</span>
                                </td>
                                <td>
                                    @if($b->status === 'Lunas')
                                        <span class="badge bg-success">Sudah Dibayar</span>
                                    @else
                                        <span class="badge bg-info text-dark">{{ $b->status_pembayaran }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada booking masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script>
    setTimeout(() => document.getElementById('notif')?.remove(), 4000);
</script>

</body>
</html>