<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Riva Fahriandi - Portofolio</title>
    <meta name="description" content="Website portofolio Riva Fahriandi, mahasiswa Teknologi Informasi & Web Developer">
    <meta name="keywords" content="portofolio, web developer, teknologi informasi, riva fahriandi">

    <!-- Favicons -->
    <link href="assets/img/favicon.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">

    <!-- Custom Theme CSS -->
    <link href="assets/css/portfolio-theme.css" rel="stylesheet">
</head>

<body>

    <!-- Floating Glass Navigation -->
    <header class="site-header">
        <div class="container">
            <div
                class="nav-shell position-relative d-flex align-items-center justify-content-end justify-content-lg-center">
                <nav aria-label="Navigasi utama">
                    <ul class="nav-links">
                        <li><a href="#hero" class="active">Beranda</a></li>
                        <li><a href="#about">Tentang Saya</a></li>
                        <li><a href="#skills">Keahlian</a></li>
                        <li><a href="#portfolio">Portfolio</a></li>
                        <li><a href="#blog">Artikel</a></li>
                        <li><a href="#contact">Kontak</a></li>
                        <li>
                            <a href="{{ route('login') }}" class="nav-login-pill">
                                <i class="bi bi-box-arrow-in-right"></i>
                                <span>Login</span>
                            </a>
                        </li>
                    </ul>
                </nav>

                <button type="button" class="mobile-menu-btn" aria-label="Buka menu">
                    <i class="bi bi-list"></i>
                </button>
            </div>
        </div>
    </header>

    <main>

        <!-- Split Hero Section with 3-Photo Showcase Slider -->
        <section id="hero" class="hero-split">
            <div class="container">
                <div class="row align-items-center gy-5">
                    <div class="col-lg-6" data-aos="fade-up">
                        <span class="hero-eyebrow">
                            <i class="bi bi-code-slash"></i>
                            Mahasiswa Teknologi Informasi
                        </span>
                        <h1 class="hero-title">
                            Halo, Saya <span>Riva Fahriandi</span>
                        </h1>
                        <p class="hero-desc">
                            Saya memiliki minat besar di bidang pengembangan web dan berkomitmen menciptakan solusi
                            digital yang inovatif, responsif, dan bermanfaat.
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="#about" class="btn-soft-primary">
                                Kenali Saya <i class="bi bi-arrow-right"></i>
                            </a>
                            <a href="#portfolio" class="btn-soft-outline">
                                Lihat Portfolio
                            </a>
                        </div>

                        <div class="hero-metrics">
                            <div class="hero-metric-item">
                                <strong>3+</strong>
                                <span>Proyek Selesai</span>
                            </div>
                            <div class="hero-metric-item">
                                <strong>Semester 3</strong>
                                <span>Teknologi Informasi</span>
                            </div>
                            <div class="hero-metric-item">
                                <strong>3.75</strong>
                                <span>IPK Saat Ini</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="150">
                        <div class="hero-slider-card">
                            <div id="heroShowcase" class="carousel slide carousel-fade" data-bs-ride="carousel"
                                data-bs-interval="4500">
                                <div class="carousel-indicators">
                                    <button type="button" data-bs-target="#heroShowcase" data-bs-slide-to="0"
                                        class="active" aria-current="true" aria-label="Slide 1"></button>
                                    <button type="button" data-bs-target="#heroShowcase" data-bs-slide-to="1"
                                        aria-label="Slide 2"></button>
                                    <button type="button" data-bs-target="#heroShowcase" data-bs-slide-to="2"
                                        aria-label="Slide 3"></button>
                                </div>

                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img src="assets/img/hero-carousel/banner-1.jpg" alt="Riva Fahriandi"
                                            style="object-position: center 25%;">
                                        <div class="hero-slide-caption">
                                            <h5>Riva Fahriandi</h5>
                                            <p>Web Developer &amp; Mahasiswa Teknologi Informasi</p>
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <img src="assets/img/hero-carousel/banner-2.jpg"
                                            alt="Kolaborasi Pengembangan Web" style="object-position: center 25%;">
                                        <div class="hero-slide-caption">
                                            <h5>Web Developer &amp; Programmer</h5>
                                            <p>Membangun aplikasi web modern dengan Laravel &amp; Bootstrap</p>
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <img src="assets/img/hero-carousel/banner-3.jpg" alt="Kegiatan Riva Fahriandi"
                                            style="object-position: center 20%;">
                                        <div class="hero-slide-caption">
                                            <h5>Terus Belajar &amp; Berkembang</h5>
                                            <p>Aktif berkarya dan berkontribusi dalam proyek bermakna</p>
                                        </div>
                                    </div>
                                </div>

                                <button class="carousel-control-prev" type="button" data-bs-target="#heroShowcase"
                                    data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Sebelumnya</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#heroShowcase"
                                    data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Berikutnya</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Bento About & Highlights Section -->
        <section id="about" class="section-block">
            <div class="container">
                <div class="section-heading" data-aos="fade-up">
                    <span class="section-tag">Profil</span>
                    <h2>Tentang Saya</h2>
                    <p>Mengenal lebih dekat latar belakang akademik dan fokus pengembangan saya</p>
                </div>

                <div class="row gy-4 align-items-stretch">
                    <div class="col-lg-5" data-aos="fade-up" data-aos-delay="100">
                        <div class="bento-card h-100">
                            <img src="assets/img/about-riva.jpg" alt="Tentang Riva Fahriandi" class="about-photo"
                                style="object-position: center 20%;">
                            <h4 class="fw-bold mb-2">Riva Fahriandi</h4>
                            <p class="text-muted mb-3">
                                Mahasiswa semester 3 Program Studi Teknik Informatika, Fakultas Teknik. Aktif
                                mengerjakan proyek web akademik maupun mandiri.
                            </p>
                            <div class="biodata-pill-list">
                                <span class="biodata-pill"><i class="bi bi-mortarboard"></i> Teknologi Informasi</span>
                                <span class="biodata-pill"><i class="bi bi-calendar3"></i> Angkatan 2025</span>
                                <span class="biodata-pill"><i class="bi bi-award"></i> IPK 3.75</span>
                                <span class="biodata-pill"><i class="bi bi-laptop"></i> Web Development</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-7 d-flex flex-column justify-content-between gap-3" data-aos="fade-up"
                        data-aos-delay="200">
                        <div class="bento-card">
                            <h4 class="fw-bold mb-2">Dedikasi dalam Pengembangan Web</h4>
                            <p class="text-muted mb-0">
                                Saya percaya bahwa teknologi adalah alat untuk menciptakan perubahan positif. Setiap
                                baris kode harus terstruktur, mudah dirawat, dan memberikan pengalaman terbaik bagi
                                pengguna.
                            </p>
                        </div>

                        <div class="highlight-card">
                            <div class="highlight-icon"><i class="bi bi-code-square"></i></div>
                            <div>
                                <h5 class="fw-bold mb-1">Clean Code</h5>
                                <p class="text-muted mb-0 small">Menulis kode yang bersih, terstruktur, dan mengikuti
                                    standar arsitektur MVC Laravel.</p>
                            </div>
                        </div>

                        <div class="highlight-card">
                            <div class="highlight-icon"><i class="bi bi-phone"></i></div>
                            <div>
                                <h5 class="fw-bold mb-1">Responsive Design</h5>
                                <p class="text-muted mb-0 small">Membangun tampilan website yang optimal dan nyaman
                                    digunakan di desktop maupun mobile.</p>
                            </div>
                        </div>

                        <div class="highlight-card">
                            <div class="highlight-icon"><i class="bi bi-lightbulb"></i></div>
                            <div>
                                <h5 class="fw-bold mb-1">Problem Solver</h5>
                                <p class="text-muted mb-0 small">Menganalisis kebutuhan sistem secara logis untuk
                                    menghasilkan solusi digital yang efektif.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Skills / Keahlian Section (Hanya 2 Kartu Terpusat) -->
        <section id="skills" class="services section-block section-alt">
            <div class="container">
                <div class="section-heading" data-aos="fade-up">
                    <span class="section-tag">Kompetensi</span>
                    <h2>Keahlian</h2>
                    <p>Teknologi inti yang saya kuasai dalam pengembangan aplikasi web</p>
                </div>

                <div class="row gy-4 justify-content-center">
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="service-item position-relative">
                            <div class="icon">
                                <i class="bi bi-filetype-php"></i>
                            </div>
                            <a href="#portfolio" class="stretched-link">
                                <h3>PHP &amp; Laravel</h3>
                            </a>
                            <p>Menguasai bahasa pemrograman PHP dan framework Laravel untuk membangun aplikasi web yang
                                robust, aman, dan scalable.</p>
                        </div>
                    </div><!-- End Service Item -->

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="service-item position-relative">
                            <div class="icon">
                                <i class="bi bi-bootstrap"></i>
                            </div>
                            <a href="#portfolio" class="stretched-link">
                                <h3>HTML, CSS &amp; Bootstrap</h3>
                            </a>
                            <p>Mahir membuat tampilan web yang menarik dan responsif menggunakan HTML5, CSS3, dan
                                framework Bootstrap.</p>
                        </div>
                    </div><!-- End Service Item -->
                </div>
            </div>
        </section>

        <!-- Portfolio Section (9 Proyek dengan Gambar Khusus) -->
        <section id="portfolio" class="section-block">
            <div class="container">
                <div class="section-heading" data-aos="fade-up">
                    <span class="section-tag">Karya Pilihan</span>
                    <h2>Portfolio</h2>
                    <p>Beberapa proyek dan karya yang pernah saya kerjakan</p>
                </div>

                <div class="isotope-layout">
                    <ul class="portfolio-filter-bar" data-aos="fade-up" data-aos-delay="100">
                        <li data-filter="*" class="filter-active">Semua</li>
                        <li data-filter=".filter-app">Aplikasi</li>
                        <li data-filter=".filter-product">Desain</li>
                        <li data-filter=".filter-branding">Website</li>
                    </ul>

                    <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="150">
                        <div class="col-lg-4 col-md-6 isotope-item filter-branding">
                            <div class="project-card">
                                <div class="project-thumb">
                                    <img src="assets/img/masonry-portfolio/portfolio-1.jpg" alt="Website Portofolio">
                                    <a href="assets/img/masonry-portfolio/portfolio-1.jpg" title="Website Portofolio"
                                        data-gallery="portfolio-gallery" class="glightbox project-zoom-btn">
                                        <i class="bi bi-zoom-in"></i>
                                    </a>
                                </div>
                                <div class="project-body">
                                    <span class="project-category">Website</span>
                                    <h4>Website Portofolio</h4>
                                    <p>Website portofolio pribadi menggunakan Laravel 13</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 isotope-item filter-app">
                            <div class="project-card">
                                <div class="project-thumb">
                                    <img src="assets/img/masonry-portfolio/portfolio-2.jpg"
                                        alt="Aplikasi CRUD Mahasiswa">
                                    <a href="assets/img/masonry-portfolio/portfolio-2.jpg"
                                        title="Aplikasi CRUD Mahasiswa" data-gallery="portfolio-gallery"
                                        class="glightbox project-zoom-btn">
                                        <i class="bi bi-zoom-in"></i>
                                    </a>
                                </div>
                                <div class="project-body">
                                    <span class="project-category">Aplikasi</span>
                                    <h4>Aplikasi CRUD Mahasiswa</h4>
                                    <p>Sistem informasi data mahasiswa dengan fitur lengkap</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 isotope-item filter-product">
                            <div class="project-card">
                                <div class="project-thumb">
                                    <img src="assets/img/masonry-portfolio/portfolio-3.svg" alt="Desain UI Dashboard">
                                    <a href="assets/img/masonry-portfolio/portfolio-3.svg" title="Desain UI Dashboard"
                                        data-gallery="portfolio-gallery" class="glightbox project-zoom-btn">
                                        <i class="bi bi-zoom-in"></i>
                                    </a>
                                </div>
                                <div class="project-body">
                                    <span class="project-category">Desain</span>
                                    <h4>Desain UI Dashboard</h4>
                                    <p>Rancangan antarmuka dashboard admin modern</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 isotope-item filter-branding">
                            <div class="project-card">
                                <div class="project-thumb">
                                    <img src="assets/img/masonry-portfolio/portfolio-4.jpg"
                                        alt="Sistem Manajemen Artikel">
                                    <a href="assets/img/masonry-portfolio/portfolio-4.jpg"
                                        title="Sistem Manajemen Artikel" data-gallery="portfolio-gallery"
                                        class="glightbox project-zoom-btn">
                                        <i class="bi bi-zoom-in"></i>
                                    </a>
                                </div>
                                <div class="project-body">
                                    <span class="project-category">Website</span>
                                    <h4>Sistem Manajemen Artikel</h4>
                                    <p>Blog system dengan panel admin dan manajemen konten</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 isotope-item filter-app">
                            <div class="project-card">
                                <div class="project-thumb">
                                    <img src="assets/img/masonry-portfolio/portfolio-5.svg"
                                        alt="Sistem Login & Autentikasi">
                                    <a href="assets/img/masonry-portfolio/portfolio-5.svg"
                                        title="Sistem Login & Autentikasi" data-gallery="portfolio-gallery"
                                        class="glightbox project-zoom-btn">
                                        <i class="bi bi-zoom-in"></i>
                                    </a>
                                </div>
                                <div class="project-body">
                                    <span class="project-category">Aplikasi</span>
                                    <h4>Sistem Login &amp; Autentikasi</h4>
                                    <p>Modul autentikasi lengkap dengan manajemen user</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 isotope-item filter-product">
                            <div class="project-card">
                                <div class="project-thumb">
                                    <img src="assets/img/masonry-portfolio/portfolio-6.jpg" alt="Desain Landing Page">
                                    <a href="assets/img/masonry-portfolio/portfolio-6.jpg" title="Desain Landing Page"
                                        data-gallery="portfolio-gallery" class="glightbox project-zoom-btn">
                                        <i class="bi bi-zoom-in"></i>
                                    </a>
                                </div>
                                <div class="project-body">
                                    <span class="project-category">Desain</span>
                                    <h4>Desain Landing Page</h4>
                                    <p>Halaman landing page responsif untuk berbagai keperluan</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 isotope-item filter-app">
                            <div class="project-card">
                                <div class="project-thumb">
                                    <img src="assets/img/masonry-portfolio/portfolio-7.jpg" alt="REST API Backend">
                                    <a href="assets/img/masonry-portfolio/portfolio-7.jpg" title="REST API Backend"
                                        data-gallery="portfolio-gallery" class="glightbox project-zoom-btn">
                                        <i class="bi bi-zoom-in"></i>
                                    </a>
                                </div>
                                <div class="project-body">
                                    <span class="project-category">Aplikasi</span>
                                    <h4>REST API Backend</h4>
                                    <p>Pengembangan API backend untuk aplikasi mobile</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 isotope-item filter-branding">
                            <div class="project-card">
                                <div class="project-thumb">
                                    <img src="assets/img/masonry-portfolio/portfolio-8.svg" alt="Website Organisasi">
                                    <a href="assets/img/masonry-portfolio/portfolio-8.svg" title="Website Organisasi"
                                        data-gallery="portfolio-gallery" class="glightbox project-zoom-btn">
                                        <i class="bi bi-zoom-in"></i>
                                    </a>
                                </div>
                                <div class="project-body">
                                    <span class="project-category">Website</span>
                                    <h4>Website Organisasi</h4>
                                    <p>Website profil untuk organisasi kampus</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 isotope-item filter-product">
                            <div class="project-card">
                                <div class="project-thumb">
                                    <img src="assets/img/masonry-portfolio/portfolio-9.jpg"
                                        alt="Mockup Aplikasi Mobile">
                                    <a href="assets/img/masonry-portfolio/portfolio-9.jpg"
                                        title="Mockup Aplikasi Mobile" data-gallery="portfolio-gallery"
                                        class="glightbox project-zoom-btn">
                                        <i class="bi bi-zoom-in"></i>
                                    </a>
                                </div>
                                <div class="project-body">
                                    <span class="project-category">Desain</span>
                                    <h4>Mockup Aplikasi Mobile</h4>
                                    <p>Desain mockup untuk aplikasi mobile kampus</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Blog / Artikel Section -->
        <section id="blog" class="section-block section-alt">
            <div class="container">
                <div class="section-heading" data-aos="fade-up">
                    <span class="section-tag">Tulisan</span>
                    <h2>Artikel Terbaru</h2>
                    <p>Catatan dan artikel seputar teknologi dan pengembangan web</p>
                </div>

                <div class="row gy-4">
                    @forelse ($articles as $article)
                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                            <div class="blog-card h-100 d-flex flex-column">
                                @if ($article->image)
                                    <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}"
                                        class="w-100" style="height:200px; object-fit:cover;">
                                @endif
                                <div class="p-4 d-flex flex-column flex-grow-1">
                                    <div class="mb-2">
                                        <span class="badge bg-primary">{{ $article->published_at->format('d M Y') }}</span>
                                    </div>
                                    <h5 class="fw-bold mb-2">
                                        <a href="{{ route('article.show', $article->slug) }}" class="text-decoration-none">
                                            {{ $article->title }}
                                        </a>
                                    </h5>
                                    <p class="text-muted small flex-grow-1">
                                        {{ Str::limit(strip_tags($article->content), 100) }}
                                    </p>
                                    <div>
                                        <a href="{{ route('article.show', $article->slug) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-4">
                            <p class="text-muted mb-0">Belum ada artikel yang dipublikasikan.</p>
                        </div>
                    @endforelse
                </div>

                @if ($articles->count() > 0)
                    <div class="text-center mt-4" data-aos="fade-up">
                        <a href="{{ route('articles.index') }}" class="btn-soft-primary">
                            Lihat Semua Artikel <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                @endif
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="section-block">
            <div class="container">
                <div class="section-heading" data-aos="fade-up">
                    <span class="section-tag">Hubungi</span>
                    <h2>Kontak</h2>
                    <p>Jangan ragu untuk menghubungi saya jika ada pertanyaan atau ingin berkolaborasi</p>
                </div>

                <div class="row gy-4 align-items-stretch">
                    <div class="col-lg-5" data-aos="fade-up" data-aos-delay="100">
                        <div class="contact-panel-left d-flex flex-column justify-content-between">
                            <div>
                                <h3 class="fw-bold mb-2">Mari Berkolaborasi</h3>
                                <p class="opacity-75 mb-4">
                                    Terbuka untuk diskusi proyek website, sistem informasi, maupun kolaborasi
                                    pengembangan aplikasi.
                                </p>

                                <div class="contact-info-row">
                                    <div class="contact-info-icon"><i class="bi bi-geo-alt"></i></div>
                                    <div>
                                        <h5 class="mb-0 fs-6 fw-bold">Alamat</h5>
                                        <span class="opacity-75 small">KALIMANTAN BARAT, KUBU RAYA, INDONESIA</span>
                                    </div>
                                </div>

                                <div class="contact-info-row">
                                    <div class="contact-info-icon"><i class="bi bi-telephone"></i></div>
                                    <div>
                                        <h5 class="mb-0 fs-6 fw-bold">Telepon</h5>
                                        <span class="opacity-75 small">+62 895-0550-1167</span>
                                    </div>
                                </div>

                                <div class="contact-info-row mb-0">
                                    <div class="contact-info-icon"><i class="bi bi-envelope"></i></div>
                                    <div>
                                        <h5 class="mb-0 fs-6 fw-bold">Email</h5>
                                        <span class="opacity-75 small">rivafahriandi19@gmail.com</span>
                                    </div>
                                </div>
                            </div>

                            <div class="footer-social d-flex gap-2 mt-4 pt-3 border-top border-white border-opacity-25">
                                <a href="https://www.instagram.com/ripafhriandi/" target="_blank"
                                    rel="noopener noreferrer" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-7" data-aos="fade-up" data-aos-delay="200">
                        <form action="forms/contact.php" method="post" class="contact-form-card php-email-form h-100">
                            <div class="row gy-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small">Nama Anda</label>
                                    <input type="text" name="name" class="form-control" placeholder="Masukkan nama"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small">Email Anda</label>
                                    <input type="email" name="email" class="form-control" placeholder="nama@email.com"
                                        required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold small">Subjek</label>
                                    <input type="text" name="subject" class="form-control" placeholder="Judul pesan"
                                        required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold small">Pesan</label>
                                    <textarea name="message" rows="5" class="form-control"
                                        placeholder="Tulis pesan Anda..." required></textarea>
                                </div>
                                <div class="col-12">
                                    <div class="loading d-none">Loading...</div>
                                    <div class="error-message"></div>
                                    <div class="sent-message d-none">Pesan Anda berhasil dikirim. Terima kasih!</div>
                                    <button type="submit" class="btn-soft-primary">
                                        Kirim Pesan <i class="bi bi-send"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Minimal Modern Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="row gy-3 align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <h4 class="mb-1">Riva Fahriandi</h4>
                    <p class="small mb-0 opacity-75">&copy; {{ date('Y') }} Riva Fahriandi. All Rights Reserved.</p>
                </div>
                <div class="col-md-6 d-flex justify-content-center justify-content-md-end gap-3 flex-wrap small">
                    <a href="#hero" class="text-white text-opacity-75">Beranda</a>
                    <a href="#about" class="text-white text-opacity-75">Tentang</a>
                    <a href="#skills" class="text-white text-opacity-75">Keahlian</a>
                    <a href="#portfolio" class="text-white text-opacity-75">Portfolio</a>
                    <a href="{{ route('articles.index') }}" class="text-white text-opacity-75">Artikel</a>
                    <a href="{{ route('login') }}" class="text-white text-opacity-75">Login</a>
                </div>
            </div>
        </div>
    </footer>

    <a href="#" id="scroll-top" class="scroll-top" aria-label="Kembali ke atas">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>
    <script src="assets/vendor/aos/aos.js"></script>
    <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
    <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>

    <!-- Custom Theme JS -->
    <script src="assets/js/portfolio.js"></script>

</body>

</html>