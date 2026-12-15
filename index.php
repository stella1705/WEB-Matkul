<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Daily Journal</title>

    <link rel="icon" href="img/Logo.jpg" />
    <link 
    rel="stylesheet" 
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    />

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
  </head>
  <body>
<!-- nav begin -->
<nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top ">
 <div class="container">
    <a class="navbar-brand" href="#">My Daily Journal</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
           <li class="nav-item">
                <a class="nav-link" href="#hero">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#article">Article</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#gallery">Gallery</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#schedule">Schedule</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#profile">Profile</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php" target="_blank">Login</a>
           </li>
            <li class="nav-item d-flex align-items-center ms-lg-3 mt-2 mt-lg-0">
                <button id="darkBtn" class="btn btn-dark me-1" title="Dark Mode">
                    <i class="bi bi-moon-stars-fill"></i>
                </button>
                <button id="lightBtn" class="btn btn-danger" title="Light Mode">
                    <i class="bi bi-brightness-high-fill"></i>
                </button>
            </li>
        </ul>
    </div>
 </div>
</nav>
<!-- nav end -->

<!-- hero begin -->
<section id="hero"class="text-center p-5 bg-danger-subtle text-sm-start">
    <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center">
            <img src="img/benner.jpg" class="img-fluid" width="300" />
            <div>
                <h1 class="fw-bold display-4">Create Memories, Save Memories, Everyday</h1>
                <h4 class="lead display-6">Mencatat semua kegiatan sehari-hari yang ada tanpa terkecuali</h4>
                <span id="tanggal"></span>
                <span id="jam"></span>
            </div>
        </div>
    </div>
</section>
<!-- hero end -->


<!-- article begin -->
<section id="article"class="text-center p-5">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">article</h1>
            <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
              <?php
              $sql = "SELECT * FROM article ORDER BY tanggal DESC";
              $hasil = $conn->query($sql); 
               
               while($row = $hasil->fetch_assoc()){ 
              ?>

<!-- Col Begin-->  
<div class="col">
  <div class="card h-100">
    <img src="img/<?= $row['gambar']?>" class="card-img-top" style="height: 200px; object-fit: cover;" />
    <div class="card-body">
      <h5 class="card-title"><?= $row['judul']?></h5>
      <p class="card-text">
        <?= $row['isi']?>
      </p>
    </div>
    <div class="card-footer">
      <small class="text-body-secondary"
        ><?= $row['tanggal']?></small
      >
    </div>
  </div>
</div> 
<!-- Col End-->
        <?php
        }
        ?>
</div>
</div>
</section>
<!-- article end -->


<!-- gallery begin -->
<section id="gallery" class="text-center p-5 bg-danger-subtle">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">gallery</h1>
            <div id="carouselExample" class="carousel slide">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="img/Hi.jpg" class="d-block w-100" style="height: 450px; object-fit: cover;" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/Text1.jpg" class="d-block w-100" style="height: 450px; object-fit: cover;" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/Blessed.jpg" class="d-block w-100" style="height: 450px; object-fit: cover;" alt="...">
    </div>
     <div class="carousel-item">
      <img src="img/Teks2.jpg" class="d-block w-100" style="height: 450px; object-fit: cover;" alt="...">
    </div>
     <div class="carousel-item">
      <img src="img/can.jpg" class="d-block w-100" style="height: 450px; object-fit: cover;" alt="...">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
        </div>
</section>
<!-- gallery end -->

<!-- schedule begin -->
<section id="schedule" class="text-center p-5">
    <div class="container">
        <h1 class="fw-bold display-4 pb-3">Jadwal Kuliah & Kegiatan Mahasiswa</h1>
        <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">
            <div class="col">
                <div class="card h-100 mb-3" style="border-color: #f8d7da;">
                    <div class="card-header fw-bold" style="background-color: #f8d7da; color: #721c24;">Senin</div>
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 text-body-secondary fw-bold">09:30 - 12:00</h6>
                        <p class="card-text mb-1">Logika Informatika</p>
                        <p class="card-text text-muted small">Ruang H.3.1</p>
                        <hr />
                        <h6 class="card-subtitle mb-2 text-body-secondary fw-bold">14:20 - 15:50</h6>
                        <p class="card-text mb-1">Basis Data</p>
                        <p class="card-text text-muted small">Ruang D.2.M</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 mb-3" style="border-color: #fce8e6;">
                    <div class="card-header fw-bold" style="background-color: #fce8e6; color: #8a3b32;">Selasa</div>
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 text-body-secondary fw-bold">07:00 - 09:30</h6>
                        <p class="card-text mb-1">Sistem Operasi</p>
                        <p class="card-text text-muted small">Ruang H.3.1</p>
                        <hr />
                        <h6 class="card-subtitle mb-2 text-body-secondary fw-bold">14:10 - 15:50</h6>
                        <p class="card-text mb-1">RPL</p>
                        <p class="card-text text-muted small">Ruang H.3.8</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 mb-3" style="border-color: #f7d6e0;">
                    <div class="card-header fw-bold" style="background-color: #f7d6e0; color: #78284f;">Rabu</div>
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 text-body-secondary fw-bold">09:30 - 12:00</h6>
                        <p class="card-text mb-1">Kriptografi</p>
                        <p class="card-text text-muted small">Ruang H.7.1</p>
                        <hr />
                        <h6 class="card-subtitle mb-2 text-body-secondary fw-bold">13:30 - 14:10</h6>
                        <p class="card-text mb-1">Pemrograman Berbasis Web</p>
                        <p class="card-text text-muted small">Ruang H.7.1</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 mb-3" style="border-color: #fad2e1;">
                    <div class="card-header fw-bold" style="background-color: #fad2e1; color: #5c3a42;">Kamis</div>
                    <div class="card-body">
                        <p class="card-text my-4 mb-1">Tidak Ada Jadwal</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 mb-3" style="border-color: #fbc3bc;">
                    <div class="card-header fw-bold" style="background-color: #fbc3bc; color: #6e2c23;">Jumat</div>
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 text-body-secondary fw-bold">09:30 - 12:00</h6>
                        <p class="card-text mb-1">Probabilitas dan Statistik</p>
                        <p class="card-text text-muted small">Ruang H.3.2</p>
                        <hr />
                        <h6 class="card-subtitle mb-2 text-body-secondary fw-bold">13:30 - 15:00</h6>
                        <p class="card-text mb-1">Data Mining</p>
                        <p class="card-text text-muted small">Ruang H.5.8</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 mb-3" style="border-color: #f9e2ec;">
                    <div class="card-header fw-bold" style="background-color: #f9e2ec; color: #664154;">Sabtu</div>
                    <div class="card-body">
                        <p class="card-text my-4 mb-1">Tidak Ada Jadwal</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 mb-3" style="border-color: #edd1d8;">
                    <div class="card-header fw-bold" style="background-color: #edd1d8; color: #523038;">Minggu</div>
                    <div class="card-body">
                        <p class="card-text my-4 mb-1">Tidak Ada Jadwal</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- schedule end -->

<!-- profile begin -->
<section id="profile" class="p-5 bg-danger-subtle">
    <div class="container">
        <h1 class="fw-bold display-4 text-center pb-4">Profil Mahasiswa</h1>
        <div class="row align-items-center justify-content-center">
            <div class="col-12 col-md-4 text-center mb-4 mb-md-0">
                <img src="img/Profile.jpg" class="rounded-circle img-fluid shadow" style="width: 250px; height: 250px; object-fit: cover;" alt="Foto Profil" />
            </div>
            <div class="col-12 col-md-6">
                <div class="card border-0 shadow-sm p-3">
                    <div class="card-body">
                        <h3 class="fw-bold text-center text-md-start mb-3">Stella Nadifa Claranisa Hartono</h3>
                        <p class="text-muted text-center text-md-start mb-4">Mahasiswa Teknik Informatika</p>
                        <div class="table-responsive">
                            <table class="table table-borderless mb-0">
                                <tbody>
                                    <tr>
                                        <th scope="row" style="width: 35%;">NIM</th>
                                        <td>: A11.2025.16201</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Program Studi</th>
                                        <td>: Teknik Informatika</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Email</th>
                                        <td>: stellanadifa79@gmail.com</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Telepon</th>
                                        <td>: +62 821 3644 5167</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Alamat</th>
                                        <td>: Jl. Bukit Beringin Asri, Semarang</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- profile end -->

<!-- footer begin -->
<footer class="text-center p-5">
        <div>
           <a href="https://www.instagram.com/beonnnie?exln=NGc4bHU2NXhtN2Fw"><i class="bi bi-instagram h2 p-2 text-dark"></i></a>
           <a href="https://share.google/yX93WAQfeGmz6mcGc"><i class="bi bi-twitter h2 p-2 text-dark"></i></a>
           <a href="https://wa.me/6281234567890" target="_blank"><i class="bi bi-whatsapp h2 p-2 text-dark"></i></a>
        </div>
        <div>
            Stella Nadifa &copy; 2023
        </div>
</footer>
<!-- footer end -->

<!-- Tombol Back to Top -->
    <button
      id="backToTop"
      class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3 d-none"
    >
      <i class="bi bi-arrow-up" title="Back to Top"></i>
    </button>
<!-- Tombol Back to Top End -->

 <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
<script type="text/javascript">
 function tampilkanwaktu() {
  const waktu = new Date();

  const tanggal = waktu.getDate();
  const bulan = waktu.getMonth();
  const tahun = waktu.getFullYear();
  const jam = waktu.getHours();
  const menit = waktu.getMinutes();
  const detik = waktu.getSeconds();
  const arrBulan = ["1", "2", "3", "4","5","6","7","8","9","10","11","12"];

const tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
const jam_full = jam + ":" + menit + ":" + detik;
 
  document.getElementById("tanggal").innerHTML = tanggal_full;
  document.getElementById("jam").innerHTML = jam_full;
 }
 setInterval(tampilkanwaktu, 1000); 
</script>
<script type="text/javascript"> 
  const backToTop = document.getElementById("backToTop");

  			window.addEventListener("scroll", function () {
                if (window.scrollY > 300) {
                    backToTop.classList.remove("d-none");
             } else {
          backToTop.classList.add("d-none");
        }
      });

    backToTop.addEventListener("click", function () {
    window.scrollTo({ top: 0, behavior: "smooth" });
  });
</script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    let darkBtn = document.getElementById("darkBtn");
    let lightBtn = document.getElementById("lightBtn");
    const navUl = document.querySelector("#navbarSupportedContent ul");

    if ((!darkBtn || !lightBtn) && navUl) {
      const li = document.createElement("li");
      li.className = "nav-item d-flex align-items-center ms-lg-3 mt-2 mt-lg-0";
      li.innerHTML = `
        <button type="button" id="darkBtn" class="btn btn-dark me-1" title="Dark Mode">
          <i class="bi bi-moon-stars-fill"></i>
        </button>
        <button type="button" id="lightBtn" class="btn btn-danger" title="Light Mode">
          <i class="bi bi-brightness-high-fill"></i>
        </button>
      `;
      navUl.appendChild(li);
      darkBtn = document.getElementById("darkBtn");
      lightBtn = document.getElementById("lightBtn");
    }

    const unguGelapUtama = "#1f1135"; // ungu gelap untuk background utama, article, schedule, footer
    const unguCard = "#2d184d";       // ungu gelap untuk card & tabel
    const unguSectionPink = "#3b1d5e"; // ungu tua untuk section pink (hero, gallery, profile)
    const warnaNavbarGelap = "#150b24"; // gelap keunguan untuk navbar

    function keModeGelap() {
      document.body.classList.remove("bg-dark", "text-white");
      document.body.style.setProperty("background-color", unguGelapUtama, "important");
      document.body.style.setProperty("color", "#ffffff", "important");

      ["article", "schedule", "footer"].forEach(function (id) {
        const sec = document.getElementById(id) || document.querySelector(id);
        if (sec) {
          sec.style.setProperty("background-color", unguGelapUtama, "important");
          sec.style.setProperty("color", "#ffffff", "important");
        }
      });

      const nav = document.querySelector("nav");
      if (nav) {
        nav.classList.remove("bg-body-tertiary", "bg-light");
        nav.classList.add("navbar-dark");
        nav.style.setProperty("background-color", warnaNavbarGelap, "important");
        nav.querySelectorAll("a, .navbar-brand, .nav-link").forEach(function (a) {
          a.style.setProperty("color", "#ffffff", "important");
        });
      }

      ["hero", "gallery", "profile"].forEach(function (id) {
        const sec = document.getElementById(id);
        if (sec) {
          sec.classList.remove("bg-danger-subtle", "bg-secondary");
          sec.style.setProperty("background-color", unguSectionPink, "important");
          sec.style.setProperty("color", "#ffffff", "important");
        }
      });

      document.querySelectorAll(".card").forEach(function (card) {
        card.classList.remove("bg-dark");
        card.style.setProperty("background-color", unguCard, "important");
        card.style.setProperty("color", "#ffffff", "important");
        card.style.setProperty("border-color", "#5c348c", "important");
      });

      // Gelapin tabel & semua selnya (th, td, tr, tbody) + set warna teks jadi putih
      document.querySelectorAll(".table-responsive, .table, thead, tbody, tr, th, td").forEach(function (el) {
        el.style.setProperty("--bs-table-bg", unguCard, "important");
        el.style.setProperty("--bs-table-color", "#ffffff", "important");
        el.style.setProperty("background-color", unguCard, "important");
        el.style.setProperty("color", "#ffffff", "important");
      });

      // Samakan warna teks putih di semua elemen teks (kecuali card-header jadwal dan tombol)
      document.querySelectorAll("h1, h2, h3, h4, h5, h6, p, span, small, label, a, i, div, th, td").forEach(function (el) {
        if (!el.classList.contains("card-header") && !el.closest("button")) {
          el.classList.remove("text-dark", "text-muted", "text-body-secondary");
          el.style.setProperty("color", "#ffffff", "important");
        }
      });
    }

    function keModeTerang() {
      document.querySelectorAll("*").forEach(function (el) {
        if (!el.closest("script") && !el.closest("style")) {
          el.style.removeProperty("background-color");
          el.style.removeProperty("color");
          el.style.removeProperty("border-color");
          el.style.removeProperty("--bs-table-bg");
          el.style.removeProperty("--bs-table-color");
        }
      });

      document.body.classList.remove("bg-dark", "text-white");

      const nav = document.querySelector("nav");
      if (nav) {
        nav.classList.remove("navbar-dark");
        nav.classList.add("bg-body-tertiary");
      }

      ["hero", "gallery", "profile"].forEach(function (id) {
        const sec = document.getElementById(id);
        if (sec) {
          sec.classList.add("bg-danger-subtle");
        }
      });
    }

    if (darkBtn) {
      darkBtn.type = "button";
      darkBtn.onclick = keModeGelap;
    }
    if (lightBtn) {
      lightBtn.type = "button";
      lightBtn.onclick = keModeTerang;
    }
  });
</script>
  </body>
</html>