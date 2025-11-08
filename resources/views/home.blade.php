<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EduFun - Category</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold text-primary" href="#">EduFun</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link text-dark link-primary link-underline-opacity-0 link-underline-opacity-100-hover" href="/home">Home</a>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle active text-dark link-primary link-underline-opacity-0 link-underline-opacity-100-hover" href="#" role="button" data-bs-toggle="dropdown">Category</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="/category/interactive">Interactive Multimedia</a></li>
              <li><a class="dropdown-item" href="/category/software">Software Engineering</a></li>
            </ul>
          </li>

          <li class="nav-item">
            <a class="nav-link text-dark link-primary link-underline-opacity-0 link-underline-opacity-100-hover" href="/writers">Writers</a>
          </li>

          <li class="nav-item">
            <a class="nav-link text-dark link-primary link-underline-opacity-0 link-underline-opacity-100-hover" href="/about">About Us</a>
          </li>

          <li class="nav-item">
            <a class="nav-link text-dark link-primary link-underline-opacity-0 link-underline-opacity-100-hover" href="/popular">Popular</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container-fluid p-0">
    <img src="{{ asset('img/photo-1571260899304-425eee4c7efc.avif') }}" 
         class="img-fluid w-100" 
         style="height: 400px; object-fit: cover;" 
         alt="Hero">
  </div>

  <div class="container my-5">

    <div class="card mb-4 shadow-sm border-0">
      <div class="row g-0 align-items-center">
        <div class="col-md-4">
          <img src="img/2bqqeqi3hcewmy3a7fzkvdyigd6jc3sachvcdoaizecfr3dnitcq_3_0.png" 
               class="img-fluid rounded-start" 
               alt="Interactive Multimedia">
        </div>
        <div class="col-md-8">
          <div class="card-body">
            <h5 class="card-title fw-bold">Interactive Multimedia</h5>
            <p class="card-text"><small class="text-muted">14 May 2024 | by Sabrina</small></p>
            <p class="card-text">
              Mata kuliah Interactive Multimedia membahas desain dan pengembangan media digital interaktif 
              seperti animasi, video, dan aplikasi multimedia yang melibatkan pengalaman pengguna secara aktif.
            </p>
            <a href="#" class="btn btn-primary btn-sm rounded-pill px-3">read more...</a>
          </div>
        </div>
      </div>
    </div>

    <div class="card mb-4 shadow-sm border-0">
      <div class="row g-0 align-items-center">
        <div class="col-md-4">
          <img src="img/dewaweb-blog-Apa-Itu-Software-Engineering-Jenis-Tugas-Skill-dan-Gajinya.webp" 
               class="img-fluid rounded-start" 
               alt="Software Engineering">
        </div>
        <div class="col-md-8">
          <div class="card-body">
            <h5 class="card-title fw-bold">Software Engineering</h5>
            <p class="card-text"><small class="text-muted">14 May 2024 | by Bia</small></p>
            <p class="card-text">
              Software Engineering berfokus pada penerapan prinsip rekayasa dalam pengembangan perangkat lunak, 
              termasuk perencanaan, desain, pengujian, dan pemeliharaan sistem agar efisien dan dapat diandalkan.
            </p>
            <a href="#" class="btn btn-primary btn-sm rounded-pill px-3">read more...</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <footer class="bg-dark text-white text-center py-3">
    <small>© EduFun 2025 | Web Programming | Dedrick Justin | 2702245034</small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
