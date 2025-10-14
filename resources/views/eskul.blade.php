<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <title>Website Resmi SMKN 4 Tasikmalaya</title>
  <style>
  .card-header img {
    height: 180px;
    object-fit: cover;
  }

  .card-header h3 {
    margin-top: 10px;
    font-size: 1.1rem;
    font-family: 'Poppins', sans-serif;
  }
</style>
</head>
<body>
  <!--NAVBAR-->
<div class="container">
  <div class="row">
    <div class="col-md-12">
      <nav class="navbar navbar-expand-lg bg-body-tertiary border border-black my-4 shadow-lg rounded-3">
  <div class="container-fluid">
     <img src="Logo_SMK_Negeri_4_Tasikmalaya.png" alt="Bootstrap" width="30" height="30">
    </a>
    <a class="navbar-brand" href="#">SMKN 4 Tasikmalaya</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="/">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/profil">Profil Sekolah</a>
        <li class="nav-item">
          <a class="nav-link" href="/eskul">Ekstrakulikuler</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/galeri">Galeri</a>
        </li>
        </li>
      </ul>
    </div>
  </div>
</nav>
    </div>
  </div>
<!--tutup-->

  <!-- SECTION EKSTRAKURIKULER -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold">Ekstrakurikuler</h2>
    <div class="row g-4 justify-content-center">

      @foreach ($data as $item)
        <div class="col-md-4 col-sm-6">
          <div class="card h-100 shadow-sm">
            <img 
              src="{{ $item->foto }}" 
              class="card-img-top img-fluid" 
              alt="{{ $item->nama }}" 
              style="height: 250px; object-fit: cover;"
            />
            <div class="card-body">
              <h5 class="card-title text-center">{{ $item->nama }}</h5>
            </div>
          </div>
        </div>
      @endforeach

    </div>
  </div>
</section>
<!-- TUTUP SECTION EKSTRAKURIKULER -->



  <!--maps sekolah-->
<!--Footer-->
    <footer class="bg-dark text-light pt-5 pb-3 my-5">
    <div class="container">
      <div class="row">
  
     <!-- Alamat Sekolah -->
        <div class="col-md-3 mb-4">
          <h5 class="fw-bold">Alamat Sekolah</h5>
          <address class="mb-2">
            SMK Negeri 4 Tasikmalaya<br>
            Jl. Depok, Sukamenak,<br>
            Purbaratu, Kota Tasikmalaya,<br>
            Jawa Barat 46196<br>
            <abbr title="Telepon">Tel:</abbr> (0265) 123456
          </address>
          <a href="https://www.google.com/maps/search/?api=1&query=SMKN+4+Tasikmalaya"
             target="_blank" rel="noopener"
             class="btn btn-sm btn-outline-light">
            Lihat di Google Maps
          </a>
        </div>
  
        <!-- Peta Google Maps -->
        <div class="col-md-3 mb-4">
          <h5 class="fw-bold">Lokasi Kami</h5>
          <div class="ratio ratio-4x3">
            <iframe
              src="https://www.google.com/maps?q=SMKN%204%20Tasikmalaya&output=embed"
              style="border:0;" allowfullscreen="" loading="lazy"
              referrerpolicy="no-referrer-when-downgrade">
            </iframe>
          </div>
        </div>
  
        <!-- SNS (Social Media) -->
        <div class="col-md-3 mb-4">
          <h5 class="fw-bold">Ikuti Kami</h5>
          <ul class="list-unstyled d-flex gap-3">
            <li><a href="https://facebook.com/" target="_blank" rel="noopener" class="text-light">
              <i class="bi bi-facebook fs-4"></i>
            </a></li>
            <li><a href="https://instagram.com/" target="_blank" rel="noopener" class="text-light">
              <i class="bi bi-instagram fs-4"></i>
            </a></li>
            <li><a href="https://twitter.com/" target="_blank" rel="noopener" class="text-light">
              <i class="bi bi-twitter fs-4"></i>
            </a></li>
            <li><a href="https://youtube.com/" target="_blank" rel="noopener" class="text-light">
              <i class="bi bi-youtube fs-4"></i>
            </a></li>
          </ul>
        </div>
  
        <!-- Link Eksternal -->
        <div class="col-md-3 mb-4">
          <h5 class="fw-bold">Tautan Eksternal</h5>
          <ul class="list-unstyled">
            <li><a href="https://smkn4-tsm.sch.id" target="_blank" rel="noopener" class="text-light text-decoration-none">Website Resmi</a></li>
            <li><a href="https://www.kemdikbud.go.id" target="_blank" rel="noopener" class="text-light text-decoration-none">Kemdikbud</a></li>
            <li><a href="https://disdik.jabarprov.go.id" target="_blank" rel="noopener" class="text-light text-decoration-none">Disdik Jawa Barat</a></li>
          </ul>
        </div>
      </div>
      <hr class="border-light">
  
      <!-- Copyright -->
      <div class="text-center">
        <small>&copy; 2025 All rights reserved. Rahmi Anazmi</small>
      </div>
    </div>
  </footer>
  
  <!--ikon SNS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  
  <!--TUTUP-->
  <!--tutup-->
</div>
  
</body>
</html>