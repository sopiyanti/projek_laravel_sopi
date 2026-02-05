<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>create siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="{{ asset('css/tmbhsiswa.css') }}" rel="stylesheet">
  </head>
  <body>
    <div class="container">
      <h3>Tambah Siswa</h3>
      
      <form action="{{ route('siswa.store') }}" method="post">
        @csrf
        
        <!-- NIS -->
        <div class="mb-3">
          <label for="nis" class="form-label">NIS</label>
          <input type="text" class="form-control" id="nis" name="nis">
        </div>
        
        <!-- KELAS SELECT -->
        <div class="mb-3">
          <label class="form-label">Kelas</label>
          <select name="id_kelas" class="form-select">
            <option value="">-- Pilih Kelas --</option>
            @foreach ($kelas as $k)
            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
            @endforeach
          </select>
        </div>
        
        <!-- NAMA -->
        <div class="mb-3">
          <label for="nama" class="form-label">Nama</label>
          <input type="text" class="form-control" id="nama" name="nama">
        </div>
        
        <!-- JENIS KELAMIN RADIO -->
        <div class="mb-3">
          <label class="form-label d-block">Jenis Kelamin</label>
          
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="jenis_kelamin" value="L" id="jkL">
            <label class="form-check-label" for="jkL">Laki-laki</label>
          </div>
          
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="jenis_kelamin" value="P" id="jkP">
            <label class="form-check-label" for="jkP">Perempuan</label>
          </div>
        </div> <!-- TUTUP DIV INI YANG SALAH POSISI -->
        
        <!-- ALAMAT -->
        <div class="mb-3">
          <label for="alamat" class="form-label">Alamat</label>
          <input type="text" class="form-control" id="alamat" name="alamat">
        </div>
        
        <!-- NO TELEPON -->
        <div class="mb-3">
          <label for="no_telp" class="form-label">No Telepon</label>
          <input type="text" class="form-control" id="no_telp" name="no_telp">
        </div>
        
        <button type="submit" class="btn btn-primary">Simpan</button>
      </form>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>