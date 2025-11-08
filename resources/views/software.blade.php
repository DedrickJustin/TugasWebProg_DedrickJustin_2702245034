<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Software Engineering - EduFun</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

  <nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold text-primary" href="{{ url('/') }}">EduFun</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link text-dark" href="/home">Home</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-primary fw-semibold" href="#" role="button" data-bs-toggle="dropdown">Category</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="/category/interactive">Interactive Multimedia</a></li>
              <li><a class="dropdown-item active" href="/category/software">Software Engineering</a></li>
            </ul>
          </li>
          <li class="nav-item"><a class="nav-link text-dark" href="/writers">Writers</a></li>
          <li class="nav-item"><a class="nav-link text-dark" href="/about">About Us</a></li>
          <li class="nav-item"><a class="nav-link text-dark" href="/popular">Popular</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <section class="py-5 flex-grow-1">
    <div class="container">
      <h4 class="fw-bold mb-4">Software Engineering</h4>
      <img src="img/dewaweb-blog-Apa-Itu-Software-Engineering-Jenis-Tugas-Skill-dan-Gajinya.webp" class="img-fluid rounded mb-3" alt="Software Engineering">
      <p class="text-muted small">14 May 2024 | by Bia</p>

      <p>
        Software Engineering adalah cabang ilmu komputer yang berfokus pada pengembangan, perancangan, 
        dan pemeliharaan perangkat lunak menggunakan prinsip-prinsip rekayasa. 
        Disiplin ini mencakup proses sistematis dalam membuat perangkat lunak yang efisien, 
        terukur, dan dapat diandalkan untuk memenuhi kebutuhan pengguna.
      </p>
      <p>
        Dalam dunia industri modern, Software Engineering sangat penting karena perangkat lunak menjadi 
        komponen inti di hampir setiap sistem digital. Mahasiswa di bidang ini belajar tentang metodologi 
        pengembangan seperti Agile, pengujian perangkat lunak, manajemen proyek, dan desain arsitektur sistem.  
      </p>
    </div>
  </section>

  <footer class="bg-dark text-white text-center py-3 mt-auto">
    <small>© EduFun 2025 | Web Programming | Dedrick Justin | 2702245034</small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
