<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Navbar Desa</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    .custom-navbar {
        background: #28a745; /* hijau segar */
    }

    /* Brand */
    .navbar-brand {
        color: #fff !important;
        font-weight: 600;
        transition: transform 0.3s ease;
    }
    .navbar-brand:hover {
        transform: scale(1.05);
    }

    /* Link */
    .nav-link {
        color: #fff !important;
        font-weight: 500;
        padding: 8px 15px;
        position: relative;
    }
    .nav-link:hover {
        color: rgba(255, 255, 255, 0.85) !important;
    }
    .nav-link::after {
        content: "";
        position: absolute;
        left: 50%;
        bottom: 0;
        width: 0;
        height: 2px;
        background: #ffffff; /* garis bawah putih */
        transition: all 0.3s ease;
        transform: translateX(-50%);
    }
    .nav-link:hover::after,
    .nav-link.active::after {
        width: 70%;
    }
    .nav-link.active {
        font-weight: bold;
        color: #f9f9f9 !important;
    }

    /* Dropdown */
    .dropdown-menu {
        border: none;
        border-radius: 8px;
        background-color: #f8f9fa;
        margin-top: 0;
        display: block;
        opacity: 0;
        transform: translateY(10px);
        visibility: hidden;
        transition: all 0.3s ease;
    }
    .dropdown-menu.show {
        opacity: 1;
        transform: translateY(0);
        visibility: visible;
    }

    .dropdown-item i {
        color: #28a745; /* ikon hijau segar */
    }
    .dropdown-item:hover {
        background: #28a745; /* hover hijau */
        color: #fff;
    }

    /* Submenu */
    .dropdown-submenu {
        position: relative;
    }
    .dropdown-submenu > .dropdown-menu {
        top: 0;
        left: 100%;
        margin-top: -6px;
    }

    /* Hover untuk desktop */
    @media (min-width: 992px) {
      .dropdown-submenu:hover > .dropdown-menu {
          display: block;
          opacity: 1;
          transform: translateY(0);
          visibility: visible;
      }
    }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg custom-navbar shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">
      <img src="asset/images/logo.png" alt="Logo Desa" height="40" class="me-2">
      Desa Situihang
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="#">Beranda</a></li>
        
        <!-- Mengenal Desa -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="profilDropdown" data-bs-toggle="dropdown">
            Mengenal Desa
          </a>
          <ul class="dropdown-menu shadow" aria-labelledby="profilDropdown">
            <li><a class="dropdown-item" href="profil.php#profil-desa"><i class="bi bi-house-door"></i> Profil Desa</a></li>
            <li><a class="dropdown-item" href="profil.php#visi-misi"><i class="bi bi-lightbulb"></i> Visi & Misi</a></li>
            <li><a class="dropdown-item" href="profil.php#letak-geografis"><i class="bi bi-geo-alt"></i> Letak Geografis</a></li>
            <li><a class="dropdown-item" href="profil.php#peta-administratif"><i class="bi bi-map"></i> Peta Administratif</a></li>
            <li><a class="dropdown-item" href="profil.php#struktur-organisasi"><i class="bi bi-diagram-3"></i> Struktur Organisasi</a></li>
            <li><hr class="dropdown-divider"></li>
            <li class="dropdown-submenu">
              <a class="dropdown-item dropdown-toggle" href="#"><i class="bi bi-people"></i> Pemerintahan</a>
              <ul class="dropdown-menu shadow">
                <li><a class="dropdown-item" href="profil.php#kepala-desa"><i class="bi bi-person-badge"></i> Kepala Desa</a></li>
                <li><a class="dropdown-item" href="perangkat.php#perangkat-desa"><i class="bi bi-person-lines-fill"></i> Perangkat Desa</a></li>
              </ul>
            </li>
          </ul>
        </li>

        <li class="nav-item"><a class="nav-link" href="berita.php">Berita</a></li>
        <li class="nav-item"><a class="nav-link" href="potensi.php">Potensi</a></li>
        <li class="nav-item"><a class="nav-link" href="apbd.php">APBDes</a></li>
        <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
  // Animasi dropdown utama
  const dropdowns = document.querySelectorAll('.dropdown-toggle');
  dropdowns.forEach(drop => {
    drop.addEventListener('show.bs.dropdown', (e) => {
      const menu = e.target.nextElementSibling;
      menu.classList.add('show');
    });
    drop.addEventListener('hide.bs.dropdown', (e) => {
      const menu = e.target.nextElementSibling;
      menu.classList.remove('show');
    });
  });

  // Submenu klik untuk HP
  const submenus = document.querySelectorAll('.dropdown-submenu > .dropdown-toggle');
  submenus.forEach(submenuToggle => {
    submenuToggle.addEventListener('click', function (e) {
      if (window.innerWidth < 992) { // hanya di HP/Tablet
        e.preventDefault();
        e.stopPropagation();
        let submenu = this.nextElementSibling;

        if (submenu.classList.contains('show')) {
          submenu.classList.remove('show');
        } else {
          this.closest('.dropdown-menu').querySelectorAll('.dropdown-menu.show').forEach(openSub => {
            openSub.classList.remove('show');
          });
          submenu.classList.add('show');
        }
      }
    });
  });
});
</script>

</body>
</html>
