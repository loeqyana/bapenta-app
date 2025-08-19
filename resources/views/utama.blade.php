<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Go Visit UNIDA</title>
  <link rel="stylesheet" href="{{ asset('build/assets/style.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
  <header class="main-header">
    <div class="navbar">
      <div class="logo">
        <img src="{{ asset('img/logo.png') }}" alt="Logo Bapenta">
        <span>Go Visit! <span class="highlight">UNIDA</span></span>
      </div>
      <div class="nav">
        <ul id="nav-items">
          <li><a href="utama">Home</a></li>
          <li><a href="#">About Us</a></li>
          <li><a href="admin">Admin</a></li>
      </div>
    </div>
    <div class="hero">
      <h1>SELAMAT DATANG DI BAPENTA UNIDA</h1>
      <div class="main-content">
        <a href="formahram" class="card">
          <p>Buat Kartu Mahram</p>
        </a>
        <a href="formkunjungan" class="card">
          <p>Punya Kartu Mahram</p>
        </a>
        <a href="cekartu" class="card">
          <p>Cek Status Kartu</p>
        </a>
      </div>
    </div>
  </header>

  <section class="campus-event">
    <h2>Campus Event</h2>
    <br>
    <br>
    <div class="calendar-container">
    <div class="calendar-header">
      <button id="prevMonth">&lt;</button>
      <span class="calendar-title" id="calendarTitle"></span>
      <button id="nextMonth">&gt;</button>
    </div>
    <table class="calendar">
      <thead>
        <tr>
          <th>Su</th><th>Mo</th><th>Tu</th><th>We</th><th>Th</th><th>Fr</th><th>Sa</th>
        </tr>
      </thead>
      <tbody id="calendarBody"></tbody>
    </table>
  </div>
  </section>

  <div id="colorPicker" class="hidden">
  <div class="pilihan acara_kampus" data-color="#F9C6B0"></div>
  <div class="pilihan acara_prodi" data-color="#BCE3D4"></div>
  <div class="pilihan masa_ujian" data-color="#D6C7E4"></div>
  <div class="pilihan masa_liburan" data-color="#F7E6A7"></div>
</div>

  <footer>
    <section class="contact">
      <h3>Hubungi Kami</h3>
      <p><strong>Alamat :</strong><br>Universitas Darussalam Gontor (Kampus Mantingan)<br>Jl. Raya Ngawi - Solo, Dadung, Sambi­rejo, Kec. Mantingan, Kabupaten Ngawi, Jawa Timur 63257, Indonesia</p>
      <p><strong>Whatsapp :</strong><br>+62 881-0361-54369</p>
      <p><strong>Email :</strong><br>bapentaunida@gmail.com</p>
    </section>
  </footer>

  <script>
    const calendarBody = document.getElementById('calendarBody');
    const calendarTitle = document.getElementById('calendarTitle');
    const prevMonth = document.getElementById('prevMonth');
    const nextMonth = document.getElementById('nextMonth');
    let current = new Date();

    function renderCalendar(date) {
      const year = date.getFullYear();
      const month = date.getMonth();
      const firstDay = new Date(year, month, 1);
      const lastDay = new Date(year, month + 1, 0);
      const today = new Date();
      calendarTitle.textContent = `${date.toLocaleString('default', { month: 'long' })} ${year}`;

      let html = '';
      let day = 1 - firstDay.getDay();
      for (let i = 0; i < 6; i++) {
          html += '<tr>';
          for (let j = 0; j < 7; j++, day++) {
              const thisDate = new Date(year, month, day);
              let classes = [];
              if (thisDate.getMonth() !== month) {
              classes.push('inactive');
          }
          if (
              thisDate.getDate() === today.getDate() &&
              thisDate.getMonth() === today.getMonth() &&
              thisDate.getFullYear() === today.getFullYear() &&
              thisDate.getMonth() === month
          ) {
              classes.push('today');
          }
          html += `<td class="${classes.join(' ')}">${thisDate.getMonth() === month ? thisDate.getDate() : ''}</td>`;
      }
      html += '</tr>';
      if (day > lastDay.getDate()) break;
      }
      calendarBody.innerHTML = html;
    }

    prevMonth.onclick = () => {
        current.setMonth(current.getMonth() - 1);
        renderCalendar(current);
    };
    nextMonth.onclick = () => {
        current.setMonth(current.getMonth() + 1);
        renderCalendar(current);
    };

    renderCalendar(current);
  </script>
</body>
</html>
