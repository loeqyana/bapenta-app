<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register - Go Visit! UNIDA</title>
  <link rel="stylesheet" href="{{ asset('build/assets/register.css') }}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body>
  <div class="container">
    <div class="form-box">
      <h2>REGISTER</h2>
      <div class="form_group">
        <form id="registerForm" action="/register" method="post">
          @csrf
          <input type="text" name="nama_lengkap" id="nama" placeholder="nama_lengkap" required value="{{ old('nama_lengkap') }}" class="@error('nama_lengkap') is-invalid @enderror">
           @error('nama_lengkap')
            <div class="invalid-feedback">
              {{$message}}
            </div>
          @enderror
      
          <input type="text" name="username" id="username" placeholder="username" required value="{{ old('username') }}" class="@error('username') is-invalid @enderror" >
          @error('username')
            <div class="invalid-feedback">
              {{$message}}
            </div>
          @enderror
        
          <input type="password" name="password" id="password" placeholder="password" required class="@error('password') is-invalid @enderror">
           @error('password')
            <div class="invalid-feedback">
              {{$message}}
            </div>
          @enderror
        <button type="submit">REGISTER</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
