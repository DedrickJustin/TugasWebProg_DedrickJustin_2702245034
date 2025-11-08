<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EduFun - Writers</title>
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
          <li class="nav-item">
            <a class="nav-link text-dark link-primary link-underline-opacity-0 link-underline-opacity-100-hover" href="/home">Home</a>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-dark link-primary link-underline-opacity-0 link-underline-opacity-100-hover" href="#" role="button" data-bs-toggle="dropdown">Category</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="/category/interactive">Interactive Multimedia</a></li>
              <li><a class="dropdown-item" href="/category/software">Software Engineering</a></li>
            </ul>
          </li>

          <li class="nav-item">
            <a class="nav-link active text-primary fw-semibold" href="/writers">Writers</a>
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

  <section class="py-5 flex-grow-1">
    <div class="container text-center">
      <h3 class="fw-bold mb-5">Our Writers:</h3>
      <div class="row justify-content-center gy-4">

        <div class="col-md-4">
          <a href="{{ route('writer.detail', 'raka-putra-wicaksono') }}" class="text-decoration-none text-dark">
            <div class="card border-0 bg-light">
              <img src="img/4140037.png" 
                   class="rounded-circle mx-auto mt-3" 
                   alt="Raka Putra" 
                   width="150" height="150">
              <div class="card-body">
                <h5 class="fw-bold">Raka Putra Wicaksono</h5>
                <p class="text-muted mb-0">Spesialis Interactive Multimedia</p>
              </div>
            </div>
          </a>
        </div>

        <div class="col-md-4">
          <a href="{{ route('writer.detail', 'bia-mecca-annisa') }}" class="text-decoration-none text-dark">
            <div class="card border-0 bg-light">
              <img src="img/4140051.png" 
                   class="rounded-circle mx-auto mt-3" 
                   alt="Bia Mecca" 
                   width="150" height="150">
              <div class="card-body">
                <h5 class="fw-bold">Bia Mecca Annisa</h5>
                <p class="text-muted mb-0">Spesialis Data Science</p>
              </div>
            </div>
          </a>
        </div>

        <div class="col-md-4">
          <a href="{{ route('writer.detail', 'abi-firmansyah') }}" class="text-decoration-none text-dark">
            <div class="card border-0 bg-light">
              <img src="img/4140037.png" 
                   class="rounded-circle mx-auto mt-3" 
                   alt="Abi Firmansyah" 
                   width="150" height="150">
              <div class="card-body">
                <h5 class="fw-bold">Abi Firmansyah</h5>
                <p class="text-muted mb-0">Spesialis Network Security</p>
              </div>
            </div>
          </a>
        </div>

      </div>
    </div>
  </section>

  <footer class="bg-dark text-white text-center py-3 mt-auto">
    <small>© EduFun 2025 | Web Programming | Dedrick Justin | 2702245034</small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
