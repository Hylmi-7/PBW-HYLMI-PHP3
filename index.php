<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>ARCANON COLLECTION</title>
    <link rel="icon" href="unnamed.png" />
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
    <!-- nav -->
    <nav class="navbar navbar-expand-lg bg-secondary-subtle sticky-top">
      <div class="container">
        <a class="navbar-brand fw-bold">ARCANON COLLECTION</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
            <li class="nav-item mb-2 mb-lg-0">
              <a
                class="nav-link btn btn-outline-light d-inline-block text-start ms-lg-2 px-3"
                href="#Home"
                >Home</a
              >
            </li>
            <li class="nav-item mb-2 mb-lg-0">
              <a
                class="nav-link btn btn-outline-light d-inline-block text-start ms-lg-2 px-3"
                href="#Diecast"
                >Diecast</a
              >
            </li>
            <li class="nav-item mb-2 mb-lg-0">
              <a
                class="nav-link btn btn-outline-light d-inline-block text-start ms-lg-2 px-3"
                href="#gallery"
                >Gallery</a
              >
            </li>
            <li class="nav-item mb-2 mb-lg-0">
              <a
                class="nav-link btn btn-outline-light d-inline-block text-start ms-lg-2 px-3"
                href="#schedule"
                >Schedule</a
              >
            </li>
            <li class="nav-item mb-2 mb-lg-0">
              <a
                class="nav-link btn btn-outline-light d-inline-block text-start ms-lg-2 px-3"
                href="#Profile"
                >Profile</a
              >
            </li>
            <li class="nav-item mb-2 mb-lg-0">
              <a
                class="nav-link btn btn-outline-light d-inline-block text-start ms-lg-2 px-3"
                href="login.php"
                >Login</a
              >
            </li>
            <li class="nav-item mb-2 mb-lg-0 ms-lg-2">
              <button id="darkBtn" class="btn btn-dark" title="Dark Mode">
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
    <!-- nav -->

    <!-- Home -->
    <section id="Home" class="text-center p-5 text-sm-start">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center">
          <img
            src="id-11134207-7r991-loxta6t5u2dp83@resize_w900_nl.webp"
            class="img-fluid"
            width="300"
          />
          <div>
            <h1 class="fw-bold display-4">
              Diecast Collection, Dimulai dari Sini
            </h1>
            <h4 class="lead display-6">
              Koleksi diecast berkualitas tinggi untuk para penggemar dan
              kolektor. Temukan berbagai model mobil, motor, dan kendaraan
              lainnya dengan detail yang menakjubkan.
            </h4>
            <span id="tanggal"></span>
            <span id="jam"></span>
          </div>
        </div>
      </div>
    </section>
    <!-- Home -->

    <!-- article -->
    <section id="Diecast" class="text-center p-5 bg-secondary-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Diecast</h1>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
        <?php
        $sql = "SELECT * FROM article ORDER BY tanggal DESC";
        $hasil = $conn->query($sql); 

        while($row = $hasil->fetch_assoc()){ 
        ?>
          <!-- col begin -->        
          <div class="col">
            <div class="card h-100">
              <img src="<?= $row['gambar']?>" class="card-img-top" alt="..." />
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
          <!-- col end -->
          <?php
          }
          ?>
        </div>
      </div>
    </section>
    <!-- article -->

    <!-- gallery -->
    <section id="gallery" class="text-center p-5 bg-secondary-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Gallery</h1>
        <div id="carouselExample" class="carousel slide">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="w1.jpg" class="d-block w-100" alt="..." />
            </div>
            <div class="carousel-item">
              <img src="w2.jpg" class="d-block w-100" alt="..." />
            </div>
            <div class="carousel-item">
              <img src="w3.jpg" class="d-block w-100" alt="..." />
            </div>
            <div class="carousel-item">
              <img src="w4.jpg" class="d-block w-100" alt="..." />
            </div>
            <div class="carousel-item">
              <img src="w5.jpg" class="d-block w-100" alt="..." />
            </div>
          </div>
          <button
            class="carousel-control-prev"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="prev"
          >
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button
            class="carousel-control-next"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="next"
          >
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </section>
    <!-- gallery -->

    <!-- schedule -->
    <section id="schedule" class="py-5 bg-secondary-subtle">
      <div class="container">
        <h2 class="text-center fw-bold mb-5">
          Jadwal Kuliah & Kegiatan Mahasiswa
        </h2>

        <!-- tabel jadwal -->
        <div class="row g-4 justify-content-start">
          <!-- SENIN -->
          <div class="col-12 col-md-3">
            <div class="card h-100 shadow-sm border-primary">
              <div
                class="card-header bg-primary text-white text-center fw-bold"
              >
                Senin
              </div>
              <div class="card-body text-center d-flex flex-column gap-3">
                <div class="fs-6">
                  <div class="fw-bold">09:30 - 12:00</div>
                  <div>Penambangan Data</div>
                  <div>Kulino Online</div>
                </div>
                <div class="fs-6">
                  <div class="fw-bold">14:10 - 15:50</div>
                  <div>Pendidikan Kewraganegaraan</div>
                  <div>Kulino Online</div>
                </div>
              </div>
            </div>
          </div>

          <!-- SELASA -->
          <div class="col-12 col-md-3">
            <div class="card h-100 shadow-sm border-success">
              <div
                class="card-header bg-success text-white text-center fw-bold"
              >
                Selasa
              </div>
              <div class="card-body text-center d-flex flex-column gap-3">
                <div class="fs-6">
                  <div class="fw-bold">12:30 - 14:10</div>
                  <div>Basis Data</div>
                  <div>Ruang D.3.M</div>
                </div>
              </div>
            </div>
          </div>

          <!-- RABU -->
          <div class="col-12 col-md-3">
            <div class="card h-100 shadow-sm border-danger">
              <div class="card-header bg-danger text-white text-center fw-bold">
                Rabu
              </div>
              <div class="card-body text-center d-flex flex-column gap-3">
                <div class="fs-6">
                  <div class="fw-bold">09:30 - 12:00</div>
                  <div>Logika Informatika</div>
                  <div>Ruang H.3.1</div>
                </div>
                <div class="fs-6">
                  <div class="fw-bold">14:10 - 15:50</div>
                  <div>Pemrograman Berbasis Web</div>
                  <div>Ruang D.2.K</div>
                </div>
              </div>
            </div>
          </div>

          <!-- KAMIS -->
          <div class="col-12 col-md-3">
            <div class="card h-100 shadow-sm border-warning">
              <div class="card-header bg-warning text-dark text-center fw-bold">
                Kamis
              </div>
              <div class="card-body text-center d-flex flex-column gap-3">
                <div class="fs-6">
                  <div class="fw-bold">09:30 - 12:00</div>
                  <div>Sistem Operasi</div>
                  <div>Ruang H.3.2</div>
                </div>
                <div class="fs-6">
                  <div class="fw-bold">12:30 - 15:00</div>
                  <div>Probabilitas dan Statistik</div>
                  <div>Ruang H.4.2</div>
                </div>
              </div>
            </div>
          </div>

          <!-- JUMAT -->
          <div class="col-12 col-md-3">
            <div class="card h-100 shadow-sm border-info">
              <div class="card-header bg-info text-white text-center fw-bold">
                Jumat
              </div>
              <div class="card-body text-center d-flex flex-column gap-3">
                <div class="fs-6">
                  <div class="fw-bold">08:40 - 10:20</div>
                  <div>Basis Data</div>
                  <div>Ruang H.5.6</div>
                </div>
                <div class="fs-6">
                  <div class="fw-bold">12:30 - 15:00</div>
                  <div>Rekayasa Perangkat Lunak</div>
                  <div>Ruang H.4.10</div>
                </div>
              </div>
            </div>
          </div>

          <!-- SABTU -->
          <div class="col-12 col-md-3">
            <div class="card h-100 shadow-sm border-secondary">
              <div
                class="card-header bg-secondary text-white text-center fw-bold"
              >
                Sabtu
              </div>
              <div
                class="card-body text-center d-flex align-items-center justify-content-center"
              >
                <div class="fs-6">Tidak Ada Jadwal</div>
              </div>
            </div>
          </div>

          <!-- MINGGU -->
          <div class="col-12 col-md-3">
            <div class="card h-100 shadow-sm border-dark">
              <div class="card-header bg-dark text-white text-center fw-bold">
                Minggu
              </div>
              <div
                class="card-body text-center d-flex align-items-center justify-content-center"
              >
                <div class="fs-6 text-muted">Tidak Ada Jadwal</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- schedule -->

    <!-- profile -->
    <section id="Profile" class="profile-section py-5 bg-secondary-subtle">
      <div class="container">
        <h2 class="text-center fw-bold mb-5 text-dark">Profil Mahasiswa</h2>
        <div class="row align-items-center justify-content-center">
          <!-- FOTO -->
          <div class="col-12 col-md-4 text-center mb-4 mb-md-0">
            <img
              src="foto.jpeg"
              style="
                width: 200px;
                height: 200px;
                object-fit: cover;
                object-position: center 20%;
                border: 5px solid white;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
              "
              class="rounded-circle profile-img img-fluid"
            />
          </div>

          <!-- DATA DIRI -->
          <div class="col-12 col-md-6">
            <div class="bg-white p-4 rounded-4 shadow-sm">
              <div class="card-body">
                <!-- Nama dan Prodi -->
                <div class="text-center mb-4">
                  <h4 class="fw-bold mb-1">Hylmi Fawwaz R</h4>
                  <p class="text-muted mb-0 small">
                    Mahasiswa Teknik Informatika
                  </p>
                </div>

                <!-- Tabel Data Diri -->
                <div class="table-responsive">
                  <table class="table table-borderless table-profile mb-0">
                    <tbody>
                      <tr>
                        <td class="fw-bold text-end pe-3">NIM</td>
                        <td class="text-center px-2">:</td>
                        <td>A11.2025.16606</td>
                      </tr>
                      <tr>
                        <td class="fw-bold text-end pe-3">Program Studi</td>
                        <td class="text-center px-2">:</td>
                        <td>Teknik Informatika</td>
                      </tr>
                      <tr>
                        <td class="fw-bold text-end pe-3">Email</td>
                        <td class="text-center px-2">:</td>
                        <td>1112516606@mhs.dinus.ac.id</td>
                      </tr>
                      <tr>
                        <td class="fw-bold text-end pe-3">Telepon</td>
                        <td class="text-center px-2">:</td>
                        <td>+62 819 0485 0977</td>
                      </tr>
                      <tr>
                        <td class="fw-bold text-end pe-3">Alamat</td>
                        <td class="text-center px-2">:</td>
                        <td>Perum. Plamongan Indah Claster G</td>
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
    <!-- Tabel Data Diri -->
    <!-- profile -->
    <!-- Tombol Back to Top -->
    <button
      id="backToTop"
      class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3 d-none"
    >
      <i class="bi bi-arrow-up" title="Back to Top"></i>
    </button>

    <!-- footer -->
    <footer class="text-center p-5">
      <div>
        <a href="https://www.instagram.com/hylmi_l7?xtok=NnNvODhzYTBsNTFh"
          ><i class="bi bi-instagram h2 p-2 text-dark"></i
        ></a>
        <a href="#"><i class="bi bi-twitter h2 p-2 text-dark"></i></a>
        <a href="#"><i class="bi bi-whatsapp h2 p-2 text-dark"></i></a>
      </div>
      <div>Hylmi Fawwaz R <i class="bi bi-c-circle"></i> 2026</div>
    </footer>
    <!-- footer -->

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    <script type="text/javascript">
      function tampilWaktu() {
        const waktu = new Date();

        const tanggal = waktu.getDate();
        const bulan = waktu.getMonth();
        const tahun = waktu.getFullYear();
        const jam = waktu.getHours();
        const menit = waktu.getMinutes();
        const detik = waktu.getSeconds();

        const arrBulan = [
          "1",
          "2",
          "3",
          "4",
          "5",
          "6",
          "7",
          "8",
          "9",
          "10",
          "11",
          "12",
        ];

        const tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
        const jam_full = jam + ":" + menit + ":" + detik;

        document.getElementById("tanggal").innerHTML = tanggal_full;
        document.getElementById("jam").innerHTML = jam_full;
      }
      setInterval(tampilWaktu, 1000);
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
    <script type="text/javascript">
      const darkBtn = document.getElementById("darkBtn");
      const lightBtn = document.getElementById("lightBtn");

      // Tombol DARK MODE (background gelap, teks terang)
      darkBtn.addEventListener("click", function () {
        document.documentElement.setAttribute("data-bs-theme", "dark");
        document.body.classList.add("bg-dark", "text-white");

        // Ubah Navbar
        const navbar = document.querySelector("nav");
        navbar.classList.remove("bg-secondary-subtle");
        navbar.classList.add("bg-dark", "navbar-dark");

        // Ubah semua Section yang memakai bg-secondary-subtle
        document
          .querySelectorAll("section.bg-secondary-subtle")
          .forEach((sec) => {
            sec.classList.remove("bg-secondary-subtle");
            sec.classList.add("bg-black", "text-white", "dark-section");
          });

        // Ubah Card & kotak putih di Profile
        document.querySelectorAll(".card").forEach((card) => {
          card.classList.add("bg-dark", "text-white");
        });
        const profileBox = document.querySelector("#Profile .bg-white");
        if (profileBox) {
          profileBox.classList.remove("bg-white");
          profileBox.classList.add("bg-dark", "text-white");
        }

        // Ubah teks & ikon yang memakai text-dark menjadi text-white
        document.querySelectorAll(".text-dark").forEach((el) => {
          el.classList.remove("text-dark");
          el.classList.add("text-white", "dark-text-swap");
        });
      });

      // Tombol LIGHT MODE (background terang, teks gelap - default)
      lightBtn.addEventListener("click", function () {
        document.documentElement.setAttribute("data-bs-theme", "light");
        document.body.classList.remove("bg-dark", "text-white");

        // Kembalikan Navbar
        const navbar = document.querySelector("nav");
        navbar.classList.remove("bg-dark", "navbar-dark");
        navbar.classList.add("bg-secondary-subtle");

        // Kembalikan semua Section ke bg-secondary-subtle
        document.querySelectorAll(".dark-section").forEach((sec) => {
          sec.classList.remove("bg-black", "text-white", "dark-section");
          sec.classList.add("bg-secondary-subtle");
        });

        // Kembalikan Card & kotak Profile ke putih
        document.querySelectorAll(".card").forEach((card) => {
          card.classList.remove("bg-dark", "text-white");
        });
        const profileBox = document.querySelector("#Profile .bg-dark");
        if (profileBox) {
          profileBox.classList.remove("bg-dark", "text-white");
          profileBox.classList.add("bg-white");
        }

        // Kembalikan teks & ikon ke text-dark
        document.querySelectorAll(".dark-text-swap").forEach((el) => {
          el.classList.remove("text-white", "dark-text-swap");
          el.classList.add("text-dark");
        });
      });
    </script>
  </body>
</html>
