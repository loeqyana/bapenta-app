<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Go Visit! UNIDA</title>
  <link rel="stylesheet" href="{{ asset('build/assets/admin.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
  <div class="overlay">
    <div class="navbar">
      <div class="logo-title">
        <img src="{{ asset('img/logo.png') }}" alt="Logo" class="logo">
        <h1 class="title">Go Visit! <span>UNIDA</span></h1>
      </div>
      <div class="nav-links">
        <a href="utama">Home</a>
        <a href="#">About Us</a>
        <a href="admin">Admin</a>
      </div>
    </div>

    <div class="main-content">
      <a href="login" class="card">
        <i class="fas fa-user-shield"></i>
        <p>Satpam</p>
      </a>
      <a href="login" class="card">
        <i class="fas fa-user"></i>
        <p>Bapenta</p>
      </a>
    </div>
  </div>
</body>
</html>
