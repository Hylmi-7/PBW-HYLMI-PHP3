<?php 
//memulai session atau melanjutkan session yang sudah ada
session_start(); 

include "koneksi.php";

//check jika belum ada user yang login arahkan ke halaman login
if (!isset($_SESSION['username'])) { 
	header("location:login.php"); 
}

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Daily Journal | Admin</title>
    <link rel="icon" href="img/logo.png" />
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
  <body class="min-vh-100 d-flex flex-column" > 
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
			<li class="nav-item">
    <a class="nav-link" href="admin.php?page=dashboard">Dashboard</a>
</li>
<li class="nav-item">
    <a class="nav-link" href="admin.php?page=diecast">Diecast</a>
</li>
			 <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle text-dark fw-bold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <?= $_SESSION['username']?>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="logout.php">Logout</a></li> 
                </ul>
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
	 		<!-- content begin -->
    <section id="content" class="p-5 flex-grow-1">
        <div class="container"> 
            <?php
            if (isset($_GET['page'])) {
                $page = $_GET['page'];
            } else {
                $page = "Dashboard";
            }

            echo '<h4 class="lead display-6 pb-2 border-bottom border-secondary-subtle">' . $page . '</h4>';
			include($page . ".php");
            ?>
        </div> 
    </section>
    <!-- content end -->
	 		<!-- footer begin -->
    <footer class="text-center p-3 bg-secondary-subtle">
			<div>
				<a href=""><i class="bi bi-instagram h2 p-2 text-dark"></i></a>
				<a href=""><i class="bi bi-twitter h2 p-2 text-dark"></i></a>
				<a href=""><i class="bi bi-whatsapp h2 p-2 text-dark"></i></a>
			</div>
			<div>Hylmi Fawwaz Rizqullah &copy; 2026</div>
    </footer>
    <!-- footer end -->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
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