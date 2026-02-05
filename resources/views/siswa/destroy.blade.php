<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Hapus Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

    <h4>Konfirmasi Hapus Data</h4>
    <p>Apakah kamu yakin ingin menghapus data siswa berikut?</p>

    <ul>
        <li><strong>NIS:</strong> {{ $siswa->nis }}</li>
        <li><strong>Nama:</strong> {{ $siswa->nama }}</li>
        <li><strong>Kelas:</strong> {{ $siswa->kelas->nama_kelas }}</li>
        <li><strong>Jenis Kelamin:</strong> {{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</li>
    </ul>

    <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST">
        @csrf
        @method('DELETE')

        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
            Batal
        </a>

        <button type="submit" class="btn btn-danger">
            Ya, Hapus
        </button>
    </form>

</div>
</body>
</html>
