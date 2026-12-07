<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'Casa KRNIVORO | Cortes Premium, Vinos & Gourmet · Desde 1979')</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
  <!-- Google Fonts: Cinzel, Cormorant Garamond & Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <!-- Mercado Pago Official SDK JS v2 -->
  <script src="https://sdk.mercadopago.com/js/v2"></script>

  <style>
    :root {
      --krn-pearl-bg: #fdfcfa;
      --krn-pearl-soft: #f7f4ee;
      --krn-pearl-card: #f4efe6;
      --krn-ivory: #efe9dd;
      --krn-obsidian: #1c1917;
      --krn-charcoal: #292524;
      --krn-gold: #b8893d;
      --krn-gold-light: #d8b26e;
      --krn-gold-dark: #8c6323;
      --krn-text-dark: #1c1917;
      --krn-text-muted: #6b655e;
      --krn-border-pearl: #e6dfd3;
      --krn-border-gold: rgba(184, 137, 61, 0.35);
      --mp-blue: #009ee3;
      --mp-blue-dark: #007eb5;
    }

    * { box-sizing: border-box; }
    html { scroll-behavior: smooth; }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: var(--krn-pearl-bg);
      color: var(--krn-text-dark);
      overflow-x: hidden;
    }

    h1, h2, h3, .font-serif-luxury {
      font-family: 'Cinzel', serif;
      letter-spacing: 0.04em;
    }

    .font-editorial { font-family: 'Cormorant Garamond', serif; }

    .krn-logo-frame {
      background-color: transparent;
      border: none;
      padding: 0;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: transform 0.25s ease;
    }
    .krn-logo-frame:hover { transform: scale(1.03); }
    .krn-logo-img {
      object-fit: contain;
      display: block;
      filter: drop-shadow(0 2px 6px rgba(28, 25, 23, 0.14));
    }

    .announcement-bar {
      background-color: var(--krn-ivory);
      color: var(--krn-gold-dark);
      font-size: 0.76rem;
      font-weight: 600;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      border-bottom: 1px solid var(--krn-border-pearl);
      padding: 9px 0;
    }

    .navbar-krnivoro {
      background-color: rgba(253, 252, 250, 0.96);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--krn-border-pearl);
      padding: 6px 0;
      box-shadow: 0 4px 20px rgba(28, 25, 23, 0.04);
      transition: all 0.3s ease;
    }

    .navbar-krnivoro .nav-link {
      color: var(--krn-text-dark) !important;
      font-size: 0.84rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      padding: 0.5rem 0.95rem !important;
      position: relative;
      transition: color 0.25s ease;
    }

    .navbar-krnivoro .nav-link:hover,
    .navbar-krnivoro .nav-link.active { color: var(--krn-gold-dark) !important; }

    .navbar-krnivoro .nav-link::after {
      content: '';
      position: absolute;
      bottom: 2px;
      left: 0.95rem;
      right: 0.95rem;
      height: 1.5px;
      background-color: var(--krn-gold);
      transform: scaleX(0);
      transition: transform 0.25s ease;
    }
    .navbar-krnivoro .nav-link:hover::after { transform: scaleX(1); }

    .nav-icon-btn {
      background: #ffffff;
      border: 1px solid var(--krn-border-pearl);
      color: var(--krn-text-dark);
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      position: relative;
      transition: all 0.25s ease;
    }
    .nav-icon-btn:hover {
      background-color: var(--krn-gold);
      border-color: var(--krn-gold);
      color: #ffffff;
    }
    .nav-icon-btn.logged-in {
      border-color: var(--krn-gold);
      background-color: var(--krn-pearl-soft);
      color: var(--krn-gold-dark);
    }

    .cart-badge {
      position: absolute;
      top: -5px;
      right: -5px;
      background-color: var(--krn-gold-dark);
      color: #ffffff;
      font-size: 0.68rem;
      font-weight: 700;
      min-width: 19px;
      height: 19px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 2px solid #ffffff;
    }

    .hero-carousel .carousel-item {
      height: 80vh;
      min-height: 520px;
      max-height: 800px;
      background-color: #26221e;
      position: relative;
    }
    .hero-bg-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0.58;
      transform: scale(1.03);
      transition: transform 6s ease;
    }
    .carousel-item.active .hero-bg-img { transform: scale(1); }
    .hero-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(90deg, rgba(24, 21, 18, 0.86) 0%, rgba(24, 21, 18, 0.55) 55%, rgba(24, 21, 18, 0.2) 100%);
      display: flex;
      align-items: center;
    }
    .hero-subtitle {
      color: var(--krn-gold-light);
      font-size: 0.82rem;
      font-weight: 600;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      display: inline-block;
      margin-bottom: 14px;
      border-left: 2px solid var(--krn-gold-light);
      padding-left: 12px;
    }
    .hero-subtitle-dark {
      color: var(--krn-gold-dark);
      font-size: 0.82rem;
      font-weight: 700;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      display: inline-block;
      margin-bottom: 14px;
      border-left: 2px solid var(--krn-gold);
      padding-left: 12px;
    }
    .hero-title {
      font-size: clamp(2.1rem, 4.5vw, 3.7rem);
      font-weight: 700;
      color: #ffffff;
      line-height: 1.12;
      margin-bottom: 18px;
    }
    .hero-desc {
      color: #f5f5f4;
      font-size: 1.05rem;
      max-width: 560px;
      line-height: 1.65;
      margin-bottom: 30px;
    }

    .btn-gold {
      background: linear-gradient(135deg, #cfa458 0%, #a97b32 100%);
      color: #ffffff;
      font-weight: 700;
      font-size: 0.82rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      padding: 14px 30px;
      border: none;
      border-radius: 6px;
      transition: all 0.3s ease;
      box-shadow: 0 8px 22px rgba(169, 123, 50, 0.28);
    }
    .btn-gold:hover {
      background: linear-gradient(135deg, #dbb36b 0%, #b8893d 100%);
      color: #ffffff;
      transform: translateY(-2px);
      box-shadow: 0 12px 26px rgba(169, 123, 50, 0.38);
    }
    .btn-outline-gold {
      background: rgba(255, 255, 255, 0.12);
      backdrop-filter: blur(6px);
      color: #ffffff;
      border: 1px solid rgba(255, 255, 255, 0.65);
      font-weight: 600;
      font-size: 0.82rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      padding: 13px 28px;
      border-radius: 6px;
      transition: all 0.3s ease;
    }
    .btn-outline-gold:hover {
      background-color: #ffffff;
      color: var(--krn-obsidian);
      border-color: #ffffff;
    }
    .btn-mercadopago {
      background-color: var(--mp-blue);
      color: #ffffff;
      font-weight: 700;
      border: none;
      border-radius: 8px;
      transition: all 0.25s ease;
    }
    .btn-mercadopago:hover {
      background-color: var(--mp-blue-dark);
      color: #ffffff;
      transform: translateY(-1px);
      box-shadow: 0 8px 20px rgba(0, 158, 227, 0.28);
    }

    .trust-strip {
      background-color: var(--krn-pearl-soft);
      border-top: 1px solid var(--krn-border-pearl);
      border-bottom: 1px solid var(--krn-border-pearl);
      color: var(--krn-text-dark);
      padding: 24px 0;
    }
    .trust-item i { color: var(--krn-gold-dark); font-size: 1.55rem; }

    .promo-card {
      position: relative;
      height: 300px;
      border-radius: 14px;
      overflow: hidden;
      background-color: #292524;
      cursor: pointer;
      border: 1px solid var(--krn-border-pearl);
      box-shadow: 0 10px 26px rgba(28, 25, 23, 0.06);
    }
    .promo-card img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0.72;
      transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.4s ease;
    }
    .promo-card:hover img { transform: scale(1.07); opacity: 0.85; }
    .promo-card-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(24, 21, 18, 0.05) 0%, rgba(24, 21, 18, 0.84) 100%);
      padding: 28px;
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
    }

    .filter-pills .nav-link {
      color: var(--krn-text-dark);
      background-color: #ffffff;
      border: 1px solid var(--krn-border-pearl);
      border-radius: 50px;
      padding: 9px 22px;
      font-size: 0.84rem;
      font-weight: 600;
      margin: 4px;
      transition: all 0.25s ease;
    }
    .filter-pills .nav-link:hover {
      border-color: var(--krn-gold);
      color: var(--krn-gold-dark);
      background-color: var(--krn-pearl-soft);
    }
    .filter-pills .nav-link.active {
      background-color: var(--krn-obsidian);
      color: #fdfcfa;
      border-color: var(--krn-obsidian);
      box-shadow: 0 6px 16px rgba(28, 25, 23, 0.14);
    }

    .product-card {
      background-color: #ffffff;
      border: 1px solid var(--krn-border-pearl);
      border-radius: 14px;
      overflow: hidden;
      transition: all 0.32s ease;
      height: 100%;
      display: flex;
      flex-direction: column;
    }
    .product-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 18px 36px rgba(28, 25, 23, 0.08);
      border-color: var(--krn-gold);
    }
    .product-img-wrap {
      position: relative;
      height: 250px;
      background: radial-gradient(circle at center, #ffffff 15%, #f4efe6 72%, #ebe3d5 100%);
      border-bottom: 1px solid #f0eae0;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 18px;
    }
    .product-img-wrap img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      filter: drop-shadow(0 12px 16px rgba(28, 25, 23, 0.16));
      transition: transform 0.55s ease;
    }
    .product-card:hover .product-img-wrap img { transform: scale(1.07); }
    .product-badge {
      position: absolute;
      top: 12px;
      left: 12px;
      background-color: rgba(255, 255, 255, 0.94);
      color: var(--krn-gold-dark);
      border: 1px solid var(--krn-border-gold);
      font-size: 0.67rem;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      padding: 4px 10px;
      border-radius: 50px;
      box-shadow: 0 2px 8px rgba(28, 25, 23, 0.06);
      z-index: 2;
    }
    .product-hover-actions {
      position: absolute;
      bottom: 12px;
      left: 12px;
      right: 12px;
      display: flex;
      gap: 8px;
      opacity: 0;
      transform: translateY(10px);
      transition: all 0.28s ease;
      z-index: 2;
    }
    .product-card:hover .product-hover-actions { opacity: 1; transform: translateY(0); }
    @media (max-width: 768px) {
      .product-hover-actions { opacity: 1; transform: translateY(0); }
    }
    .product-body {
      padding: 18px;
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      background-color: #ffffff;
    }
    .product-cat-label {
      font-size: 0.72rem;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      color: var(--krn-gold-dark);
      font-weight: 700;
    }
    .product-title {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 1rem;
      font-weight: 700;
      color: var(--krn-text-dark);
      margin: 4px 0 6px;
      line-height: 1.35;
    }
    .product-spec { font-size: 0.8rem; color: var(--krn-text-muted); margin-bottom: 12px; }
    .product-price { font-size: 1.12rem; font-weight: 700; color: var(--krn-obsidian); }

    .heritage-section {
      background: linear-gradient(180deg, var(--krn-pearl-soft) 0%, var(--krn-ivory) 100%);
      color: var(--krn-text-dark);
      position: relative;
      border-top: 1px solid var(--krn-border-pearl);
      border-bottom: 1px solid var(--krn-border-pearl);
    }
    .medal-card {
      background: #ffffff;
      border: 1px solid var(--krn-border-pearl);
      border-radius: 14px;
      padding: 22px 14px;
      text-align: center;
      box-shadow: 0 8px 20px rgba(28, 25, 23, 0.04);
      transition: transform 0.3s ease;
    }
    .medal-card:hover { transform: translateY(-4px); border-color: var(--krn-gold); }
    .medal-ring {
      width: 68px;
      height: 68px;
      border-radius: 50%;
      margin: 0 auto 12px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      font-family: 'Cinzel', serif;
      font-weight: 700;
      font-size: 0.85rem;
    }
    .medal-gold { border: 3px solid #c89d54; background: radial-gradient(circle, rgba(200, 157, 84, 0.16), #fffdf9); color: #8c6323; }
    .medal-silver { border: 3px solid #9ca3af; background: radial-gradient(circle, rgba(156, 163, 175, 0.16), #ffffff); color: #4b5563; }
    .medal-bronze { border: 3px solid #b4692e; background: radial-gradient(circle, rgba(180, 105, 46, 0.16), #fffaf5); color: #854618; }

    .tasting-card {
      background-color: #ffffff;
      border: 1px solid var(--krn-border-pearl);
      border-radius: 14px;
      padding: 26px;
      height: 100%;
    }

    .auth-tabs .nav-link {
      color: var(--krn-text-muted);
      font-weight: 600;
      border: none;
      border-bottom: 2px solid transparent;
      border-radius: 0;
      padding: 10px 16px;
    }
    .auth-tabs .nav-link.active {
      color: var(--krn-obsidian);
      background-color: transparent;
      border-bottom: 2px solid var(--krn-gold);
    }

    .shopify-checkout-modal .modal-content {
      border-radius: 16px;
      overflow: hidden;
      border: 1px solid var(--krn-border-pearl);
    }
    .checkout-header-pearl { background-color: var(--krn-pearl-soft); border-bottom: 1px solid var(--krn-border-pearl); }
    .checkout-left-col { background-color: #ffffff; }
    .checkout-right-col { background-color: var(--krn-pearl-soft); border-left: 1px solid var(--krn-border-pearl); }
    .checkout-breadcrumb { font-size: 0.78rem; color: var(--krn-text-muted); }
    .checkout-breadcrumb .active-step { color: var(--krn-obsidian); font-weight: 700; }
    .express-mp-box { border: 1px solid var(--krn-border-pearl); border-radius: 10px; padding: 16px; position: relative; margin-top: 10px; }
    .express-mp-label {
      position: absolute;
      top: -10px;
      left: 50%;
      transform: translateX(-50%);
      background: #ffffff;
      padding: 0 12px;
      font-size: 0.72rem;
      font-weight: 600;
      color: #64748b;
      text-transform: uppercase;
      letter-spacing: 0.08em;
    }
    .payment-method-option { border: 1.5px solid var(--mp-blue); background-color: #f4fbff; border-radius: 10px; }
    .mp-badge-pill {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      background: #ffffff;
      border: 1px solid #dce6ef;
      border-radius: 5px;
      padding: 2px 7px;
      font-size: 0.7rem;
      font-weight: 700;
      color: #1e293b;
    }
    .checkout-thumb-wrap {
      position: relative;
      width: 58px;
      height: 58px;
      border-radius: 8px;
      background: radial-gradient(circle, #ffffff 20%, #f1ece1 100%);
      border: 1px solid var(--krn-border-pearl);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 5px;
    }
    .checkout-thumb-wrap img { width: 100%; height: 100%; object-fit: contain; }
    .checkout-qty-pill {
      position: absolute;
      top: -7px;
      right: -7px;
      background: var(--krn-obsidian);
      color: #ffffff;
      font-size: 0.68rem;
      font-weight: 700;
      min-width: 20px;
      height: 20px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 0 5px;
    }

    .footer-krnivoro {
      background-color: var(--krn-ivory);
      color: var(--krn-text-muted);
      border-top: 1px solid var(--krn-border-pearl);
      font-size: 0.88rem;
    }
    .footer-krnivoro h6 {
      color: var(--krn-obsidian);
      font-family: 'Cinzel', serif;
      font-weight: 700;
      letter-spacing: 0.12em;
      font-size: 0.88rem;
      margin-bottom: 18px;
    }
    .footer-krnivoro a { color: var(--krn-text-muted); text-decoration: none; transition: color 0.2s ease; }
    .footer-krnivoro a:hover { color: var(--krn-gold-dark); }

    .krn-toast {
      position: fixed;
      bottom: 24px;
      right: 24px;
      z-index: 1090;
      background-color: #ffffff;
      color: var(--krn-obsidian);
      border: 1.5px solid var(--krn-gold);
      border-radius: 10px;
      padding: 14px 20px;
      box-shadow: 0 16px 36px rgba(28, 25, 23, 0.16);
      display: flex;
      align-items: center;
      gap: 12px;
      transform: translateY(120%);
      opacity: 0;
      transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .krn-toast.show { transform: translateY(0); opacity: 1; }
  </style>
</head>
<body>

  <!-- 1. TOP ANNOUNCEMENT BAR -->
  <div class="announcement-bar text-center px-3">
    <div class="container d-flex flex-wrap justify-content-center justify-content-md-between align-items-center gap-2">
      <span><i class="bi bi-award-fill me-1"></i> De generación en generación · Desde 1979</span>
      <span>Pagos con Mercado Pago (Tarjetas, MSI y OXXO) · Envíos Tijuana, Rosarito y Ensenada</span>
      <span class="d-none d-lg-inline"><i class="bi bi-shield-check me-1"></i> Calidad Garantizada Angus & Valle de Guadalupe</span>
    </div>
  </div>

  <!-- 2. STICKY HEADER & NAVIGATION -->
  <nav class="navbar navbar-expand-lg navbar-light navbar-krnivoro sticky-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center py-0" href="{{ route('store.index') }}#inicio" aria-label="Casa KRNIVORO Inicio">
        <span class="krn-logo-frame">
          <img src="{{ asset('Photoroom_20261204_212653_2.png') }}" alt="Casa KRNIVORO" class="krn-logo-img" style="height: 76px; width: auto;" />
        </span>
      </a>

      <!-- Mobile Action Icons + Toggler -->
      <div class="d-flex align-items-center gap-2 d-lg-none">
        <button class="nav-icon-btn" type="button" data-bs-toggle="modal" data-bs-target="#searchModal" aria-label="Buscar">
          <i class="bi bi-search"></i>
        </button>
        <button class="nav-icon-btn user-account-btn" type="button" data-bs-toggle="modal" data-bs-target="#loginModal" aria-label="Iniciar sesión">
          <i class="bi bi-person"></i>
        </button>
        <button class="nav-icon-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas" aria-label="Carrito">
          <i class="bi bi-bag"></i>
          <span class="cart-badge cart-count-badge">0</span>
        </button>
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
          <span class="navbar-toggler-icon"></span>
        </button>
      </div>

      <!-- Navigation Links -->
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="#inicio">Inicio</a></li>
          <li class="nav-item"><a class="nav-link" href="#catalogo" onclick="filterCatalogFromNav('Cortes Premium')">Cortes</a></li>
          <li class="nav-item"><a class="nav-link" href="#catalogo" onclick="filterCatalogFromNav('Vinos')">Vinos</a></li>
          <li class="nav-item"><a class="nav-link" href="#catalogo" onclick="filterCatalogFromNav('Gourmet & Quesos')">Gourmet</a></li>
          <li class="nav-item"><a class="nav-link" href="#catalogo" onclick="filterCatalogFromNav('Suplementos')">Suplementos</a></li>
          <li class="nav-item"><a class="nav-link" href="#catalogo" onclick="filterCatalogFromNav('Miembro Oficial')">Miembro Oficial</a></li>
          <li class="nav-item"><a class="nav-link" href="#legado">Legado 1979</a></li>
        </ul>

        <!-- Desktop Action Icons -->
        <div class="d-none d-lg-flex align-items-center gap-2">
          <button class="nav-icon-btn" type="button" data-bs-toggle="modal" data-bs-target="#searchModal" title="Buscar producto">
            <i class="bi bi-search"></i>
          </button>
          <button class="nav-icon-btn user-account-btn" type="button" data-bs-toggle="modal" data-bs-target="#loginModal" title="Iniciar sesión / Mi Cuenta">
            <i class="bi bi-person"></i>
          </button>
          <button class="nav-icon-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas" title="Tu Carrito">
            <i class="bi bi-bag"></i>
            <span class="cart-badge cart-count-badge">0</span>
          </button>
        </div>
      </div>
    </div>
  </nav>

  @yield('content')

  <!-- 9. MULTI-COLUMN PEARL FOOTER -->
  <footer class="footer-krnivoro pt-5 pb-4">
    <div class="container">
      <div class="row g-4 pb-4 border-bottom" style="border-color: var(--krn-border-pearl) !important;">
        <div class="col-lg-4">
          <div class="krn-logo-frame mb-3">
            <img src="{{ asset('Photoroom_20261204_212653_2.png') }}" alt="Casa KRNIVORO" class="krn-logo-img" style="height: 105px; width: auto;" />
          </div>
          <p class="mb-3">Licores, vinos, carnes de cortes selectos, quesos artesanales y suplementos puros. De generación en generación desde 1979.</p>
          <p class="small fw-bold mb-1" style="color: var(--krn-gold-dark);">DIOS · DINERO · DISCIPLINA</p>
          <p class="small mb-0">Propietario: Fernando Manzo · MT Capital</p>
        </div>

        <div class="col-6 col-lg-2">
          <h6>CATEGORÍAS</h6>
          <ul class="list-unstyled d-grid gap-2">
            <li><a href="#catalogo" onclick="filterCatalogFromNav('Cortes Premium')">Cortes Premium</a></li>
            <li><a href="#catalogo" onclick="filterCatalogFromNav('Vinos')">Vinos del Valle</a></li>
            <li><a href="#catalogo" onclick="filterCatalogFromNav('Gourmet & Quesos')">Quesos & Salsas</a></li>
            <li><a href="#catalogo" onclick="filterCatalogFromNav('Suplementos')">Krnivoro Supplements</a></li>
            <li><a href="#catalogo" onclick="filterCatalogFromNav('Miembro Oficial')">Miembro Oficial</a></li>
          </ul>
        </div>

        <div class="col-6 col-lg-3">
          <h6>ATENCIÓN Y CUENTA</h6>
          <ul class="list-unstyled d-grid gap-2">
            <li><a href="https://wa.me/5216643400882" target="_blank"><i class="bi bi-whatsapp me-2 text-success"></i>+52 1 664 340 0882</a></li>
            <li><a href="https://www.krnivoro.com" target="_blank"><i class="bi bi-globe me-2"></i>www.krnivoro.com</a></li>
            <li><a href="#" data-bs-toggle="modal" data-bs-target="#loginModal"><i class="bi bi-person me-2"></i>Iniciar Sesión / Registro</a></li>
            <li><span><i class="bi bi-shield-check me-2 text-info"></i>Mercado Pago Checkout Pro</span></li>
          </ul>
        </div>

        <div class="col-lg-3">
          <h6>CLUB MIEMBRO OFICIAL</h6>
          <p class="small">Recibe notificaciones de cortes edición limitada, catas privadas y lanzamientos de temporada.</p>
          <form onsubmit="handleNewsletter(event)" class="input-group">
            <input type="email" class="form-control bg-white border" placeholder="Tu correo electrónico" required />
            <button class="btn btn-gold px-3" type="submit">Unirme</button>
          </form>
        </div>
      </div>

      <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-3 small">
        <div>© {{ date('Y') }} Casa KRNIVORO · Todos los derechos reservados.</div>
        <div class="mt-2 mt-md-0">Pagos procesados de forma segura con <strong class="text-info">Mercado Pago</strong> · Elige <strong style="color: var(--krn-gold-dark);">KRNIVORO</strong>.</div>
      </div>
    </div>
  </footer>

  <!-- Toast Notification -->
  <div id="krnToast" class="krn-toast">
    <i class="bi bi-check-circle-fill fs-5" style="color: var(--krn-gold-dark);"></i>
    <div id="krnToastMsg" class="small fw-semibold">Producto agregado al carrito</div>
  </div>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>