<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('build/assets/login.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>Login</title>
</head>
<body>
  <div class="header">
    <img src="{{ asset('img/logo.png') }}" alt="Logo">
    <h1>Go Visit! <span>UNIDA</span></h1>
  </div>

  <div class="navbar">
    <a href="utama">Home</a>
    <a href="#">About Us</a>
  </div>


  <div class="container">
    
  @if(session()->has('success')) 
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-top: 80px">
      {{session('success')}}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if(session()->has('loginError')) 
    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="margin-top: 80px">
      {{session('loginError')}}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

    <div class="login-box">
      <h2>LOGIN</h2>
      <form action="/login" method="post">
        @csrf
        <input type="text" name="username" id="username" placeholder="username" autofocus required value="{{ old('username') }}" class="@error('username') is-invalid @enderror" >
          @error('username')
            <div class="invalid-feedback">
              {{$message}}
            </div>
          @enderror

        <input type="password" name="password" id="password" placeholder="password" required>
        <button type="submit">Login</button>
        @if(session('error'))
            <p style="color:red">{{ session('error') }}</p>
        @endif
        <p>Do you have an account?
          <a href="register" style="color: #FFCCFF; text-decoration: underline;">Register Here!</a>
        </p>
      </form>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>