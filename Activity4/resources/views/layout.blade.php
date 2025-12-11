<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blog CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      body {
        background-color: #121212;
        color: #e0e0e0;
      }
      .navbar {
        background-color: #1e1e1e !important;
        border-bottom: 1px solid #333 !important;
      }
      .navbar-brand {
        color: #ff4d4d !important;
      }
      .navbar-brand:hover {
        color: #ff6f6f !important;
      }
      .btn-primary {
        background-color: #ff4d4d;
        border: none;
        border-radius: 50px;
      }
      .btn-primary:hover {
        background-color: #ff6f6f;
      }
      .alert-success {
        background-color: #81c784;
        color: #121212;
        border: none;
      }
      footer {
        background-color: #1e1e1e !important;
        border-top: 1px solid #333 !important;
        color: #a5d6a7;
      }
    </style>
  </head>
  <body>
    <nav class="navbar navbar-expand-lg">
      <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('blogs.index') }}">Blog CRUD</a>
        <div class="ms-auto">
          <a href="{{ route('blogs.create') }}" class="btn btn-primary">Create Blog</a>
        </div>
      </div>
    </nav>
    <main class="container py-4">
      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif
      @yield('content')
    </main>
    <footer class="py-4 text-center">
      <div class="container small">
        Laravel 10 + Bootstrap 5 CRUD • Images in storage/app/public/uploads
      </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
