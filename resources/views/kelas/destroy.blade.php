<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Hapus Data Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

    <h4>Konfirmasi Hapus Data</h4>
    <p>Apakah kamu yakin ingin menghapus data kelas berikut?</p>

    <ul>
        <li><strong>Nama Kelas:</strong> {{ $kelas->nama_kelas }}</li>
        <li><strong>Jurusan:</strong> {{ $kelas->jurusan }}</li>
    </ul>

    <form action="{{ route('kelas.destroy', $kelas->id) }}" method="POST">
        @csrf
        @method('DELETE')

        <a href="{{ route('kelas.index') }}" class="btn btn-secondary">
            Batal
        </a>

        <button type="submit" class="btn btn-danger">
            Ya, Hapus
        </button>
    </form>

</div>
</body>
</html>