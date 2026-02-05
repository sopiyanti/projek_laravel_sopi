<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
      <link href="{{ asset('css/style.css') }}" rel="stylesheet">
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Data Siswa</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('kelas.*') ? 'active fw-bold' : '' }}"
             href="{{ route('kelas.index') }}">
            Data Kelas
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('siswa.*') ? 'active fw-bold' : '' }}"
             href="{{ route('siswa.index') }}">
            Data Siswa
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
    <div class="container">
  <!-- Content here -->
      <a href="{{route('siswa.create')}}" class="btn btn-primary">Tambah Siswa</a>
      <table class="table">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">NIS</th>
      <th scope="col">Kelas</th>
      <th scope="col">Nama</th>
      <th scope="col">Jenis Kelamin</th>
      <th scope="col">Alamat</th>
      <th scope="col">No Telepon</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
<tbody>
@foreach ($data as $dt)
<tr>
    <th scope="row">{{ $loop->iteration }}</th>
    <td>{{ $dt->nis }}</td>
    <td>{{ $dt->kelas->nama_kelas }}</td>
    <td>{{ $dt->nama }}</td>
    @if($dt->jenis_kelamin == 'L')
     <td>Laki-laki</td>
     @else
     <td>Perempuan</td>
     @endif
    <td>{{ $dt->alamat}}</td>
    <td>{{ $dt->no_telp}}</td>
      <td>
  <!-- Button Edit -->
 <a href="{{ route('siswa.edit', $dt->id) }}" class="btn btn-warning btn-sm">
    Edit
</a>

  <!-- Button Hapus -->
  <form action="{{ route('siswa.destroy', $dt->id) }}" method="POST" style="display:inline">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger btn-sm"
      onclick="return confirm('Yakin ingin menghapus data ini?')">
      Hapus
    </button>
  </form>
</td>

    </tr>
    @endforeach
  </tbody>
</table>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>