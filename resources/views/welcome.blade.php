<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TJAP EBES - Pangsit Chili Oil Legendaris</title>

  
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
   
    
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap"
      rel="stylesheet"
    />

<link rel="stylesheet" href="{{ asset('css/filament/filament/app.css') }}">

  </head>
  <body>
   
   
    <nav class="navbar navbar-expand-lg my-3">
      <div class="container">
        <a class="navbar-brand fs-3" href="#">TJAP EBES</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNav"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div
          class="collapse navbar-collapse justify-content-end"
          id="navbarNav"
        >
          <ul class="navbar-nav gap-3 font-semibold">
            <li class="nav-item">
              <a class="nav-link text-dark fw-bold" href="#">Home</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

 
    <section class="container my-5 py-4">
    <div class="row align-items-center">

        
        <div class="col-lg-6">
            <h1 class="display-4 hero-title mb-3">
                Selamat Datang di TJAP EBES
            </h1>

            <h3 class="fw-bold text-dark mb-3">
                Pangsit Chili Oil 100% Resep Legendaris Tjap Ebes
            </h3>

            <p class="lead text-secondary mb-4">
                Nikmati perpaduan sempurna lembutnya kulit pangsit premium
                dengan isian daging melimpah, disiram <i>chili oil</i> rahasia
                yang pedas, gurih, dan aromatik.
            </p>

            <a href="https://wa.me/6289697728993?text=Halo%20Tjap%20Ebes,%20saya%20mau%20pesan"
               class="btn btn-tjap-ebes">
                Pesan via WhatsApp
            </a>
        </div>


        <div class="col-lg-6 d-flex justify-content-end ">
            <img src="{{ asset('image/ebes.png') }}"
                 class="img-fluid img-thumbnail w-100"
                 style="max-width:450px;"
                 alt="TJAP EBES">
        </div>

    </div>
</section>

  
    <section id="keunggulan" class="bg-white py-5 my-5">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="fw-bold text-dark">Mengapa Pilih Tjap Ebes?</h2>
          <p class="text-muted">
            Alasan kenapa pangsit kami selalu disukai pelanggan
          </p>
        </div>
        <div class="row g-4">
          <div class="col-md-4">
            <div class="card feature-card p-4 text-center h-100 bg-light">
              <div class="fs-1 mb-2">🥟</div>
              <h4 class="fw-bold">Daging Melimpah</h4>
              <p class="text-muted small">
                Olahan daging ayam segar pilihan tanpa campuran bahan pengawet
                berlebih.
              </p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card feature-card p-4 text-center h-100 bg-light">
              <div class="fs-1 mb-2">🌶️</div>
              <h4 class="fw-bold">Chili Oil Khas</h4>
              <p class="text-muted small">
                Racikan minyak cabai rempah rahasia dengan rasa pedas gurih yang
                pas di lidah.
              </p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card feature-card p-4 text-center h-100 bg-light">
              <div class="fs-1 mb-2">💯</div>
              <h4 class="fw-bold">100% Halal</h4>
              <p class="text-muted small">
                Diproses secara higienis, bersih, dan dijamin halal untuk
                dinikmati siapa saja.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

   
    <section id="menu" class="container my-5 py-4">
      <div class="text-center mb-5">
        <h2 class="fw-bold hero-title">Menu Favorit Tjap Ebes</h2>
        <p class="text-secondary">Pilih varian nikmat kesukaanmu hari ini!</p>
      </div>
      <div class="row g-4 justify-content-center">
        <div class="col-md-5 col-lg-4">
          <div class="card menu-card h-100 bg-white">
            <div
              class="card-body p-4 d-flex flex-column justify-content-between"
            >
              <div>
                <div
                  class="d-flex justify-content-between align-items-center mb-3"
                >
                  <h5 class="fw-bold m-0">Pangsit Rebus Chili Oil</h5>
                  <span class="badge bg-danger fs-6">Rp 15.000</span>
                </div>
                <p class="text-muted small mb-4">
                  Pangsit rebus lembut disiram minyak cabai khas Ebes lengkap
                  dengan taburan bawang goreng renyah.
                </p>
              </div>
              <a
                href="https://wa.me/6289697728993?text=Mau%20pesan%20Pangsit%20Rebus"
                class="btn btn-tjap-ebes w-100 text-center"
              >
                Pesan Varian Ini
              </a>
            </div>
          </div>
        </div>
       
        <div class="col-md-5 col-lg-4">
          <div class="card menu-card h-100 bg-white">
            <div
              class="card-body p-4 d-flex flex-column justify-content-between"
            >
              <div>
                <div
                  class="d-flex justify-content-between align-items-center mb-3"
                >
                  <h5 class="fw-bold m-0">Pangsit Goreng Crispy</h5>
                  <span class="badge bg-danger fs-6">Rp 16.000</span>
                </div>
                <p class="text-muted small mb-4">
                  Pangsit goreng super kriuk dipadukan dengan bumbu racikan
                  gurih manis dan cocolan chili oil.
                </p>
              </div>
              <a
                href="https://wa.me/6289697728993?text=Mau%20pesan%20Pangsit%20Goreng"
                class="btn btn-tjap-ebes w-100 text-center"
              >
                Pesan Varian Ini
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

   
    <footer class="bg-dark text-light py-4 mt-5">
      <div
        class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3"
      >
        <div>
          <h5 class="fw-bold text-danger m-0">TJAP EBES</h5>
          <small class="text-muted"
            >Sajian Kuliner Pangsit Resep Legendaris.</small
          >
        </div>
        <div class="text-center text-md-end">
          <small class="d-block text-muted"
            >📍 Buka Setiap Hari: 10.00 - 21.00 WIB</small
          >
          <small class="text-secondary"
            >&copy; 2026 Tjap Ebes. All Rights Reserved.</small
          >
        </div>
      </div>
    </footer>

   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/bootstrap.bundle.min.js"></script>
  </body>
</html>