<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Cetak Kartu Mahram</title>
  <link rel="stylesheet" href="{{ asset('build/assets/cetak.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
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

  <div class="container">
    <h1>Cetak Kartu Mahram</h1>

    <div class="card-preview" id="kartu">
      <div class="info">
        <p><strong>{{ str_pad($data->id, 3, '0', STR_PAD_LEFT) }}</strong></p>
        <p><strong>{{ $data['nama_ortu'] }} - {{ $data['hubungan'] }}</strong></p>
        <p>{{ $data['nama_mahasiswi'] }}</p>
        <p>{{ $data['prodi'] }}</p>
      </div>
    </div>

    <div class=button-container>
    <button id="downloadBtn" class="btn-download">Download</button>
    <button id="buatKartuBtn" class="btn-form">Buat Kartu Lagi</button>
    <button id="formBtn" class="btn-form">Daftar Kunjungan</button>
    </div>

  </div>

  <script >
    const button = document.getElementById("downloadBtn");
    const card = document.getElementById("kartu");
    const formBtn = document.getElementById("formBtn");
    const mahramBtn = document.getElementById("buatKartuBtn");

    button.addEventListener("click", function () {
        html2canvas(kartu, { scale: 2 }).then(function (canvas) {
            let link = document.createElement("a");
            link.download = "kartu-mahram.png";
            link.href = canvas.toDataURL("image/png");
            link.click();

            //tandai sudah download
            localStorage.setItem("kartuDownloaded", "yes");
        });
    });

    formBtn.addEventListener("click", function () {
        const downloaded = localStorage.getItem("kartuDownloaded");
        if (downloaded === "yes") {
            window.location.href = "/formkunjungan"; // Ganti dengan route sebenarnya
        } else {
            alert("Silakan download kartu Mahram terlebih dahulu sebelum melakukan daftar kunjungan.");
        }
    });

    mahramBtn.addEventListener("click", function() {
      const downloaded = localStorage.getItem("kartuDownloaded");
        if (downloaded === "yes") {
            //localStorage.removeItem("kartuDownloaded");
            window.location.href = "/formahram"; // Ganti dengan route sebenarnya
        } else {
            alert("Silakan download kartu Mahram terlebih dahulu sebelum membuat kartu mahram kembali.");
        }
    });

    // Opsional: reset status saat refresh halaman
    window.addEventListener("beforeunload", () => {
        localStorage.removeItem("kartuDownloaded");
    });

  </script>
</body>
</html>
