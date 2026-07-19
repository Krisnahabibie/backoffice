<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>TJAP EBES</title>

        <!-- Fonts Bawaan (Bisa dipertahankan atau dihapus) -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
         <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />

    <link href="../css/app.css" rel="stylesheet"/>

        <!-- Hubungkan ke Tailwind CSS Proyekmu -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100 text-gray-900">

        <!-- KETIK DESAIN FRONTEND KAMU DI SINI -->
       <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand">TJAP EBES </a>
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="">Home</a>
                </li>
            </ul>
        </div>
       </nav>

       <section class="hero py-5">
        <div class="container">
            <div class="row align-items-center">
            <div class="col-md-7">

                <h1>Selamat Datang di TJAP EBES </br>
            <h2>Pangsit Chili Oil 100% Resep Legendaris Tjap Ebes</h2>
            </h1>
            <p>Nikmati perpaduan sempurna lembutnya kulit
                 pangsit premium dengan isian daging melimpah, 
                 disiram *chili oil* rahasia yang pedas, gurih, dan aromatik.
                 Sensasi kuliner legendaris yang bikin nagih di setiap gigitan!</p>
            </div>

           <div
            class="col-md-5 d-flex justify-content-center justify-content-md-end">
        <img src="https://tokogramedia.com/assets/image/foto-produk/MiSut-00007_1730643274_1.png" class="img-fluid img-thumbnail w-70">
           </div>
        </div>
        </div>
       </section>

    </body>
</html>