<!DOCTYPE html>
<html>
<head>
    <title>Edit Profil Tour Guide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f8f5;">

<nav class="navbar navbar-dark bg-success py-3">
    <div class="container-fluid px-5">
        <a class="navbar-brand fw-bold fs-4">Edit Profil Tour Guide</a>
        <a href="/tour-guide-dashboard" class="btn btn-light rounded-pill px-4">Kembali</a>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card border-0 shadow rounded-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4">Edit Profil Guide</h4>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('tourguide.update', $guide->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Guide</label>
                            <input type="text" name="nama_guide" class="form-control"
                                   value="{{ old('nama_guide', $guide->nama_guide) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Bahasa</label>
                            <input type="text" name="bahasa" class="form-control"
                                   value="{{ old('bahasa', $guide->bahasa) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kontak</label>
                            <input type="text" name="kontak" class="form-control"
                                   value="{{ old('kontak', $guide->kontak) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga</label>
                            <input type="number" name="harga" class="form-control"
                                   value="{{ old('harga', $guide->harga) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pengalaman</label>
                            <input type="text" name="pengalaman" class="form-control"
                                   value="{{ old('pengalaman', $guide->pengalaman) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" rows="4" class="form-control" required>{{ old('deskripsi', $guide->deskripsi) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label d-block">Foto Saat Ini</label>
                            @if($guide->gambar)
                                <img src="{{ \Illuminate\Support\Str::startsWith($guide->gambar, 'http') ? $guide->gambar : asset($guide->gambar) }}"
                                     alt="Foto guide" class="rounded-3 mb-2" style="height:120px; object-fit:cover;">
                            @endif
                            <input type="file" name="gambar" class="form-control" accept="image/*">
                            <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
                        </div>

                        <button type="submit" class="btn btn-success rounded-pill px-4">Simpan Perubahan</button>
                        <a href="/tour-guide-dashboard" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>