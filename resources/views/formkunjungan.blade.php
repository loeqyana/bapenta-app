<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('build/assets/formkunjungan.css') }}">
    <title>formkunjungan</title>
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
    <div class="container">
      <div class="left-panel">
        <img src="{{ asset('img/resepsionis.jpeg') }}" alt="Reception">
      </div>

      @if(session('success'))
      <script>alert("{{ session('success') }}");</script>
      @endif

      <div class="right-panel">
        <h2>Formulir Kunjungan</h2>
        <form id="formKunjungan" action="{{ route('submit.form') }}" method="POST" enctype="multipart/form-data">
          @csrf 
          <label>Nomor Kartu Mahram</label>
          <input type="text" name="id_mahram" value="{{ old('id_mahram') }}">

          <label>Semester</label>
          <input type="text" name="semester" value="{{ old('semester') }}">

          <label>Kamar</label>
          <input type="text" name="kamar" value="{{ old('kamar') }}">
          <small>**tuliskan Gedung Kamar Mahasiswi secara lengkap & jelas (tidak disingkat)</small>
          <br>

          <button type="submit">Kunjungi</button>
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

  <script src="formkunjungan.js"></script>
</body>
</html>