<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EduFun - Popular</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100 bg-light">

  <nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold text-primary" href="#">EduFun</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link text-dark" href="/home">Home</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-dark" href="#" role="button" data-bs-toggle="dropdown">Category</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="/category/interactive">Interactive Multimedia</a></li>
              <li><a class="dropdown-item" href="/category/software">Software Engineering</a></li>
            </ul>
          </li>
          <li class="nav-item"><a class="nav-link text-dark" href="/writers">Writers</a></li>
          <li class="nav-item"><a class="nav-link text-dark" href="/about">About Us</a></li>
          <li class="nav-item"><a class="nav-link active text-primary fw-semibold" href="/popular">Popular</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <section class="py-5 flex-grow-1">
    <div class="container">
      <h3 class="fw-bold mb-4">Popular</h3>

      <div class="card mb-4 border-0 shadow-sm">
        <div class="row g-0 align-items-center">
          <div class="col-md-4">
            <img src="img/2bqqeqi3hcewmy3a7fzkvdyigd6jc3sachvcdoaizecfr3dnitcq_3_0.png" class="img-fluid rounded-start" alt="Interactive Multimedia">
          </div>
          <div class="col-md-8">
            <div class="card-body">
              <h5 class="card-title fw-bold">Mengenal <span class="text-primary">Interactive Multimedia</span> dan Perannya dalam Dunia Pendidikan</h5>
              <p class="card-text"><small class="text-muted">14 May 2024 | by Sabrina</small></p>
              <p class="card-text">Interactive Multimedia adalah kombinasi dari berbagai elemen media seperti teks, gambar, video, dan suara yang diintegrasikan untuk menciptakan pengalaman interaktif bagi pengguna.</p>
              <a href="#" class="btn btn-primary btn-sm rounded-pill px-3">read more...</a>
            </div>
          </div>
        </div>
      </div>

      <div class="card mb-4 border-0 shadow-sm">
        <div class="row g-0 align-items-center">
          <div class="col-md-4">
            <img src="img/Desain Grafis dan Desain Multimedia - GAMELAB.ID (3).jpg" class="img-fluid rounded-start" alt="Interactive Multimedia Design">
          </div>
          <div class="col-md-8">
            <div class="card-body">
              <h5 class="card-title fw-bold">Prinsip Desain pada Interactive Multimedia</h5>
              <p class="card-text"><small class="text-muted">20 May 2024 | by Raka</small></p>
              <p class="card-text">Desain interaktif yang baik tidak hanya menarik secara visual, tapi juga memperhatikan kemudahan penggunaan (usability) dan interaktivitas agar pengguna aktif terlibat.</p>
              <a href="#" class="btn btn-primary btn-sm rounded-pill px-3">read more...</a>
            </div>
          </div>
        </div>
      </div>

      <div class="card mb-4 border-0 shadow-sm">
        <div class="row g-0 align-items-center">
          <div class="col-md-4">
            <img src="img/dewaweb-blog-Apa-Itu-Software-Engineering-Jenis-Tugas-Skill-dan-Gajinya.webp" class="img-fluid rounded-start" alt="Software Engineering">
          </div>
          <div class="col-md-8">
            <div class="card-body">
              <h5 class="card-title fw-bold">Apa Itu <span class="text-primary">Software Engineering</span>?</h5>
              <p class="card-text"><small class="text-muted">25 May 2024 | by Bia</small></p>
              <p class="card-text">Software Engineering merupakan disiplin ilmu yang menerapkan prinsip-prinsip rekayasa untuk menghasilkan perangkat lunak yang efisien, andal, dan mudah dipelihara.</p>
              <a href="#" class="btn btn-primary btn-sm rounded-pill px-3">read more...</a>
            </div>
          </div>
        </div>
      </div>

      <nav class="d-flex justify-content-center mt-4">
        <ul class="pagination">
          <li class="page-item active"><a class="page-link bg-primary border-0" href="#">1</a></li>
          <li class="page-item"><a class="page-link text-primary" href="#">2</a></li>
        </ul>
      </nav>
    </div>
  </section>

  <footer class="bg-dark text-white text-center py-3 mt-auto">
    <small>© EduFun 2025 | Web Programming | Dedrick Justin | 2702245034</small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
