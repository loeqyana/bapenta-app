<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('build/assets/formahram.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>formahram</title>
</head>
<body>
  <header>
    <div class="logo"> <img src="{{ asset('img/logo.png') }}" alt="Logo UNIDA"> <span>Go Visit! <strong>UNIDA</strong></span></div>
    <nav>
      <a href="utama">Home</a>
      <a href="#">About Us</a>
      <a href="admin">Admin</a>
    </nav>
  </header>

  <main>
    <div class="container mt-4">
      @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          {{ session('error') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif
    </div>
    <div class="container">
      <div class="left-panel">
        <img src="{{ asset('img/resepsionis.jpeg') }}" alt="Reception">
      </div>
      <div class="right-panel">
        <h2>Formulir Pembuatan<br>Kartu Mahram</h2>
        <form id="formMahram" action="{{ route('form.submit') }}" method="POST" enctype="multipart/form-data">
          @csrf 
          <label>Nama Orang Tua</label>
          <input type="text" name="nama_ortu" value="{{ old('nama_ortu') }}">

          <label>Hubungan</label>
          <input type="text" name="hubungan" value="{{ old('hubungan') }}">

          <label>Nama Mahasiswi</label>
          <input type="text" name="nama_mahasiswi" value="{{ old('nama_mahasiswi') }}">

          <label>Program Studi**</label>
          <input type="text" name="prodi" value="{{ old('prodi') }}">
          <small>**tuliskan program studi anda secara jelas (tidak disingkat)</small>

          <div class="file-group">
            <div>
              <label>Kartu Keluarga</label>
              <input type="file" name="kk" required>
            </div>
            <div>
              <label>KTP Orang Tua</label>
              <input type="file" name="ktp" required>
            </div>
          </div>

          <button type="submit">Cetak</button>
        </form>
        <p class="note">*Memiliki Kartu Mahram sebagai syarat wajib untuk mengisi formulir kunjungan walimahasiswi</p>
      </div>
    </div>
  </main>

  <footer>
    <section class="contact">
      <h3>Hubungi Kami</h3>
      <p><strong>Alamat :</strong><br>Universitas Darussalam Gontor (Kampus Mantingan)<br>Jl. Raya Ngawi - Solo, Dadung, Sambi­rejo, Kec. Mantingan, Kabupaten Ngawi, Jawa Timur 63257, Indonesia</p>
      <p><strong>Whatsapp :</strong><br>+62 881-0361-54369</p>
      <p><strong>Email :</strong><br>bapentaunida@gmail.com</p>
    </section>
  </footer>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  <script src="formahram.js"></script>
</body>
</html>