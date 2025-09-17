<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/fontawesome/css/all.min.css')}}">
    <link rel="stylesheet" href="{{ asset('assets/bootsrap/css/bootstrap.min.css') }}">
        <style>
        i{
            font-size: 30px;
            margin-right: 10px;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-sm navbar-dark" style="background-color: rgb(255, 255, 255)">
        <div class="container">
          <img src="{{ asset('images/hegarlogo.png') }}" alt="Logo" style="height: 90px; width: auto;">
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="mynavbar">
            <form class="d-flex" action="{{ route('product.search') }}" method="GET">
              <input class="form-control me-2" name="search" placeholder="Search at HEGAR MOTOR" style="border: 2px solid #010069; width: 600px; height:4s0px">
              <button class="btn text-white" type="submit" style="background-color: #010069">Search</button>
            </form>
          </div>
          <a href="/cart" class="me-3" type="button" style="color: #010069;">
                <i class="fa-solid fa-bag-shopping fs-2"></i>
          </a>
          <div class="dropdown ms-3">
                  <a class="nav-link" type="button" data-bs-toggle="dropdown" style="color: #010069;">
                      <i class="fa-solid fa-bars fs-2"></i>
                  </a>
                  <ul class="dropdown-menu">
                    <li><a class="dropdown-item fs-4" href="/profil"><i class="fa-solid fa-user fs-4 me-3"></i>Profil</a></li>
                    <li><a class="dropdown-item fs-4" href="/invoice">Invoice</a></li>
                    <li><a class="dropdown-item fs-4" href="/member/logout"><i class="fa-solid fs-4 fa-xmark me-3"></i>Logout</a></li>
                  </ul>
              </div>
        </div>
      </nav>

      <nav class="navbar navbar-expand-sm navbar-dark" style="background-color: #010069">
        <div class="container" style="background-color:#010069">
            <ul class="navbar-nav gap-5">
              <li class="nav-item">
                <a class="nav-link text-white" href="/">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link text-white" href="/product">Product</a>
              </li>
            </ul>
            <ul class="navbar-nav gap-5">
              <li class="nav-item">
                {{-- <a class="nav-link text-white">Selamat Datang,{{Auth::user()->name}}</a> --}}
              </li>
            </ul>
        </div>
      </nav>
      <main class="flex-grow-1 mb-5">
          @yield('navbar')
      </main>
      <footer class="mt-auto text-white py-4" style="background-color: #010069; color: #ffffff; padding: 40px 0; margin-top: 50px;">
        <div style="max-width: 1200px; margin: auto; display: flex; flex-wrap: wrap; justify-content: space-between; gap: 40px; padding: 0 20px;">

          <div style="flex: 1 1 250px;">
            <img src="{{ asset('images/logo2.png') }}" alt="Hegar Motor" style="width: 180px; margin-bottom: 15px;">
            <p style="color: #d0d0f5;">Hegar Motor adalah solusi terpercaya untuk semua kebutuhan sparepart dan aksesoris motor Anda. Menyediakan produk berkualitas dan pelayanan terbaik sejak 2020.</p>
          </div>
          <div style="flex: 1 1 150px;">
            <h4 style="color: #ffffff; margin-bottom: 15px;">Navigasi</h4>
            <ul style="list-style: none; padding: 0; color: #d0d0f5;">
              <li><a href="/" style="color: inherit; text-decoration: none;">Home</a></li>
              <li><a href="/product" style="color: inherit; text-decoration: none;">Produk</a></li>
            </ul>
          </div>
          <div style="flex: 1 200px;">
            <h4 style="color: #ffffff; margin-bottom: 15px;">Kontak Kami</h4>
           <a style="color: white" href="https://www.google.com/maps/place/Hegar+Motor/@-7.3523823,108.1037948,20z/data=!4m6!3m5!1s0x2e6f55b783f7d381:0x6cc6a7fdbb9c3daf!8m2!3d-7.3528699!4d108.1035669!16s%2Fg%2F11nsg31x_7?entry=ttu&g_ep=EgoyMDI1MDYwNC4wIKXMDSoASAFQAw%3D%3D"><i style="size: 35px;" class="fa-solid fa-map-location"></i></a>
            <a style="color: white" href="https://www.instagram.com/hegarmotorsingaparna?utm_source=ig_web_button_share_sheet&igsh=MWs2MnVjaWFvZmFucQ=="><i style="size: 35px;" class="fa-brands fa-instagram"></i></a>
            <a style="color: white" href="https://www.tiktok.com/@hegar.motor.varia4?is_from_webapp=1&sender_device=pc"><i style="size: 35px;" class="fa-brands fa-tiktok"></i></a>
            <a style="color: white" href="https://www.facebook.com/hegar.motor.singaparna/"><i style="size: 35px;" class="fa-brands fa-facebook"></i></a>
            <a style="color: white" href="tel:085323723375"><i style=" font-sizesize: 35px;" class="fa-solid fa-phone"></i></a>
          </div>
        </div>
        <div style="text-align: center; margin-top: 40px; border-top: 1px solid #444; padding-top: 20px; color: #b0b0e0;">
          <p>© 2025 HegarMotor. All rights reserved.</p>
        </div>
      </footer>
    </body>
</html>
<script src="{{ asset('assets/bootsrap/css/bootstrap.min.css') }}"></script>

