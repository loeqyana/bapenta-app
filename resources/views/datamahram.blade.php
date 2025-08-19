<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Data Kartu Mahram</title>
  <link rel="stylesheet" href="{{ asset('build/assets/datamahram.css') }}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body>
  <div class="container">
    <header>
      <img src="{{ asset('img/logo.png') }}" class="logo" alt="Logo" />
      <h1><span>Go Visit!</span> UNIDA</h1>
      <nav>
        <ul>
          @auth
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Welcome Back, {{auth()->user()->nama_lengkap}}
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="#">Data Kunjungan</a></li>
              <li><a class="dropdown-item" href="datamahram">Data Kartu Mahram</a></li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <form action="/logout" method="post">
                  @csrf
                  <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right"></i>
                  Logout
                  </button>
                </form>
            </ul>
          </li>
          @else
          <li class="nav-item">
            <a href="/login" class="nav-link {{ ($active === "login") ? 'active' : ''}}"><i class="bi bi-box-arrow-in-right"></i>Login</a>
          </li>
          @endauth
        </ul>
      </nav>
    </header>

    <div class="filters">
      <input type="text" id="searchInput" placeholder="Search" name="search"/>
      <select id="categoryFilter">
        <option value="">All Types</option>
        <option value="ID">ID</option>
        <option value="Nama Wali Mahasiswi">Nama Wali Mahasiswi</option>
        <option value="Hubungan">Hubungan</option>
        <option value="Nama Mahasiswi">Nama Mahasiswi</option>
        <option value="Program Studi">Program Studi</option>
        <!-- Tambah sesuai kebutuhan -->
      </select>
      <button type="submit">Search</button>
    </div>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nama Wali Mahasiswi</th>
          <th>Hubungan</th>
          <th>Nama Mahasiswi</th>
          <th>Program Studi</th>
          <th>File</th>
          <th>Approved</th>
          <th>Admin</th>
        </tr>
      </thead>
      <tbody id="dataTable">
        @foreach ($mahrams as $data)
        <tr>
          <td>{{ str_pad($data->id, 7, '0', STR_PAD_LEFT) }}</td>
          <td>{{ $data->nama_ortu }}</td>
          <td>{{ $data->hubungan }}</td>
          <td>{{ $data->nama_mahasiswi }}</td>
          <td>{{ $data->prodi }}</td>
          <td class="file-icons">
            <a href="{{ asset($data->ktp_file) }}" target="_blank"><img src="{{ asset('img/KTP.png') }}" alt="KTP" /></a>
            <a href="{{ asset($data->kk_file) }}" target="_blank"><img src="{{ asset('img/kartueluarga.png') }}" alt="KK" /></a>
          </td>
          <td>
            @if ($data-> status == null)
              <a href="{{ route('mahram.approve', ['id' => $data->id, 'status' => 1]) }}" class="btn btn-success btn-sm me-1">
                <i class="bi bi-check-lg"></i>
              </a>
              <a href="{{ route('mahram.approve', ['id' => $data->id, 'status' => 0]) }}" class="btn btn-danger btn-sm"> 
                <i class="bi bi-x-lg"></i>
              </a>
            @else
                <span class="text-muted fst-italic">Sudah dikonfirmasi</span>
            @endif
          </td>
          <td>
            {{ $data->approved_by ?? '-' }}
          </td>
          <td>
            @if ($data->is_approved)
                <span class="text-muted">Approved</span>
            @else
                <span class="text-muted">Menunggu Persetujuan</span>
            @endif
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <script 
  src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous">
  </script>
</body>
</html>
