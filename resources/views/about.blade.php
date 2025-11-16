<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>SweetBite Bakery — About</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    /* Minimal styling to make page visible even without style.css */
    body { font-family: Arial, sans-serif; background: #fff; color: #333; }
    .custom-nav { background-color: #6f2d2d; }
    .custom-nav .nav-link { color: #fff; }
    .custom-nav .nav-link.active { font-weight: bold; text-decoration: underline; }
    .section-title { font-weight: 700; margin-bottom: 1rem; }
    .lead-para { font-size: 1.1rem; margin-bottom: 1rem; }
    .about-card { border: 1px solid #ddd; border-radius: 8px; padding: 1rem; margin-bottom: 1rem; }
    .stat-card { background: #f8f8f8; padding: 1rem; border-radius: 8px; text-align: center; }
    .timeline { list-style: decimal; padding-left: 1.5rem; }
    .timeline li { margin-bottom: 1rem; }
    .cta-section { background: #6f2d2d; color: #fff; text-align: center; padding: 2rem 0; border-radius: 8px; }
    .cta-section .btn { margin-top: 1rem; }
    footer { background: #333; color: #fff; padding: 2rem 0; }
    .footer-links a { color: #fff; margin-right: 1rem; text-decoration: none; }
    .footer-links a:hover { text-decoration: underline; }
  </style>
</head>
<body>
  <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark custom-nav shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
      <span class="logo-mark me-2">SB</span>
      <span class="brand-text">
        SweetBite <span class="fw-normal">Bakery</span>
      </span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
        <li class="nav-item">
          <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->is('about') ? 'active' : '' }}" href="{{ url('/about') }}">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->is('order') ? 'active' : '' }}" href="{{ url('/order') }}">Order</a>
        </li>
        <li class="nav-item ms-lg-2">
          <a class="nav-link {{ request()->is('admin') ? 'active' : '' }}" href="{{ url('/admin') }}">
            <i class="bi bi-speedometer2 me-1"></i>Admin
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>


  <!-- Main Content -->
  <main class="container py-5">
    <div class="row mb-5">
      <div class="col-md-6">
        <h1 class="section-title">Our Story</h1>
        <p class="lead-para">
          SweetBite Bakery started as a small home kitchen, baking simple birthday cakes and buns for family and neighbours.
        </p>
        <p class="lead-para">
          Today, we still keep the same heart: soft, fresh bakes made with care, fair prices and clear communication with our customers.
        </p>
      </div>
      <div class="col-md-6">
        <div class="about-card">
          <h3>Our Mission</h3>
          <p>To make reliable, delicious baked goods that people can afford and trust.</p>
        </div>
        <div class="about-card">
          <h3>Our Promise</h3>
          <p>We communicate clearly about pricing, design and pickup time.</p>
        </div>
        <div class="about-card">
          <h3>Our Values</h3>
          <ul>
            <li>Consistency in taste and quality</li>
            <li>Respect for customer budgets</li>
            <li>Honest timelines and feedback</li>
          </ul>
        </div>
        <div class="about-card">
          <h3>Community</h3>
          <p>We love providing bakes for school events, fundraisers and small businesses.</p>
        </div>
      </div>
    </div>

    <!-- Stats -->
    <div class="row mb-5">
      <div class="col-md-3"><div class="stat-card"><strong>5+</strong> Years Baking</div></div>
      <div class="col-md-3"><div class="stat-card"><strong>1000+</strong> Birthday Cakes</div></div>
      <div class="col-md-3"><div class="stat-card"><strong>50+</strong> Weddings Served</div></div>
      <div class="col-md-3"><div class="stat-card"><strong>4.8</strong> Avg Rating</div></div>
    </div>

    <!-- Ordering Steps -->
    <div class="row mb-5">
      <div class="col-md-5">
        <h2 class="section-title">How Ordering Works</h2>
        <p>We keep the process straightforward so you can focus on planning your event.</p>
      </div>
      <div class="col-md-7">
        <ol class="timeline">
          <li>Share the details</li>
          <li>Confirm design and price</li>
          <li>Deposit & baking</li>
          <li>Pickup or delivery</li>
        </ol>
      </div>
    </div>

    <!-- CTA -->
    <div class="cta-section">
      <h2>Ready to plan your cake?</h2>
      <p>Use our order form to share your idea, and we will reply with suggestions and a clear quote.</p>
      <a href="order.html" class="btn btn-light btn-lg">Go to order form</a>
    </div>
  </main>

  <!-- Footer -->
  <footer>
    <div class="container text-center">
      <p>&copy; <span id="yearSpan"></span> SweetBite Bakery. All rights reserved.</p>
      <p>Kampala &bull; +256 700 000000</p>
    </div>
  </footer>

  <script>
    document.getElementById('yearSpan').textContent = new Date().getFullYear();
  </script>
</body>
</html>
