<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Resmi Desa Situhiang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        /* ================== HERO ================== */
        .hero-static {
            position: relative;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            overflow: hidden;
        }

        .hero-static::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('asset/images/header2.jpg'); 
            background-size: cover;
            background-position: center center;
            z-index: 1; 
            transition: transform 20s ease-in-out;
            animation: zoomHero 30s ease-in-out infinite alternate;
        }

        .hero-static::after {
            content: '';
            position: absolute;
            top:0; left:0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.35);
            z-index: 2;
        }

        .hero-content {
            position: relative;
            z-index: 3;
            max-width: 900px;
            padding: 20px;
        }

        .hero-title {
            font-size: clamp(1.8rem, 4vw, 2.5rem);
            font-weight: 600;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.8);
            margin-bottom: 0.5rem;
            transition: transform 0.5s ease;
        }

        .hero-subtitle {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 700;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.8);
            margin-bottom: 1rem;
            transition: transform 0.5s ease;
        }

        .hero-desc {
            font-size: clamp(1rem, 2.5vw, 1.5rem);
            text-shadow: 1px 1px 5px rgba(0,0,0,0.8);
            transition: opacity 1s ease;
        }

        /* Tombol Hero hijau */
        .btn-hero {
            padding: 0.8rem 2rem;
            font-size: clamp(1rem, 2vw, 1.25rem);
            font-weight: 600;
            border: none;
            border-radius: 50px;
            background: linear-gradient(45deg, #28a745, #81c784); /* hijau segar */
            color: #fff;
            box-shadow: 0 5px 15px rgba(40,167,69,0.4);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .btn-hero:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(40,167,69,0.5);
        }

        @keyframes zoomHero {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        /* Section Jelajahi Desa hijau segar */
        #jelajahi {
            background: linear-gradient(45deg, #28a745, #81c784);
            color: #fff;
        }

        /* Responsif */
        @media (max-width: 768px) {
            .hero-static {
                height: 60vh; /* lebih aman di HP */
            }
            /* Geser background sedikit lebih atas */
            .hero-static::before {
                background-position: center top;
            }
            .hero-content {
                padding: 15px;
            }
            .btn-hero {
                padding: 0.6rem 1.5rem;
            }
        }
    </style>
</head>
<body>

    <section class="hero-static">
        <div class="hero-content" data-aos="fade-up" data-aos-duration="1500">
            <h1 class="text-white hero-title">Selamat Datang</h1>
            <h1 class="text-white hero-subtitle">Website Resmi Desa Situhiang</h1>
            <p class="text-white hero-desc mt-3">Sumber informasi terbaru tentang pemerintahan di Desa Situhiang</p>
            <a href="#jelajahi" class="btn btn-hero mt-4">
                Jelajahi Desa
            </a>
        </div>
    </section>

    <!-- Section Jelajahi Desa -->
    <section id="jelajahi" class="py-5">
        <div class="container text-center">
            <h2 class="mb-4">Jelajahi Desa Situhiang</h2>
            <p>Temukan informasi seputar desa, produk UMKM, berita, dan kegiatan masyarakat.</p>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            AOS.init({ once: true });
        });
    </script>
</body>
</html>
