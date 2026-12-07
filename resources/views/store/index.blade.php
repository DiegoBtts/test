@extends('layouts.app')

@section('content')
  <!-- 3. HERO SLIDER -->
  <section id="inicio" class="hero-carousel">
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="6500">
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
      </div>

      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=1920&q=80" class="hero-bg-img" alt="Cortes Premium Argentinos Casa Krnivoro" />
          <div class="hero-overlay">
            <div class="container">
              <div class="col-lg-8">
                <span class="hero-subtitle">World Steak Challenge · Oro, Plata & Bronce 2023–2025</span>
                <h1 class="hero-title">Cortes Selectos de Origen Argentino</h1>
                <p class="hero-desc">Novillos de raza Angus de máximo 2 dientes con terminación de 120 días a grano. Marmoleo superior, suavidad incomparable y tradición compartida desde 1979.</p>
                <div class="d-flex flex-wrap gap-3">
                  <a href="#catalogo" onclick="filterCatalogFromNav('Cortes Premium')" class="btn btn-gold">Explorar Cortes</a>
                  <a href="#legado" class="btn btn-outline-gold">Nuestra Historia</a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="carousel-item">
          <img src="https://images.unsplash.com/photo-1510812431401-41d2bd2722f3?auto=format&fit=crop&w=1920&q=80" class="hero-bg-img" alt="Vinos Valle de Guadalupe Casa Krnivoro" />
          <div class="hero-overlay">
            <div class="container">
              <div class="col-lg-8">
                <span class="hero-subtitle">Valle de Guadalupe · Baja California</span>
                <h1 class="hero-title">Vinos con Carácter. Productos con Legado.</h1>
                <p class="hero-desc">Etiquetas exclusivas creadas para el maridaje perfecto: Ego Stoico Nebbiolo 100%, Manzini Syrah, Resiliencia Cabernet-Malbec y Kaprichosa Rosé.</p>
                <div class="d-flex flex-wrap gap-3">
                  <a href="#catalogo" onclick="filterCatalogFromNav('Vinos')" class="btn btn-gold">Ver Cava de Vinos</a>
                  <a href="#notas-cata" class="btn btn-outline-gold">Notas de Cata</a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="carousel-item">
          <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=1920&q=80" class="hero-bg-img" alt="Gourmet Carnivore y Suplementos Krnivoro" />
          <div class="hero-overlay">
            <div class="container">
              <div class="col-lg-8">
                <span class="hero-subtitle">Gourmet Carnivore & Krnivoro Supplements</span>
                <h1 class="hero-title">Calidad que se ve, Bienestar que se siente</h1>
                <p class="hero-desc">Quesos artesanales, salsas machas en aceite de aguacate, Fleur de Sel de Guérande, suplementos 100% puros sin azúcar y equipamiento oficial de parrilla.</p>
                <div class="d-flex flex-wrap gap-3">
                  <a href="#catalogo" onclick="filterCatalogFromNav('Todos')" class="btn btn-gold">Ver Catálogo Completo</a>
                  <a href="#catalogo" onclick="filterCatalogFromNav('Suplementos')" class="btn btn-outline-gold">Krnivoro Supplements</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
        <span class="visually-hidden">Anterior</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
        <span class="visually-hidden">Siguiente</span>
      </button>
    </div>
  </section>

  <!-- 4. TRUST & QUALITY HIGHLIGHTS BAR -->
  <section class="trust-strip">
    <div class="container">
      <div class="row g-4 text-center text-md-start">
        <div class="col-6 col-lg-3 d-flex align-items-center justify-content-center justify-content-lg-start gap-3 trust-item">
          <i class="bi bi-trophy"></i>
          <div>
            <div class="fw-bold small text-uppercase">World Steak Challenge</div>
            <div class="text-muted small">Medallas Oro, Plata y Bronce</div>
          </div>
        </div>
        <div class="col-6 col-lg-3 d-flex align-items-center justify-content-center justify-content-lg-start gap-3 trust-item">
          <i class="bi bi-patch-check"></i>
          <div>
            <div class="fw-bold small text-uppercase">Certificación Halal & BRCGS</div>
            <div class="text-muted small">Angus 120 días a grano</div>
          </div>
        </div>
        <div class="col-6 col-lg-3 d-flex align-items-center justify-content-center justify-content-lg-start gap-3 trust-item">
          <i class="bi bi-shield-lock"></i>
          <div>
            <div class="fw-bold small text-uppercase">Pago Protegido Mercado Pago</div>
            <div class="text-muted small">Tarjetas, MSI y OXXO</div>
          </div>
        </div>
        <div class="col-6 col-lg-3 d-flex align-items-center justify-content-center justify-content-lg-start gap-3 trust-item">
          <i class="bi bi-truck"></i>
          <div>
            <div class="fw-bold small text-uppercase">Entrega Garantizada</div>
            <div class="text-muted small">Cadena de frío Tijuana y Rosarito</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. FEATURED PROMO BANNERS -->
  <section class="py-5">
    <div class="container py-2">
      <div class="row g-4">
        <div class="col-md-4">
          <div class="promo-card" onclick="filterCatalogFromNav('Cortes Premium')">
            <img src="https://images.unsplash.com/photo-1607623814075-e51df1bdc82f?auto=format&fit=crop&w=900&q=80" alt="Carnes de Cortes Selectos" />
            <div class="promo-card-overlay">
              <span class="text-uppercase small fw-bold" style="color: var(--krn-gold-light); letter-spacing: 0.15em;">Origen Argentino</span>
              <h3 class="h4 text-white mt-1 mb-2">Cortes Premium</h3>
              <p class="small text-light opacity-75 mb-3">Rib Eye, New York, Filete, Picanha, Arrachera y más.</p>
              <span class="small fw-bold text-uppercase" style="color: var(--krn-gold-light);">Comprar ahora <i class="bi bi-arrow-right ms-1"></i></span>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="promo-card" onclick="filterCatalogFromNav('Vinos')">
            <img src="https://images.unsplash.com/photo-1584916201218-f4242ceb4809?auto=format&fit=crop&w=900&q=80" alt="Colección de Vinos" />
            <div class="promo-card-overlay">
              <span class="text-uppercase small fw-bold" style="color: var(--krn-gold-light); letter-spacing: 0.15em;">Valle de Guadalupe</span>
              <h3 class="h4 text-white mt-1 mb-2">Vinos de Autor</h3>
              <p class="small text-light opacity-75 mb-3">Ego Stoico Nebbiolo, Manzini Syrah, Resiliencia y Kaprichosa.</p>
              <span class="small fw-bold text-uppercase" style="color: var(--krn-gold-light);">Descubrir etiquetas <i class="bi bi-arrow-right ms-1"></i></span>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="promo-card" onclick="filterCatalogFromNav('Gourmet & Quesos')">
            <img src="https://images.unsplash.com/photo-1486297678162-eb2a19b0a32d?auto=format&fit=crop&w=900&q=80" alt="Gourmet y Quesos Artesanales" />
            <div class="promo-card-overlay">
              <span class="text-uppercase small fw-bold" style="color: var(--krn-gold-light); letter-spacing: 0.15em;">Gourmet Carnivore</span>
              <h3 class="h4 text-white mt-1 mb-2">Quesos, Salsas & Delicatessen</h3>
              <p class="small text-light opacity-75 mb-3">Queso Chiltepín, Salsa Macha en aceite de aguacate, Cecina y Chimichurri.</p>
              <span class="small fw-bold text-uppercase" style="color: var(--krn-gold-light);">Explorar línea gourmet <i class="bi bi-arrow-right ms-1"></i></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 6. MAIN E-COMMERCE PRODUCT CATALOG -->
  <section id="catalogo" class="py-5">
    <div class="container">
      <div class="text-center mb-4">
        <span class="text-uppercase fw-bold small" style="color: var(--krn-gold-dark); letter-spacing: 0.2em;">Catálogo Oficial</span>
        <h2 class="display-6 fw-bold mt-1">Productos Casa KRNIVORO</h2>
        <p class="text-muted mx-auto" style="max-width: 620px;">Selecciona tus cortes favoritos, etiquetas del Valle de Guadalupe, productos gourmet, suplementos y artículos de Miembro Oficial.</p>
      </div>

      <div class="row align-items-center justify-content-between g-3 mb-4">
        <div class="col-lg-8">
          <ul class="nav filter-pills justify-content-center justify-content-lg-start" id="categoryTabs">
            <li class="nav-item"><button class="nav-link active" data-category="Todos">Todos (47)</button></li>
            <li class="nav-item"><button class="nav-link" data-category="Cortes Premium">Cortes Premium</button></li>
            <li class="nav-item"><button class="nav-link" data-category="Vinos">Vinos</button></li>
            <li class="nav-item"><button class="nav-link" data-category="Gourmet & Quesos">Gourmet & Quesos</button></li>
            <li class="nav-item"><button class="nav-link" data-category="Suplementos">Suplementos</button></li>
            <li class="nav-item"><button class="nav-link" data-category="Miembro Oficial">Miembro Oficial</button></li>
          </ul>
        </div>
        <div class="col-lg-4">
          <div class="d-flex gap-2">
            <div class="input-group">
              <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
              <input type="text" id="catalogSearchInput" class="form-control border-start-0" placeholder="Buscar corte, vino, queso..." />
            </div>
            <select id="catalogSortSelect" class="form-select" style="max-width: 175px;">
              <option value="featured">Destacados</option>
              <option value="price-asc">Precio: menor a mayor</option>
              <option value="price-desc">Precio: mayor a menor</option>
            </select>
          </div>
        </div>
      </div>

      <div class="row g-4" id="productsGrid"></div>
    </div>
  </section>

  <!-- 7. HERITAGE & WORLD STEAK CHALLENGE EDITORIAL SECTION -->
  <section id="legado" class="heritage-section py-5">
    <div class="container py-4">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <span class="hero-subtitle-dark">Tradición que se comparte · Desde 1979</span>
          <h2 class="display-6 fw-bold mb-3" style="color: var(--krn-obsidian);">Fundada por Don Ulaces Vázquez</h2>
          <p class="text-secondary mb-4" style="line-height: 1.75;">
            En <strong>Casa KRNIVORO</strong> trabajamos con productores argentinos comprometidos con el bienestar animal y las mejores prácticas ganaderas. Seleccionamos novillos de raza <strong>Angus de máximo 2 dientes</strong> con terminación de <strong>120 días a grano</strong> para lograr una infiltración y cobertura de grasa superior.
          </p>

          <div class="row g-3 mb-4">
            <div class="col-6 col-sm-3">
              <div class="medal-card">
                <div class="medal-ring medal-gold">ORO<br><small>2025</small></div>
                <div class="small fw-bold">Lomo Vetado</div>
                <div class="text-muted" style="font-size: 0.72rem;">3 años seguidos</div>
              </div>
            </div>
            <div class="col-6 col-sm-3">
              <div class="medal-card">
                <div class="medal-ring medal-silver">PLATA<br><small>2023</small></div>
                <div class="small fw-bold">Filete</div>
                <div class="text-muted" style="font-size: 0.72rem;">World Steak</div>
              </div>
            </div>
            <div class="col-6 col-sm-3">
              <div class="medal-card">
                <div class="medal-ring medal-bronze">BRONCE<br><small>2024</small></div>
                <div class="small fw-bold">Lomo Vetado</div>
                <div class="text-muted" style="font-size: 0.72rem;">World Steak</div>
              </div>
            </div>
            <div class="col-6 col-sm-3">
              <div class="medal-card">
                <div class="medal-ring medal-bronze">BRONCE<br><small>2025</small></div>
                <div class="small fw-bold">Filete</div>
                <div class="text-muted" style="font-size: 0.72rem;">World Steak</div>
              </div>
            </div>
          </div>

          <div class="d-flex flex-wrap gap-2 align-items-center">
            <span class="badge bg-white border text-dark px-3 py-2" style="border-color: var(--krn-gold) !important;">PAACO CERTIFIED</span>
            <span class="badge bg-white border text-dark px-3 py-2" style="border-color: var(--krn-gold) !important;">BRCGS FOOD SAFETY</span>
            <span class="badge bg-white border text-dark px-3 py-2" style="border-color: var(--krn-gold) !important;">HALAL CERTIFICATED</span>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="position-relative rounded-4 overflow-hidden border bg-white p-2 shadow-sm" style="border-color: var(--krn-border-pearl) !important;">
            <div class="position-relative rounded-3 overflow-hidden">
              <img src="https://images.unsplash.com/photo-1558030006-450675393462?auto=format&fit=crop&w=1000&q=80" class="w-100" style="height: 460px; object-fit: cover;" alt="Corte Angus Marmoleado Casa Krnivoro" />
              <div class="position-absolute bottom-0 start-0 end-0 p-4" style="background: linear-gradient(0deg, rgba(24,21,18,0.88) 0%, transparent 100%);">
                <p class="font-editorial fst-italic fs-4 text-white mb-1">"Pasión, Terroir y Carácter en cada corte y cada copa."</p>
                <span class="small text-uppercase" style="color: var(--krn-gold-light); letter-spacing: 0.14em;">Casa KRNIVORO · MT Capital</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 8. SOMMELIER TASTING NOTES -->
  <section id="notas-cata" class="py-5">
    <div class="container py-3">
      <div class="text-center mb-5">
        <span class="text-uppercase fw-bold small" style="color: var(--krn-gold-dark); letter-spacing: 0.2em;">Guía del Sommelier</span>
        <h2 class="display-6 fw-bold mt-1">Notas de Cata · Valle de Guadalupe</h2>
      </div>

      <div class="row g-4">
        <div class="col-md-4">
          <div class="tasting-card shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="badge border" style="background: var(--krn-pearl-soft); color: var(--krn-gold-dark); border-color: var(--krn-border-gold) !important;">NEBBIOLO 100%</span>
              <span class="fw-bold">$550 MXN</span>
            </div>
            <h4 class="h5 fw-bold mb-3">Ego Stoico 2022</h4>
            <p class="small mb-2"><strong>Vista:</strong> Refleja un violeta intenso y profundo.</p>
            <p class="small mb-2"><strong>Nariz:</strong> Intenso a fresas, cerezas, ciruelas maduras y especias con toques a vainilla, tabaco y coco.</p>
            <p class="small text-muted mb-3"><strong>Boca:</strong> Entrada suave y envolvente donde resaltan frutos rojos, vainilla y tabaco.</p>
            <button class="btn btn-sm btn-outline-dark w-100 fw-semibold" onclick="addToCartById(9)">Agregar Botella al Carrito</button>
          </div>
        </div>

        <div class="col-md-4">
          <div class="tasting-card shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="badge border" style="background: var(--krn-pearl-soft); color: var(--krn-gold-dark); border-color: var(--krn-border-gold) !important;">SYRAH RESERVA</span>
              <span class="fw-bold">$600 MXN</span>
            </div>
            <h4 class="h5 fw-bold mb-3">Manzini Syrah</h4>
            <p class="small mb-2"><strong>Vista:</strong> Color rojo carmesí con elegantes matices teja.</p>
            <p class="small mb-2"><strong>Nariz:</strong> Aromas intensos a frutos negros y rojos, especias, tabaco, vainilla y coco.</p>
            <p class="small text-muted mb-3"><strong>Boca:</strong> Entrada suave y redonda donde resaltan tabacos, vainilla y frutos secos.</p>
            <button class="btn btn-sm btn-outline-dark w-100 fw-semibold" onclick="addToCartById(10)">Agregar Botella al Carrito</button>
          </div>
        </div>

        <div class="col-md-4">
          <div class="tasting-card shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="badge border" style="background: var(--krn-pearl-soft); color: var(--krn-gold-dark); border-color: var(--krn-border-gold) !important;">CABERNET · MALBEC</span>
              <span class="fw-bold">$550 MXN</span>
            </div>
            <h4 class="h5 fw-bold mb-3">Resiliencia</h4>
            <p class="small mb-2"><strong>Vista:</strong> Color rojo granate con sutiles matices rosé.</p>
            <p class="small mb-2"><strong>Nariz:</strong> Frutos rojos compotados, especias con toques elegantes a coco, cacao tostado y tabaco.</p>
            <p class="small text-muted mb-3"><strong>Boca:</strong> Taninos redondos donde resaltan sabores ahumados, frutos secos y caramelo.</p>
            <button class="btn btn-sm btn-outline-dark w-100 fw-semibold" onclick="addToCartById(11)">Agregar Botella al Carrito</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- LOGIN / REGISTER MODAL -->
  <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border rounded-4 overflow-hidden shadow-lg" style="background-color: var(--krn-pearl-bg); border-color: var(--krn-border-gold) !important;">
        <div class="modal-header border-bottom" style="background-color: var(--krn-pearl-soft); border-color: var(--krn-border-pearl) !important;">
          <div class="d-flex align-items-center gap-2">
            <img src="{{ asset('Photoroom_20261204_212653_2.png') }}" alt="Casa KRNIVORO" style="height: 40px; width: auto;" />
            <h5 class="modal-title font-serif-luxury fw-bold mb-0" style="color: var(--krn-obsidian);">Acceso Clientes</h5>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>

        <div class="modal-body p-4" id="loginModalBody">
          <div id="loggedInAccountView" class="d-none text-center py-2">
            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle" style="width: 68px; height: 68px; background-color: var(--krn-pearl-soft); border: 1.5px solid var(--krn-gold);">
              <i class="bi bi-person-check-fill fs-2" style="color: var(--krn-gold-dark);"></i>
            </div>
            <h5 class="fw-bold mb-1" id="accountUserName">Cliente Casa KRNIVORO</h5>
            <p class="small text-muted mb-3" id="accountUserEmail"></p>
            <div class="p-3 rounded-3 bg-white border small text-start mb-4" style="border-color: var(--krn-border-pearl) !important;">
              <div class="fw-bold mb-1" style="color: var(--krn-gold-dark);">Beneficios Activos:</div>
              <div>• Checkout rápido con tus datos guardados.</div>
              <div>• Código exclusivo de bienvenida: <strong>KRNIVORO10</strong></div>
            </div>
            <div class="d-grid gap-2">
              <button type="button" class="btn btn-gold" data-bs-dismiss="modal">Continuar Comprando</button>
              <button type="button" class="btn btn-outline-secondary btn-sm" onclick="logoutUser()">Cerrar Sesión</button>
            </div>
          </div>

          <div id="guestAuthForms">
            <ul class="nav nav-tabs auth-tabs nav-fill mb-4" id="authTab" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link active" id="signin-tab" data-bs-toggle="tab" data-bs-target="#signinPane" type="button" role="tab">Iniciar Sesión</button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#registerPane" type="button" role="tab">Crear Cuenta</button>
              </li>
            </ul>

            <div class="tab-content">
              <div class="tab-pane fade show active" id="signinPane" role="tabpanel">
                <form onsubmit="handleUserLogin(event)">
                  <div class="mb-3">
                    <label class="form-label small fw-semibold">Correo electrónico</label>
                    <input type="email" id="loginEmailInput" class="form-control bg-white" placeholder="nombre@correo.com" required />
                  </div>
                  <div class="mb-3">
                    <div class="d-flex justify-content-between">
                      <label class="form-label small fw-semibold">Contraseña</label>
                      <a href="#" class="small text-decoration-none" style="color: var(--krn-gold-dark);" onclick="event.preventDefault(); showToast('Te enviamos un enlace de recuperación a tu correo.');">¿Olvidaste tu contraseña?</a>
                    </div>
                    <input type="password" id="loginPassInput" class="form-control bg-white" placeholder="••••••••" required />
                  </div>
                  <button type="submit" class="btn btn-gold w-100 py-2 mt-2">Entrar a mi Cuenta</button>
                </form>
              </div>

              <div class="tab-pane fade" id="registerPane" role="tabpanel">
                <form onsubmit="handleUserRegister(event)">
                  <div class="mb-3">
                    <label class="form-label small fw-semibold">Nombre completo</label>
                    <input type="text" id="regNameInput" class="form-control bg-white" placeholder="Ej. Alejandro Mendoza" required />
                  </div>
                  <div class="mb-3">
                    <label class="form-label small fw-semibold">Correo electrónico</label>
                    <input type="email" id="regEmailInput" class="form-control bg-white" placeholder="nombre@correo.com" required />
                  </div>
                  <div class="mb-3">
                    <label class="form-label small fw-semibold">Teléfono (WhatsApp)</label>
                    <input type="tel" id="regPhoneInput" class="form-control bg-white" placeholder="664 123 4567" required />
                  </div>
                  <div class="mb-3">
                    <label class="form-label small fw-semibold">Contraseña</label>
                    <input type="password" id="regPassInput" class="form-control bg-white" placeholder="Mínimo 6 caracteres" minlength="6" required />
                  </div>
                  <button type="submit" class="btn btn-gold w-100 py-2 mt-2">Registrarme en Casa KRNIVORO</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- OFFCANVAS SLIDE-OUT SHOPPING CART -->
  <div class="offcanvas offcanvas-end" tabindex="-1" id="cartOffcanvas" style="width: 430px; max-width: 100vw;">
    <div class="offcanvas-header border-bottom" style="background-color: var(--krn-pearl-soft); border-color: var(--krn-border-pearl) !important;">
      <div>
        <h5 class="offcanvas-title font-serif-luxury fw-bold mb-0" style="color: var(--krn-obsidian);">Tu Pedido KRNIVORO</h5>
        <small class="text-muted">Checkout seguro · Mercado Pago</small>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body d-flex flex-column" style="background-color: var(--krn-pearl-bg);">
      <div id="cartItemsContainer" class="flex-grow-1 overflow-auto pe-1"></div>

      <div class="border-top pt-3 mt-3 bg-white p-3 rounded-3 shadow-sm" style="border-color: var(--krn-border-pearl) !important;">
        <div class="d-flex justify-content-between align-items-center mb-1">
          <span class="text-muted">Subtotal:</span>
          <span class="fs-5 fw-bold" id="cartSubtotal">$0 MXN</span>
        </div>
        <p class="small text-muted mb-3">
          <i class="bi bi-shield-lock-fill text-success me-1"></i> Paga con tarjeta, MSI, OXXO o saldo Mercado Pago.
        </p>
        <div class="d-grid gap-2">
          <button class="btn btn-gold py-2" onclick="openShopifyCheckout()">
            <i class="bi bi-lock-fill me-2"></i>Finalizar Compra (Checkout)
          </button>
          <button class="btn btn-mercadopago py-2" onclick="openShopifyCheckout()">
            <i class="bi bi-credit-card-2-front-fill me-2"></i>Pagar con Mercado Pago
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- SHOPIFY-STYLE CHECKOUT MODAL -->
  <div class="modal fade shopify-checkout-modal" id="shopifyCheckoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content shadow-lg">
        <div class="checkout-header-pearl px-4 py-2 d-flex justify-content-between align-items-center">
          <div class="d-flex align-items-center gap-3">
            <span class="krn-logo-frame">
              <img src="{{ asset('Photoroom_20261204_212653_2.png') }}" alt="Casa KRNIVORO" class="krn-logo-img" style="height: 56px; width: auto;" />
            </span>
            <span class="badge bg-white text-dark border fw-semibold">
              <i class="bi bi-lock-fill text-success me-1"></i>Checkout Seguro
            </span>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>

        <div class="modal-body p-0">
          <div class="row g-0">
            <div class="col-lg-7 p-4 p-md-5 checkout-left-col">
              <div class="checkout-breadcrumb mb-3 d-flex align-items-center gap-2 flex-wrap">
                <span>Carrito</span>
                <i class="bi bi-chevron-right small"></i>
                <span class="active-step">Información y Envío</span>
                <i class="bi bi-chevron-right small"></i>
                <span class="active-step">Pago con Mercado Pago</span>
              </div>

              <div class="express-mp-box mb-4 text-center">
                <span class="express-mp-label">Pago Rápido</span>
                <button type="button" class="btn btn-mercadopago w-100 py-2 fs-6" onclick="triggerExpressMercadoPago()">
                  <i class="bi bi-lightning-charge-fill me-1"></i> Checkout Express con Mercado Pago
                </button>
                <div class="mt-2 d-flex justify-content-center flex-wrap gap-1">
                  <span class="mp-badge-pill">VISA</span>
                  <span class="mp-badge-pill">Mastercard</span>
                  <span class="mp-badge-pill">AMEX</span>
                  <span class="mp-badge-pill">OXXO</span>
                </div>
              </div>

              <div class="text-center text-muted small my-3 position-relative">
                <hr class="my-0" />
                <span class="bg-white px-3 position-relative" style="top: -10px;">O completa tus datos de entrega</span>
              </div>

              <form id="shopifyCheckoutForm" onsubmit="submitCheckoutOrder(event)">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <h6 class="fw-bold mb-0">1. Contacto</h6>
                  <a href="#" class="small text-decoration-none fw-semibold" style="color: var(--krn-gold-dark);" onclick="event.preventDefault(); bootstrap.Modal.getInstance(document.getElementById('shopifyCheckoutModal')).hide(); bootstrap.Modal.getOrCreateInstance(document.getElementById('loginModal')).show();">
                    <i class="bi bi-person me-1"></i>Iniciar sesión
                  </a>
                </div>
                <div class="row g-2 mb-3">
                  <div class="col-md-7">
                    <input type="email" id="chkEmail" class="form-control" placeholder="Correo electrónico (para recibo y guía)" required />
                  </div>
                  <div class="col-md-5">
                    <input type="tel" id="chkPhone" class="form-control" placeholder="Teléfono (ej. 664 123 4567)" required />
                  </div>
                </div>

                <h6 class="fw-bold mb-2">2. Entrega</h6>
                <div class="row g-2 mb-3">
                  <div class="col-6">
                    <div class="form-check border rounded-3 p-3 h-100" style="background-color: var(--krn-pearl-bg);">
                      <input class="form-check-input" type="radio" name="deliveryType" id="delLocal" value="local" checked onchange="recalculateCheckoutTotals()" />
                      <label class="form-check-label fw-semibold small d-block" for="delLocal">
                        Envío Local (Tijuana / Rosarito)
                        <span class="d-block text-muted fw-normal">Gratis en pedidos +$1,500 MXN</span>
                      </label>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="form-check border rounded-3 p-3 h-100" style="background-color: var(--krn-pearl-bg);">
                      <input class="form-check-input" type="radio" name="deliveryType" id="delPickup" value="pickup" onchange="recalculateCheckoutTotals()" />
                      <label class="form-check-label fw-semibold small d-block" for="delPickup">
                        Recoger en Punto KRNIVORO
                        <span class="d-block text-muted fw-normal">Sin costo · Coordinar horario</span>
                      </label>
                    </div>
                  </div>
                </div>

                <div id="shippingAddressBlock" class="row g-2 mb-4">
                  <div class="col-12">
                    <input type="text" id="chkFullName" class="form-control" placeholder="Nombre y apellidos completos" required />
                  </div>
                  <div class="col-12">
                    <input type="text" id="chkAddress" class="form-control" placeholder="Calle, número exterior/interior y colonia" required />
                  </div>
                  <div class="col-md-5">
                    <select id="chkCity" class="form-select" onchange="recalculateCheckoutTotals()">
                      <option value="Tijuana">Tijuana, B.C.</option>
                      <option value="Playas de Rosarito">Playas de Rosarito, B.C.</option>
                      <option value="Ensenada">Ensenada / Valle de Guadalupe</option>
                      <option value="Nacional">Envío Nacional (Secos/Vinos)</option>
                    </select>
                  </div>
                  <div class="col-md-4">
                    <input type="text" id="chkZip" class="form-control" placeholder="Código Postal" required />
                  </div>
                  <div class="col-md-3">
                    <input type="text" id="chkNotes" class="form-control" placeholder="Refs." />
                  </div>
                </div>

                <h6 class="fw-bold mb-1">3. Pago Seguro</h6>
                <p class="small text-muted mb-2">Todas las transacciones son seguras y están encriptadas con Mercado Pago.</p>

                <div class="payment-method-option p-3 mb-4">
                  <div class="d-flex justify-content-between align-items-center">
                    <div class="fw-bold text-dark d-flex align-items-center gap-2">
                      <i class="bi bi-shield-check text-info fs-5"></i>
                      <span>Mercado Pago Checkout Pro</span>
                    </div>
                    <div class="d-flex gap-1 flex-wrap">
                      <span class="mp-badge-pill">VISA</span>
                      <span class="mp-badge-pill">MC</span>
                      <span class="mp-badge-pill">AMEX</span>
                      <span class="mp-badge-pill">OXXO</span>
                    </div>
                  </div>
                  <div class="mt-3 pt-2 border-top small text-secondary">
                    <ul class="mb-2 ps-3">
                      <li>Tarjetas de crédito y débito (hasta <strong>3 y 6 MSI</strong> participantes).</li>
                      <li>Pago en efectivo en <strong>OXXO</strong> y tiendas participantes.</li>
                      <li>Compra Protegida por Mercado Pago México.</li>
                    </ul>
                    <div id="walletBrickContainer" class="mt-2"></div>
                  </div>
                </div>

                <button type="submit" id="checkoutSubmitBtn" class="btn btn-mercadopago w-100 py-3 fs-6 shadow">
                  <i class="bi bi-lock-fill me-2"></i>Pagar ahora con Mercado Pago
                </button>
              </form>
            </div>

            <div class="col-lg-5 p-4 p-md-5 checkout-right-col d-flex flex-column justify-content-between">
              <div>
                <h6 class="fw-bold text-uppercase small text-muted mb-3" style="letter-spacing: 0.1em;">Resumen del Pedido</h6>
                <div id="checkoutSummaryItems" class="d-grid gap-3 mb-4" style="max-height: 290px; overflow-y: auto;"></div>

                <div class="input-group mb-4">
                  <input type="text" id="checkoutCouponInput" class="form-control bg-white" placeholder="Código de descuento (ej. KRNIVORO10)" />
                  <button class="btn btn-outline-dark fw-semibold" type="button" onclick="applyCheckoutCoupon()">Aplicar</button>
                </div>

                <div class="border-top pt-3 small d-grid gap-2">
                  <div class="d-flex justify-content-between">
                    <span class="text-muted">Subtotal</span>
                    <span class="fw-semibold" id="chkSummarySubtotal">$0 MXN</span>
                  </div>
                  <div class="d-flex justify-content-between" id="chkDiscountRow" style="display: none !important;">
                    <span class="text-success">Descuento aplicado</span>
                    <span class="text-success fw-semibold" id="chkSummaryDiscount">-$0 MXN</span>
                  </div>
                  <div class="d-flex justify-content-between">
                    <span class="text-muted">Envío</span>
                    <span class="fw-semibold" id="chkSummaryShipping">Gratis</span>
                  </div>
                  <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-1">
                    <span class="fs-6 fw-bold">Total</span>
                    <div>
                      <span class="text-muted small me-1">MXN</span>
                      <span class="fs-4 fw-bold text-dark" id="chkSummaryTotal">$0 MXN</span>
                    </div>
                  </div>
                </div>
              </div>

              <div class="mt-4 pt-3 border-top small text-muted">
                <div class="d-flex align-items-center gap-2 mb-1">
                  <i class="bi bi-snow2 text-info"></i>
                  <span>Cadena de frío garantizada en cortes frescos.</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                  <i class="bi bi-shield-check text-success"></i>
                  <span>Compra protegida · Casa KRNIVORO</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- MERCADO PAGO SANDBOX MODAL -->
  <div class="modal fade" id="mpSimulationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
        <div class="p-3 text-white d-flex justify-content-between align-items-center" style="background-color: var(--mp-blue);">
          <div class="fw-bold d-flex align-items-center gap-2">
            <i class="bi bi-shield-check fs-5"></i>
            <span>Mercado Pago · Pasarela Casa KRNIVORO</span>
          </div>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body p-4 text-center" id="mpSimulationBody"></div>
      </div>
    </div>
  </div>

  <!-- QUICK VIEW MODAL -->
  <div class="modal fade" id="quickViewModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
        <div class="modal-body p-0">
          <div class="row g-0">
            <div class="col-md-6 d-flex align-items-center justify-content-center p-4 border-end" style="background: radial-gradient(circle, #ffffff 20%, #f4efe6 100%); border-color: var(--krn-border-pearl) !important;">
              <img id="qvImage" src="" alt="" class="w-100" style="height: 320px; object-fit: contain; filter: drop-shadow(0 12px 18px rgba(28,25,23,0.16));" />
            </div>
            <div class="col-md-6 p-4 d-flex flex-column justify-content-between bg-white">
              <div>
                <div class="d-flex justify-content-between align-items-start">
                  <span id="qvCategory" class="product-cat-label"></span>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <h3 id="qvTitle" class="h4 fw-bold mt-2 mb-1"></h3>
                <div id="qvSpec" class="small text-muted mb-3"></div>
                <div id="qvPrice" class="fs-4 fw-bold text-dark mb-3"></div>
                <p id="qvDesc" class="small text-secondary" style="line-height: 1.65;"></p>
              </div>

              <div class="pt-3 border-top">
                <div class="d-flex align-items-center gap-3 mb-3">
                  <label class="small fw-bold">Cantidad:</label>
                  <div class="input-group" style="width: 130px;">
                    <button class="btn btn-outline-secondary" type="button" onclick="adjustQvQty(-1)">-</button>
                    <input type="number" id="qvQtyInput" class="form-control text-center fw-bold" value="1" min="1" />
                    <button class="btn btn-outline-secondary" type="button" onclick="adjustQvQty(1)">+</button>
                  </div>
                </div>
                <button id="qvAddBtn" class="btn btn-gold w-100">
                  <i class="bi bi-bag-plus me-2"></i>Agregar al Carrito
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- LIVE SEARCH MODAL -->
  <div class="modal fade" id="searchModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-4 border-0 shadow-lg">
        <div class="modal-body p-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="font-serif-luxury fw-bold mb-0">Buscar en Casa KRNIVORO</h6>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <input type="text" id="modalSearchInput" class="form-control form-control-lg mb-3" placeholder="Escribe Rib Eye, Nebbiolo, Queso, Creatina..." />
          <div id="modalSearchResults" class="list-group" style="max-height: 300px; overflow-y: auto;"></div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    const ASSET_BASE = "{{ asset('') }}";

    const MP_CONFIG = {
      publicKey: 'APP_USR-XXXXXXXX-XXXX-XXXX-XXXX-XXXXXXXXXXXX',
      locale: 'es-MX',
      createPreferenceEndpoint: ''
    };

    const PRODUCTS = [
      { id: 1, category: 'Cortes Premium', badge: 'World Steak Gold', name: 'Rib Eye Argentino', spec: 'Precio por Kilogramo · Angus 120 días', price: 798, unit: '/ kg', img: ASSET_BASE + 'Krnivoro/Carnes PNG/rib-eye-Photoroom.png', desc: 'Corte estrella de lomo vetado argentino de raza Angus (máximo 2 dientes) con terminación de 120 días a grano. Marmoleo abundante y jugosidad excepcional.' },
      { id: 2, category: 'Cortes Premium', badge: 'Origen Argentino', name: 'New York Strip', spec: 'Precio por Kilogramo · Calidad SP', price: 730, unit: '/ kg', img: ASSET_BASE + 'Krnivoro/Carnes PNG/new-york-Photoroom.png', desc: 'Bife angosto argentino con balance ideal entre firmeza, textura tierna y cobertura de grasa natural.' },
      { id: 3, category: 'Cortes Premium', badge: 'Medalla Plata & Bronce', name: 'Filete de Res (Lomo)', spec: 'Precio por Kilogramo · Pampamía', price: 1018, unit: '/ kg', img: ASSET_BASE + 'Krnivoro/Carnes PNG/filete-Photoroom.png', desc: 'El corte más suave y magro de la res, galardonado en el World Steak Challenge. Ideal para medallones al sartén o parrilla.' },
      { id: 4, category: 'Cortes Premium', badge: 'Favorito Parrillero', name: 'Picanha (Tapa de Cuadril)', spec: 'Precio por Kilogramo · Pampamía', price: 800, unit: '/ kg', img: ASSET_BASE + 'Krnivoro/Carnes PNG/picanha-Photoroom.png', desc: 'Auténtica tapa de cuadril argentina con capa de grasa uniforme que aporta un sabor ahumado inigualable a las brasas.' },
      { id: 5, category: 'Cortes Premium', badge: 'Corte Selecto', name: 'Tri Tip (Colita de Cuadril)', spec: 'Precio por Kilogramo · Pampamía', price: 580, unit: '/ kg', img: ASSET_BASE + 'Krnivoro/Carnes PNG/tri-tip-Photoroom.png', desc: 'Corte triangular jugoso y versátil, perfecto para sellar a fuego alto y terminar a fuego indirecto.' },
      { id: 6, category: 'Cortes Premium', badge: 'Angus Beef', name: 'Flank Steak (Vacío)', spec: 'Precio por Kilogramo · Pampeana', price: 518, unit: '/ kg', img: ASSET_BASE + 'Krnivoro/Carnes PNG/flank-Photoroom.png', desc: 'Corte fibroso lleno de sabor intenso, ideal para marinar, asar rápido y rebanar contra la fibra.' },
      { id: 7, category: 'Cortes Premium', badge: 'Clásico Asador', name: 'Arrachera Premium', spec: 'Precio por Kilogramo · Pampamía', price: 600, unit: '/ kg', img: ASSET_BASE + 'Krnivoro/Carnes PNG/arrachera-Photoroom.png', desc: 'Arrachera seleccionada de res argentina, extremadamente suave y lista para la parrilla.' },
      { id: 8, category: 'Cortes Premium', badge: 'Origen Argentino', name: 'Diezmillo (Aguja)', spec: 'Precio por Kilogramo · Pampamía', price: 478, unit: '/ kg', img: ASSET_BASE + 'Krnivoro/Carnes PNG/diezmillo-Photoroom.png', desc: 'Corte con excelente marmoleo natural, ideal para asados familiares, hamburguesas gourmet o cocción lenta.' },
      { id: 9, category: 'Vinos', badge: 'Valle de Guadalupe', name: 'Ego Stoico 2022 · Nebbiolo 100%', spec: 'Botella 750 ml · Reserva', price: 550, unit: '', img: ASSET_BASE + 'Krnivoro/Vinos PNG/ego-tinto-Photoroom.png', desc: 'Vista: Violeta intenso. Nariz: Fresas, cerezas, ciruelas maduras, vainilla, tabaco y coco. Boca: Entrada suave y envolvente.' },
      { id: 10, category: 'Vinos', badge: 'Edición Especial', name: 'Manzini Syrah', spec: 'Botella 750 ml · Valle de Guadalupe', price: 600, unit: '', img: ASSET_BASE + 'Krnivoro/Vinos PNG/syrah-Photoroom.png', desc: 'Vista: Rojo carmesí con matices teja. Nariz: Frutos negros y rojos, especias, tabaco, vainilla y coco. Boca: Suave y redonda.' },
      { id: 11, category: 'Vinos', badge: 'Ensamble Tinto', name: 'Resiliencia · Cabernet Malbec', spec: 'Botella 750 ml · Valle de Guadalupe', price: 550, unit: '', img: ASSET_BASE + 'Krnivoro/Vinos PNG/resilensia-Photoroom.png', desc: 'Color rojo granate. Nariz: Frutos rojos compotados, cacao tostado y tabaco. Boca: Taninos redondos con notas ahumadas y frutos secos.' },
      { id: 12, category: 'Vinos', badge: 'Valle de Guadalupe', name: 'Kapricho Grenache', spec: 'Botella 750 ml · Tinto', price: 550, unit: '', img: ASSET_BASE + 'Krnivoro/Vinos PNG/kpricho-grenache-Photoroom.png', desc: 'Vino expresivo y equilibrado del Valle de Guadalupe, ideal para acompañar carnes asadas y quesos semimaduros.' },
      { id: 13, category: 'Vinos', badge: 'Vino Rosado', name: 'Kaprichosa Rosé', spec: 'Botella 750 ml · Valle de Guadalupe', price: 450, unit: '', img: ASSET_BASE + 'Krnivoro/Vinos PNG/kprichosa-Photoroom.png', desc: 'Vista: Rosado piel de cebolla. Nariz: Durazno, chabacano, fresas y especias. Boca: Entrada suave con acidez marcada y frutos en almíbar.' },
      { id: 14, category: 'Vinos', badge: 'Sparkling Water', name: 'Agua Saratoga Sparkling', spec: 'Botella 28 fl oz (828 ml)', price: 200, unit: '', img: ASSET_BASE + 'Krnivoro/Vinos PNG/agua-saratoga-Photoroom.png', desc: 'Agua mineral carbonatada de manantial en botella azul cobalto icónica, perfecta para limpiar el paladar entre cortes y vinos.' },
      { id: 15, category: 'Gourmet & Quesos', badge: 'Res Argentina', name: 'Machaca de Res Argentina', spec: 'Bolsa 300 g · Calidad Garantizada', price: 450, unit: '', img: ASSET_BASE + 'Krnivoro/Gourmet PNG/machaca-res-argentina-300g-Photoroom.png', desc: 'Machaca artesanal elaborada con carne de res argentina seleccionada. Textura fina y sabor auténtico.' },
      { id: 16, category: 'Gourmet & Quesos', badge: '100% Natural', name: 'Carne Seca Cecina', spec: 'Empaque Gourmet · Alta Proteína', price: 350, unit: '', img: ASSET_BASE + 'Krnivoro/Gourmet PNG/carne-seca-cecina-Photoroom.png', desc: 'Láminas de cecina de res curadas y deshidratadas al punto exacto para botana o parrilla.' },
      { id: 17, category: 'Gourmet & Quesos', badge: 'Del Valle', name: 'Aceituna del Valle', spec: 'Bolsa 170 g · Gourmet', price: 200, unit: '', img: ASSET_BASE + 'Krnivoro/Gourmet PNG/aceituna-del-valle-170g-Photoroom.png', desc: 'Aceitunas verdes seleccionadas del Valle de Guadalupe, curadas artesanalmente.' },
      { id: 18, category: 'Gourmet & Quesos', badge: 'Snack Saludable', name: 'Almendras Naturales Krnivoro', spec: 'Bolsa 100 g · 100% Natural', price: 100, unit: '', img: ASSET_BASE + 'Krnivoro/Gourmet PNG/almendras-100g-Photoroom.png', desc: 'Almendras enteras seleccionadas, sin azúcar ni conservadores añadidos.' },
      { id: 19, category: 'Gourmet & Quesos', badge: 'Producto del Mar', name: 'Camarón Seco Seleccionado', spec: 'Bolsa 250 g · Secado Natural', price: 150, unit: '', img: ASSET_BASE + 'Krnivoro/Gourmet PNG/camaron-seco-Photoroom.png', desc: 'Camarón entero secado al sol, alto en proteína y sin conservadores.' },
      { id: 20, category: 'Gourmet & Quesos', badge: 'Crujiente', name: 'Chicharrón de Puerco', spec: 'Bolsa 250 g · Frito en su punto', price: 100, unit: '', img: ASSET_BASE + 'Krnivoro/Gourmet PNG/chicharron-puerco-Photoroom.png', desc: 'Chicharrón de cerdo crocante y sabroso, cero carbohidratos, ideal para acompañar guacamole y salsas.' },
      { id: 21, category: 'Gourmet & Quesos', badge: 'Aceite de Aguacate', name: 'Salsa Macha Cuatro Semillas', spec: 'Frasco Artesanal · Chile y Tradición', price: 250, unit: '', img: ASSET_BASE + 'Krnivoro/Gourmet PNG/salsa-macha-cuatro-semillas-Photoroom.png', desc: 'Salsa macha artesanal elaborada con cuatro semillas tostadas en aceite de aguacate puro.' },
      { id: 22, category: 'Gourmet & Quesos', badge: 'Aceite de Aguacate', name: 'Salsa Macha Mezcla de Chiles', spec: 'Frasco Artesanal · Chile y Tradición', price: 250, unit: '', img: ASSET_BASE + 'Krnivoro/Gourmet PNG/salsa-macha-mezcla-chiles-Photoroom.png', desc: 'Combinación equilibrada de chiles secos tostados en aceite de aguacate.' },
      { id: 23, category: 'Gourmet & Quesos', badge: 'Aceite de Aguacate', name: 'Salsa Macha Chile Morita, Cacahuate y Almendra', spec: 'Frasco Artesanal · Chile y Tradición', price: 250, unit: '', img: ASSET_BASE + 'Krnivoro/Gourmet PNG/salsa-macha-morita-cacahuate-almendra-Photoroom.png', desc: 'Notas ahumadas de chile morita con trozos crujientes de cacahuate y almendra.' },
      { id: 24, category: 'Gourmet & Quesos', badge: '100% Leche de Vaca', name: 'Queso Oaxaca Artesanal', spec: 'Pieza Empacada al Alto Vacío', price: 250, unit: '', img: ASSET_BASE + 'Krnivoro/Gourmet PNG/queso-oaxaca-Photoroom.png', desc: 'Queso artesanal de hebra suave, elaborado 100% con leche de vaca, cuajo y sal.' },
      { id: 25, category: 'Gourmet & Quesos', badge: '100% Leche de Vaca', name: 'Queso Fresco Artesanal', spec: 'Pieza Empacada al Alto Vacío', price: 250, unit: '', img: ASSET_BASE + 'Krnivoro/Gourmet PNG/queso-fresco-Photoroom.png', desc: 'Queso fresco de rancho de textura suave y sabor lácteo puro.' },
      { id: 26, category: 'Gourmet & Quesos', badge: 'Tipo Quesadilla', name: 'Queso Chiltepín Artesanal', spec: 'Pieza Empacada al Alto Vacío', price: 250, unit: '', img: ASSET_BASE + 'Krnivoro/Gourmet PNG/queso-chiltepin-Photoroom.png', desc: 'Queso fundible tipo quesadilla infusionado con auténtico chile chiltepín.' },
      { id: 27, category: 'Gourmet & Quesos', badge: 'Gourmet', name: 'Queso con Aceituna', spec: 'Pieza Empacada al Alto Vacío', price: 250, unit: '', img: ASSET_BASE + 'Krnivoro/Gourmet PNG/queso-aceituna-Photoroom.png', desc: 'Queso artesanal madurado con trozos de aceituna verde del Valle.' },
      { id: 28, category: 'Gourmet & Quesos', badge: 'Gourmet', name: 'Queso con Albahaca', spec: 'Pieza Empacada al Alto Vacío', price: 250, unit: '', img: ASSET_BASE + 'Krnivoro/Gourmet PNG/queso-albaca-Photoroom.png', desc: 'Queso artesanal aromático con hojas frescas de albahaca.' },
      { id: 29, category: 'Gourmet & Quesos', badge: 'Origen Sonora', name: 'Chiltepín de Sonora 100% Natural', spec: 'Bolsa Resellable · Picante Salvaje', price: 200, unit: '', img: ASSET_BASE + 'Krnivoro/Gourmet PNG/chiltepin-sonora-Photoroom.png', desc: 'Chiltepín silvestre del desierto sonorense para paladares que buscan picor auténtico.' },
      { id: 30, category: 'Gourmet & Quesos', badge: 'Origen Francia', name: 'Fleur de Sel de Guérande', spec: 'Bolsa 250 g · Sal Marina Premium', price: 150, unit: '', img: ASSET_BASE + 'Krnivoro/Gourmet PNG/sal-marina-premium-Photoroom.png', desc: 'La sal marina más pura y exclusiva del mundo, recolectada a mano en Francia. Ideal para terminar cortes premium.' },
      { id: 31, category: 'Gourmet & Quesos', badge: '100% Natural', name: 'Chimichurri Sauce Casa Krnivoro', spec: 'Frasco 400 g · Sin Conservadores', price: 300, unit: '', img: ASSET_BASE + 'Krnivoro/Gourmet PNG/chimichurri-Photoroom.png', desc: 'Receta tradicional argentina de perejil, ajo, especias y aceite de oliva para acompañar tus cortes.' },
      { id: 32, category: 'Gourmet & Quesos', badge: 'Con Chile Quebrado', name: 'Chimichurri Sauce Picante', spec: 'Frasco 400 g · Con Picante', price: 300, unit: '', img: ASSET_BASE + 'Krnivoro/Gourmet PNG/chimichurri-picante-Photoroom.png', desc: 'Nuestra receta clásica de chimichurri potenciada con chile quebrado.' },
      { id: 33, category: 'Gourmet & Quesos', badge: 'Infusionado', name: 'Aceite de Oliva Chile de Árbol', spec: 'Botella 500 ml', price: 250, unit: '', img: ASSET_BASE + 'Krnivoro/Gourmet PNG/aceite-oliva-chile-arbol-Photoroom.png', desc: 'Aceite de oliva extra virgen infusionado con chile de árbol tostado.' },
      { id: 34, category: 'Gourmet & Quesos', badge: 'Aromático', name: 'Aceite de Oliva Hierbas Finas', spec: 'Botella 500 ml', price: 250, unit: '', img: ASSET_BASE + 'Krnivoro/Gourmet PNG/aceite-oliva-hierbas-finas-Photoroom.png', desc: 'Aceite de oliva extra virgen macerado con selección de hierbas finas mediterráneas.' },
      { id: 35, category: 'Gourmet & Quesos', badge: 'Primera Extracción', name: 'Aceite de Oliva Extra Virgen', spec: 'Botella 500 ml', price: 250, unit: '', img: ASSET_BASE + 'Krnivoro/Gourmet PNG/aceite-oliva-extra-virgen-Photoroom.png', desc: 'Aceite de oliva extra virgen puro de acidez baja y notas frutales.' },
      { id: 36, category: 'Suplementos', badge: '35g Proteína · Zero Sugar', name: 'Bovine ISO Whey Protein Unflavored', spec: 'Bote 1 kg (2.2 lb) · Sin Endulcorantes', price: 950, unit: '', img: ASSET_BASE + 'Krnivoro/Suplementos PNG/iso-whey-protein-Photoroom.png', desc: 'Proteína aislada de suero 100% pura sin sabor, sin azúcar, sin carbohidratos y sin colorantes artificiales.' },
      { id: 37, category: 'Suplementos', badge: '60 Servicios · 5g/scoop', name: 'Creatine Monohydrate Unflavored', spec: 'Bote 300 g (10.6 oz) · Zero Additives', price: 650, unit: '', img: ASSET_BASE + 'Krnivoro/Suplementos PNG/creatine-Photoroom.png', desc: 'Monohidrato de creatina micronizada de máxima pureza para fuerza, recuperación óptima y rendimiento.' },
      { id: 38, category: 'Miembro Oficial', badge: 'Edición Maestro Parrillero', name: 'Mandil Parrillero Cuero & Lona', spec: 'Herrajes Metálicos · Logo Grabado', price: 1900, unit: '', img: ASSET_BASE + 'Krnivoro/Ropa y accesorios PNG/mandil-parrillero-Photoroom.png', desc: 'Mandil artesanal de uso rudo en lona encerada negra con aplicaciones de piel genuina y escudo Casa KRNIVORO.' },
      { id: 39, category: 'Miembro Oficial', badge: 'Edición Especial', name: 'Camisa Maja Krnivoro Verde', spec: 'Manga Larga · Bordado Dorado', price: 800, unit: '', img: ASSET_BASE + 'Krnivoro/Ropa y accesorios PNG/camisa-maja-verde-Photoroom.png', desc: 'Camisa táctica/outdoor color verde olivo con bordado oficial Casa KRNIVORO en hilo dorado.' },
      { id: 40, category: 'Miembro Oficial', badge: 'Edición Especial', name: 'Camisa Maja Krnivoro Negra', spec: 'Manga Larga · Bordado Dorado', price: 800, unit: '', img: ASSET_BASE + 'Krnivoro/Ropa y accesorios PNG/camisa-maja-negra-Photoroom.png', desc: 'Camisa negra de corte ejecutivo/outdoor con monograma y tipografía Casa KRNIVORO bordada.' },
      { id: 41, category: 'Miembro Oficial', badge: 'Miembro Oficial', name: 'Polo Miembro Oficial Blanca', spec: 'Algodón Piqué Premium · Bordado Oro', price: 500, unit: '', img: ASSET_BASE + 'Krnivoro/Ropa y accesorios PNG/polo-blanca-Photoroom.png', desc: 'Playera tipo polo blanca con emblema Casa KRNIVORO bordado en el pecho.' },
      { id: 42, category: 'Miembro Oficial', badge: 'Miembro Oficial', name: 'Polo Miembro Oficial Negra', spec: 'Algodón Piqué Premium · Bordado Oro', price: 500, unit: '', img: ASSET_BASE + 'Krnivoro/Ropa y accesorios PNG/polo-negra-Photoroom.png', desc: 'Playera tipo polo negra elegante con emblema dorado Casa KRNIVORO.' },
      { id: 43, category: 'Miembro Oficial', badge: 'Richardson Snapback', name: 'Gorra Casa Krnivoro Flat Bill', spec: 'Parche Fuego & Montaña · Ajustable', price: 500, unit: '', img: ASSET_BASE + 'Krnivoro/Ropa y accesorios PNG/gorra-casa-krnivoro-parche-Photoroom.png', desc: 'Gorra visera plana negra con parche frontal Casa KRNIVORO Banchetto.' },
      { id: 44, category: 'Miembro Oficial', badge: 'Bordado 3D Oro', name: 'Gorra Krnivoro Logo Bordado', spec: 'Negra · Malla Trasera', price: 500, unit: '', img: ASSET_BASE + 'Krnivoro/Ropa y accesorios PNG/gorra-krnivoro-logo-Photoroom.png', desc: 'Gorra trucker negra con los cuernos dorados de Casa KRNIVORO bordados en alto relieve.' },
      { id: 45, category: 'Miembro Oficial', badge: 'Racing Edition', name: 'Gorra Manzini RD Verde', spec: 'Kamel 815 · Parche Bordado', price: 500, unit: '', img: ASSET_BASE + 'Krnivoro/Ropa y accesorios PNG/gorra-mazini-rd-verde-Photoroom.png', desc: 'Gorra verde militar edición especial Manzini Racing Development.' },
      { id: 46, category: 'Miembro Oficial', badge: 'Grabado Láser', name: 'Termo Krnivoro Yeti 20 oz', spec: 'Acero Inoxidable Negro Mate', price: 450, unit: '', img: ASSET_BASE + 'Krnivoro/Ropa y accesorios PNG/termo-krnivoro-yeti-Photoroom.png', desc: 'Vaso térmico insulado en negro mate con grabado láser oficial Casa KRNIVORO @krnivoro.com.' },
      { id: 47, category: 'Miembro Oficial', badge: 'Madera Noble', name: 'Tabla Oficial Casa Krnivoro', spec: 'Canal para Jugos · Logo Grabado', price: 300, unit: '', img: ASSET_BASE + 'Krnivoro/Ropa y accesorios PNG/tabla-oficial-Photoroom.png', desc: 'Tabla parrillera de madera sólida con canal perimetral para jugos y logotipo grabado.' }
    ];

    let activeCategory = 'Todos';
    let searchQuery = '';
    let sortMode = 'featured';
    let cart = JSON.parse(localStorage.getItem('krnivoro_cart_v1')) || [];
    let currentUser = JSON.parse(localStorage.getItem('krnivoro_user_v1')) || null;
    let currentQvProductId = null;
    let discountPercent = 0;

    function formatMXN(amount) {
      return '$' + amount.toLocaleString('es-MX') + ' MXN';
    }

    function updateAuthUI() {
      const accountBtns = document.querySelectorAll('.user-account-btn');
      const guestForms = document.getElementById('guestAuthForms');
      const loggedView = document.getElementById('loggedInAccountView');

      if (currentUser) {
        accountBtns.forEach(btn => {
          btn.classList.add('logged-in');
          btn.innerHTML = '<i class="bi bi-person-check-fill"></i>';
          btn.title = `Cuenta: ${currentUser.name}`;
        });
        guestForms.classList.add('d-none');
        loggedView.classList.remove('d-none');
        document.getElementById('accountUserName').textContent = currentUser.name;
        document.getElementById('accountUserEmail').textContent = currentUser.email;

        const chkEmail = document.getElementById('chkEmail');
        const chkFullName = document.getElementById('chkFullName');
        const chkPhone = document.getElementById('chkPhone');
        if (chkEmail && !chkEmail.value) chkEmail.value = currentUser.email;
        if (chkFullName && !chkFullName.value && currentUser.name) chkFullName.value = currentUser.name;
        if (chkPhone && !chkPhone.value && currentUser.phone) chkPhone.value = currentUser.phone;
      } else {
        accountBtns.forEach(btn => {
          btn.classList.remove('logged-in');
          btn.innerHTML = '<i class="bi bi-person"></i>';
          btn.title = 'Iniciar sesión / Mi Cuenta';
        });
        guestForms.classList.remove('d-none');
        loggedView.classList.add('d-none');
      }
    }

    function handleUserLogin(e) {
      e.preventDefault();
      const email = document.getElementById('loginEmailInput').value.trim();
      const nameFromEmail = email.split('@')[0].replace(/[._]/g, ' ');
      const formattedName = nameFromEmail.charAt(0).toUpperCase() + nameFromEmail.slice(1);

      currentUser = { name: formattedName, email: email, phone: '' };
      localStorage.setItem('krnivoro_user_v1', JSON.stringify(currentUser));
      updateAuthUI();
      e.target.reset();
      bootstrap.Modal.getInstance(document.getElementById('loginModal')).hide();
      showToast(`¡Bienvenido de vuelta, ${currentUser.name}!`);
    }

    function handleUserRegister(e) {
      e.preventDefault();
      const name = document.getElementById('regNameInput').value.trim();
      const email = document.getElementById('regEmailInput').value.trim();
      const phone = document.getElementById('regPhoneInput').value.trim();

      currentUser = { name, email, phone };
      localStorage.setItem('krnivoro_user_v1', JSON.stringify(currentUser));
      updateAuthUI();
      e.target.reset();
      bootstrap.Modal.getInstance(document.getElementById('loginModal')).hide();
      showToast(`¡Cuenta creada! Bienvenido a Casa KRNIVORO, ${name}`);
    }

    function logoutUser() {
      currentUser = null;
      localStorage.removeItem('krnivoro_user_v1');
      updateAuthUI();
      showToast('Has cerrado sesión correctamente.');
    }

    function renderProducts() {
      const grid = document.getElementById('productsGrid');
      let filtered = PRODUCTS.filter(p => {
        const matchCat = activeCategory === 'Todos' || p.category === activeCategory;
        const matchSearch =
          p.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
          p.category.toLowerCase().includes(searchQuery.toLowerCase()) ||
          p.spec.toLowerCase().includes(searchQuery.toLowerCase());
        return matchCat && matchSearch;
      });

      if (sortMode === 'price-asc') {
        filtered.sort((a, b) => a.price - b.price);
      } else if (sortMode === 'price-desc') {
        filtered.sort((a, b) => b.price - a.price);
      }

      if (filtered.length === 0) {
        grid.innerHTML = `
          <div class="col-12 text-center py-5">
            <i class="bi bi-search fs-1 text-muted"></i>
            <h5 class="mt-3">No encontramos productos con "${searchQuery}"</h5>
            <button class="btn btn-outline-dark btn-sm mt-2" onclick="resetFilters()">Ver todo el catálogo</button>
          </div>
        `;
        return;
      }

      grid.innerHTML = filtered.map(product => `
        <div class="col-6 col-md-4 col-lg-3">
          <div class="product-card">
            <div class="product-img-wrap">
              <span class="product-badge">${product.badge}</span>
              <img src="${product.img}" alt="${product.name}" loading="lazy" />
              <div class="product-hover-actions">
                <button class="btn btn-white bg-white border shadow-sm btn-sm flex-grow-1 fw-semibold" onclick="openQuickView(${product.id})">
                  <i class="bi bi-eye me-1"></i>Vista Rápida
                </button>
              </div>
            </div>
            <div class="product-body">
              <div>
                <div class="product-cat-label">${product.category}</div>
                <h3 class="product-title">${product.name}</h3>
                <div class="product-spec">${product.spec}</div>
              </div>
              <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                <div class="product-price">
                  ${formatMXN(product.price)} <small class="text-muted fw-normal" style="font-size:0.75rem;">${product.unit}</small>
                </div>
                <button class="btn btn-dark btn-sm rounded-pill px-3" onclick="addToCartById(${product.id})" title="Agregar al carrito">
                  <i class="bi bi-bag-plus"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
      `).join('');
    }

    function filterCatalogFromNav(category) {
      activeCategory = category;
      document.querySelectorAll('#categoryTabs .nav-link').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.category === category);
      });
      renderProducts();
    }

    function resetFilters() {
      activeCategory = 'Todos';
      searchQuery = '';
      document.getElementById('catalogSearchInput').value = '';
      document.querySelectorAll('#categoryTabs .nav-link').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.category === 'Todos');
      });
      renderProducts();
    }

    function openQuickView(id) {
      const product = PRODUCTS.find(p => p.id === id);
      if (!product) return;
      currentQvProductId = id;
      document.getElementById('qvImage').src = product.img;
      document.getElementById('qvCategory').textContent = product.category + ' · ' + product.badge;
      document.getElementById('qvTitle').textContent = product.name;
      document.getElementById('qvSpec').textContent = product.spec;
      document.getElementById('qvPrice').textContent = formatMXN(product.price) + ' ' + product.unit;
      document.getElementById('qvDesc').textContent = product.desc;
      document.getElementById('qvQtyInput').value = 1;

      bootstrap.Modal.getOrCreateInstance(document.getElementById('quickViewModal')).show();
    }

    function adjustQvQty(delta) {
      const input = document.getElementById('qvQtyInput');
      input.value = Math.max(1, (parseInt(input.value, 10) || 1) + delta);
    }

    document.getElementById('qvAddBtn').addEventListener('click', () => {
      const qty = Math.max(1, parseInt(document.getElementById('qvQtyInput').value, 10) || 1);
      if (currentQvProductId) {
        addToCartById(currentQvProductId, qty);
        bootstrap.Modal.getInstance(document.getElementById('quickViewModal')).hide();
      }
    });

    function saveCart() {
      localStorage.setItem('krnivoro_cart_v1', JSON.stringify(cart));
      updateCartUI();
    }

    function addToCartById(id, qty = 1) {
      const product = PRODUCTS.find(p => p.id === id);
      if (!product) return;
      const existing = cart.find(item => item.id === id);
      if (existing) {
        existing.qty += qty;
      } else {
        cart.push({ id: product.id, name: product.name, price: product.price, unit: product.unit, img: product.img, qty });
      }
      saveCart();
      showToast(`"${product.name}" agregado a tu pedido`);
    }

    function updateCartQty(id, delta) {
      const item = cart.find(i => i.id === id);
      if (!item) return;
      item.qty += delta;
      if (item.qty <= 0) {
        cart = cart.filter(i => i.id !== id);
      }
      saveCart();
    }

    function removeFromCart(id) {
      cart = cart.filter(i => i.id !== id);
      saveCart();
    }

    function updateCartUI() {
      const totalCount = cart.reduce((acc, item) => acc + item.qty, 0);
      document.querySelectorAll('.cart-count-badge').forEach(el => {
        el.textContent = totalCount;
      });

      const container = document.getElementById('cartItemsContainer');
      const subtotalEl = document.getElementById('cartSubtotal');

      if (cart.length === 0) {
        container.innerHTML = `
          <div class="text-center py-5 my-4">
            <i class="bi bi-bag-x fs-1 text-muted"></i>
            <h6 class="mt-3 fw-bold">Tu carrito está vacío</h6>
            <p class="small text-muted">Explora nuestros cortes argentinos, vinos del Valle y productos gourmet.</p>
          </div>
        `;
        subtotalEl.textContent = '$0 MXN';
        return;
      }

      let subtotal = 0;
      container.innerHTML = cart.map(item => {
        const lineTotal = item.price * item.qty;
        subtotal += lineTotal;
        return `
          <div class="d-flex gap-3 bg-white p-2 rounded-3 mb-2 border align-items-center" style="border-color: var(--krn-border-pearl) !important;">
            <img src="${item.img}" alt="${item.name}" style="width: 64px; height: 64px; object-fit: contain; background: radial-gradient(circle, #ffffff 20%, #f1ece1 100%); padding: 5px; border-radius: 8px; border: 1px solid #e6dfd3;" />
            <div class="flex-grow-1">
              <div class="fw-bold small">${item.name}</div>
              <div class="text-muted" style="font-size: 0.78rem;">${formatMXN(item.price)} ${item.unit}</div>
              <div class="d-flex align-items-center gap-2 mt-1">
                <button class="btn btn-outline-secondary btn-sm py-0 px-2" onclick="updateCartQty(${item.id}, -1)">-</button>
                <span class="small fw-bold">${item.qty}</span>
                <button class="btn btn-outline-secondary btn-sm py-0 px-2" onclick="updateCartQty(${item.id}, 1)">+</button>
              </div>
            </div>
            <div class="text-end">
              <div class="fw-bold small">${formatMXN(lineTotal)}</div>
              <button class="btn btn-link text-danger btn-sm p-0 mt-1" onclick="removeFromCart(${item.id})" title="Eliminar">
                <i class="bi bi-trash"></i>
              </button>
            </div>
          </div>
        `;
      }).join('');

      subtotalEl.textContent = formatMXN(subtotal);
    }

    function openShopifyCheckout() {
      if (cart.length === 0) {
        showToast('Agrega al menos un producto antes de pagar.');
        return;
      }
      const cartCanvas = bootstrap.Offcanvas.getInstance(document.getElementById('cartOffcanvas'));
      if (cartCanvas) cartCanvas.hide();
      recalculateCheckoutTotals();
      bootstrap.Modal.getOrCreateInstance(document.getElementById('shopifyCheckoutModal')).show();
    }

    function applyCheckoutCoupon() {
      const code = document.getElementById('checkoutCouponInput').value.trim().toUpperCase();
      if (code === 'KRNIVORO10') {
        discountPercent = 10;
        showToast('Cupón KRNIVORO10 aplicado (10% de descuento)');
      } else {
        discountPercent = 0;
        showToast('Cupón no válido. Prueba con KRNIVORO10');
      }
      recalculateCheckoutTotals();
    }

    function recalculateCheckoutTotals() {
      const summaryBox = document.getElementById('checkoutSummaryItems');
      const isPickup = document.getElementById('delPickup').checked;
      const addressBlock = document.getElementById('shippingAddressBlock');

      addressBlock.style.display = isPickup ? 'none' : 'flex';
      addressBlock.querySelectorAll('input').forEach(inp => {
        if (inp.id !== 'chkNotes') inp.required = !isPickup;
      });

      let subtotal = 0;
      summaryBox.innerHTML = cart.map(item => {
        const lineTotal = item.price * item.qty;
        subtotal += lineTotal;
        return `
          <div class="d-flex align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
              <div class="checkout-thumb-wrap">
                <img src="${item.img}" alt="${item.name}" />
                <span class="checkout-qty-pill">${item.qty}</span>
              </div>
              <div>
                <div class="fw-bold small lh-sm">${item.name}</div>
                <div class="text-muted" style="font-size: 0.75rem;">${formatMXN(item.price)} ${item.unit}</div>
              </div>
            </div>
            <div class="fw-bold small">${formatMXN(lineTotal)}</div>
          </div>
        `;
      }).join('');

      const discountAmount = Math.round(subtotal * (discountPercent / 100));
      const afterDiscount = subtotal - discountAmount;

      let shippingCost = 0;
      if (!isPickup) {
        const city = document.getElementById('chkCity').value;
        if (city === 'Nacional') {
          shippingCost = afterDiscount >= 2500 ? 0 : 250;
        } else {
          shippingCost = afterDiscount >= 1500 ? 0 : 120;
        }
      }

      const finalTotal = afterDiscount + shippingCost;

      document.getElementById('chkSummarySubtotal').textContent = formatMXN(subtotal);
      const discRow = document.getElementById('chkDiscountRow');
      if (discountAmount > 0) {
        discRow.style.setProperty('display', 'flex', 'important');
        document.getElementById('chkSummaryDiscount').textContent = '-' + formatMXN(discountAmount);
      } else {
        discRow.style.setProperty('display', 'none', 'important');
      }

      document.getElementById('chkSummaryShipping').textContent = shippingCost === 0 ? 'Gratis' : formatMXN(shippingCost);
      document.getElementById('chkSummaryTotal').textContent = formatMXN(finalTotal);

      return { subtotal, discountAmount, shippingCost, finalTotal, isPickup };
    }

    async function triggerExpressMercadoPago() {
      const totals = recalculateCheckoutTotals();
      await processMercadoPagoCheckout({
        email: document.getElementById('chkEmail').value || (currentUser ? currentUser.email : 'cliente@krnivoro.com'),
        phone: document.getElementById('chkPhone').value || 'No especificado',
        fullName: document.getElementById('chkFullName').value || (currentUser ? currentUser.name : 'Compra Express'),
        delivery: totals.isPickup ? 'Recolección en punto' : document.getElementById('chkCity').value,
        totals
      });
    }

    async function submitCheckoutOrder(e) {
      e.preventDefault();
      const totals = recalculateCheckoutTotals();
      const orderPayload = {
        email: document.getElementById('chkEmail').value,
        phone: document.getElementById('chkPhone').value,
        fullName: document.getElementById('chkFullName').value || 'Cliente Local',
        delivery: totals.isPickup
          ? 'Recolección en Punto Casa KRNIVORO'
          : `${document.getElementById('chkAddress').value}, ${document.getElementById('chkCity').value}, CP ${document.getElementById('chkZip').value}`,
        totals
      };

      await processMercadoPagoCheckout(orderPayload);
    }

    async function processMercadoPagoCheckout(orderData) {
      const orderFolio = 'KRN-' + Math.floor(100000 + Math.random() * 900000);
      const checkoutModal = bootstrap.Modal.getInstance(document.getElementById('shopifyCheckoutModal'));
      if (checkoutModal) checkoutModal.hide();

      const simBody = document.getElementById('mpSimulationBody');
      simBody.innerHTML = `
        <div class="mb-3">
          <span class="badge bg-info bg-opacity-10 text-info border border-info px-3 py-2">
            Orden #${orderFolio} · Mercado Pago México
          </span>
        </div>
        <h5 class="fw-bold mb-1">Total a pagar: ${formatMXN(orderData.totals.finalTotal)}</h5>
        <p class="small text-muted mb-3">Cliente: <strong>${orderData.fullName}</strong> · ${orderData.email}</p>

        <div class="p-3 rounded-3 border text-start small mb-3" style="background-color: var(--krn-pearl-bg);">
          <div class="fw-bold text-dark mb-1"><i class="bi bi-credit-card text-info me-1"></i> Métodos disponibles en esta preferencia:</div>
          <div class="text-muted">• Tarjeta de Crédito / Débito (Visa, Mastercard, AMEX)</div>
          <div class="text-muted">• Meses sin intereses participantes</div>
          <div class="text-muted">• Pago en efectivo OXXO / 7-Eleven</div>
        </div>

        <div class="d-grid gap-2">
          <button class="btn btn-mercadopago py-2 fw-bold" onclick="simulateApprovedPayment('${orderFolio}', ${orderData.totals.finalTotal})">
            <i class="bi bi-check-circle-fill me-2"></i>Simular Pago Aprobado (Sandbox)
          </button>
        </div>
      `;

      bootstrap.Modal.getOrCreateInstance(document.getElementById('mpSimulationModal')).show();
    }

    function simulateApprovedPayment(folio, total) {
      const simBody = document.getElementById('mpSimulationBody');
      simBody.innerHTML = `
        <div class="py-2">
          <i class="bi bi-check-circle-fill text-success" style="font-size: 3.2rem;"></i>
          <h4 class="fw-bold mt-2">¡Pago Acreditado!</h4>
          <p class="small text-muted mb-3">Folio de operación: <strong>${folio}</strong> por <strong>${formatMXN(total)}</strong></p>
          <div class="d-grid gap-2">
            <button class="btn btn-dark fw-semibold" data-bs-dismiss="modal">Continuar en Casa KRNIVORO</button>
          </div>
        </div>
      `;
      cart = [];
      saveCart();
    }

    let toastTimer;
    function showToast(msg) {
      const toast = document.getElementById('krnToast');
      document.getElementById('krnToastMsg').textContent = msg;
      toast.classList.add('show');
      clearTimeout(toastTimer);
      toastTimer = setTimeout(() => toast.classList.remove('show'), 3200);
    }

    function handleNewsletter(e) {
      e.preventDefault();
      e.target.reset();
      showToast('¡Bienvenido al Club Miembro Oficial Casa KRNIVORO!');
    }

    document.querySelectorAll('#categoryTabs .nav-link').forEach(btn => {
      btn.addEventListener('click', () => filterCatalogFromNav(btn.dataset.category));
    });

    document.getElementById('catalogSearchInput').addEventListener('input', e => {
      searchQuery = e.target.value;
      renderProducts();
    });

    document.getElementById('catalogSortSelect').addEventListener('change', e => {
      sortMode = e.target.value;
      renderProducts();
    });

    document.getElementById('modalSearchInput').addEventListener('input', e => {
      const q = e.target.value.trim().toLowerCase();
      const resultsBox = document.getElementById('modalSearchResults');
      if (!q) {
        resultsBox.innerHTML = '';
        return;
      }
      const matches = PRODUCTS.filter(p => p.name.toLowerCase().includes(q) || p.category.toLowerCase().includes(q)).slice(0, 6);
      resultsBox.innerHTML = matches.map(m => `
        <button type="button" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
          onclick="bootstrap.Modal.getInstance(document.getElementById('searchModal')).hide(); openQuickView(${m.id});">
          <div>
            <div class="fw-bold small">${m.name}</div>
            <small class="text-muted">${m.category}</small>
          </div>
          <span class="badge bg-dark text-warning">${formatMXN(m.price)}</span>
        </button>
      `).join('') || '<div class="text-muted small text-center py-2">Sin resultados</div>';
    });

    renderProducts();
    updateCartUI();
    updateAuthUI();
  </script>
@endpush