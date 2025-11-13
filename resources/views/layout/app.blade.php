<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>

    <!-- Bootstrap CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
      /* Small custom tweaks */
      body { background: #f8f9fa; }
      .post-hero { height: 380px; object-fit: cover; width: 100%; border-radius: .5rem; }
      .author-avatar { width:64px; height:64px; object-fit:cover; border-radius:50%; }
      .meta small { color: #6c757d; }
      .tag { font-size: .85rem; }
      .post-content p { line-height:1.75; }
      .sidebar-card { position: sticky; top: 1.5rem; }

              
      /* Small custom styling to enhance the card */
      .product-card { transition: transform .15s ease, box-shadow .15s ease; }
      .product-card:hover { transform: translateY(-6px); box-shadow: 0 8px 24px rgba(0,0,0,.12); }
      .price-old { text-decoration: line-through; color: #6c757d; font-size: .9rem; }
      .rating svg { width: 1rem; height: 1rem; }
      .btn-round { border-radius: 50%; width: 38px; height: 38px; display:inline-flex; align-items:center; justify-content:center; }

      /* Small custom styles to make the page look neat */
      .product-gallery { max-width: 540px; }
      .product-actions .btn { min-width: 140px; }
      .badge-discount { background: #ff6b6b; color: white; }
      .rating { color: #f6c02b; }
      .specs dt { width: 150px; }
      .related-card img { height: 160px; object-fit: cover; }
      .qty-input { width: 110px; }

    </style>
  </head>
  <body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-light bg-light">
        <div class="container-fluid">
          <a href="{{route('products.index')}}" class="navbar-brand">Products</a>
          <form class="d-flex">
            <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
            <button class="btn btn-outline-success" type="submit">Search</button>
          </form>
        </div>
      </nav>

    <!-- MAIN -->
    <main class="container my-5">
      <div class="row g-4">
          @yield('content')
      </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-top py-4">
      <div class="container d-flex justify-content-between small">
        <div>&copy; 2025 MyBlog. All rights reserved.</div>
        <div>
          <a href="#" class="text-decoration-none me-2">Privacy</a>
          <a href="#" class="text-decoration-none">Terms</a>
        </div>
      </div>
    </footer>

    <!-- Bootstrap JS (Popper+Bootstrap) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>