<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Interactive Multimedia - EduFun</title>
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
              <li><a class="dropdown-item active" href="/category/interactive">Interactive Multimedia</a></li>
              <li><a class="dropdown-item" href="/category/software">Software Engineering</a></li>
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
      <h4 class="fw-bold mb-4">Interactive Multimedia</h4>
      <img src="img/2bqqeqi3hcewmy3a7fzkvdyigd6jc3sachvcdoaizecfr3dnitcq_3_0.png" class="img-fluid rounded mb-3" alt="Interactive Multimedia">
      <p class="text-muted small">14 May 2024 | by Sabrina</p>

      <p>
        Interactive Multimedia merupakan kombinasi dari berbagai elemen media seperti teks, gambar, video, dan suara 
        yang digunakan untuk menciptakan pengalaman belajar yang lebih menarik dan interaktif. 
        Mahasiswa dapat berpartisipasi aktif dalam proses belajar dengan menggunakan media interaktif seperti animasi, 
        simulasi, atau aplikasi berbasis multimedia.
      </p>
      <p>
        Tujuan dari Interactive Multimedia adalah untuk meningkatkan pemahaman pengguna terhadap suatu materi 
        dengan cara visual dan interaktif. Selain itu, multimedia interaktif juga membantu meningkatkan kreativitas 
        dan kemampuan berpikir kritis dalam mengembangkan solusi visual dan komunikasi digital.
      </p>
    </div>
  </section>

  <footer class="bg-dark text-white text-center py-3 mt-auto">
    <small>© EduFun 2025 | Web Programming | Dedrick Justin | 2702245034</small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
