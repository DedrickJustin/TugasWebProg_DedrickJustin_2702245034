<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $writer['name'] }} - EduFun</title>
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
          <li class="nav-item"><a class="nav-link" href="/home">Home</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Category</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="/category/interactive">Interactive Multimedia</a></li>
              <li><a class="dropdown-item" href="/category/software">Software Engineering</a></li>
            </ul>
          </li>
          <li class="nav-item"><a class="nav-link active text-primary fw-semibold" href="/writers">Writers</a></li>
          <li class="nav-item"><a class="nav-link" href="/about">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="/popular">Popular</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container my-5">
    <div class="d-flex align-items-center mb-5">
      <img src="{{ $writer['photo'] }}" alt="{{ $writer['name'] }}" class="rounded-circle me-3 shadow" width="90" height="90">
      <div>
        <h3 class="fw-bold mb-0">{{ $writer['name'] }}</h3>
        <p class="text-muted mb-0">{{ $writer['specialist'] }}</p>
      </div>
    </div>

    <h5 class="fw-bold mb-3">Articles by {{ $writer['name'] }}:</h5>
    @foreach($writer['articles'] as $article)
      <div class="card mb-4 border-0 shadow-sm">
        <div class="row g-0 align-items-center">
          <div class="col-md-4">
            <img src="{{ $article['img'] }}" class="img-fluid rounded-start" alt="{{ $article['title'] }}">
          </div>
          <div class="col-md-8">
            <div class="card-body">
              <h5 class="card-title fw-bold">{{ $article['title'] }}</h5>
              <p class="card-text"><small class="text-muted">{{ $article['date'] }} | by {{ $article['author'] }}</small></p>
              <p class="card-text">{{ $article['desc'] }}</p>
              <a href="#" class="btn btn-primary btn-sm rounded-pill px-3">read more...</a>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <footer class="bg-dark text-white text-center py-3 mt-auto">
    <small>© EduFun 2025 | Web Programming | Dedrick Justin | 2702245034</small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
