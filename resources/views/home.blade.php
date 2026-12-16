<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riva Fahriandi - Portofolio</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- CSS Tema Baru Milik Sendiri -->
    <link href="{{ asset('tema-baru/gaya.css') }}" rel="stylesheet">
</head>

<body>

    <!-- Navbar -->
    <nav class="nav-custom">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="{{ url('/') }}" class="nav-brand">Riva Fahriandi</a>
            <div class="d-flex gap-4 align-items-center">
                <a href="#tentang" class="nav-link-custom">Tentang</a>
                <a href="#keahlian" class="nav-link-custom">Keahlian</a>
                <a href="#artikel" class="nav-link-custom">Artikel</a>
                <a href="{{ url('/mahasiswa') }}" class="nav-link-custom">Data Mahasiswa</a>
                <a href="{{ url('/login') }}" class="btn btn-sm btn-outline-info px-3">Login</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-box">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <span class="badge-role">Mahasiswa Teknik Informatika &amp; Web Developer</span>
                    <h1 class="display-4 fw-bold mb-3">
                        Halo, Saya <span style="color: #38bdf8;">Riva Fahriandi</span>
                    </h1>
                    <p class="lead teks-redup mb-4">
                        Membangun aplikasi web yang terstruktur, responsif, dan fungsional menggunakan PHP, Laravel,
                        serta teknologi web modern.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#tentang" class="btn-utama">Kenali Saya</a>
                        <a href="#keahlian" class="btn btn-outline-light px-4 py-2 rounded-3">Lihat Keahlian</a>
                    </div>
                </div>
                <div class="col-lg-5 text-center">
                    <img src="{{ asset('assets/img/about.jpg') }}" alt="Foto Riva Fahriandi" class="foto-profil"
                        style="max-height: 380px; object-fit: cover;">
                </div>
            </div>
        </div>
    </section>

    <!-- Tentang Saya & Biodata -->
    <section id="tentang" class="py-5">
        <div class="container">
            <h2 class="fw-bold mb-4 text-center">Tentang Saya</h2>
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-7">
                    <div class="kartu-gelap">
                        <h4 class="fw-bold mb-3" style="color: #38bdf8;">Profil Singkat</h4>
                        <p class="teks-redup">
                            Saya adalah mahasiswa semester 3 Program Studi Teknik Informatika, Fakultas Teknik yang
                            memiliki ketertarikan kuat di bidang pemrograman web dan pengembangan aplikasi berbasis
                            database.
                        </p>
                        <p class="teks-redup mb-0">
                            Selama masa perkuliahan, saya aktif mengerjakan berbagai proyek web baik sebagai tugas
                            akademik maupun proyek mandiri dengan mengutamakan kode yang bersih dan mudah dipelihara.
                        </p>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="kartu-gelap">
                        <h4 class="fw-bold mb-3" style="color: #38bdf8;">Biodata</h4>
                        <table class="table table-borderless mb-0" style="color: #f8fafc;">
                            <tr>
                                <td class="teks-redup ps-0">Nama</td>
                                <td class="fw-semibold">: Riva Fahriandi</td>
                            </tr>
                            <tr>
                                <td class="teks-redup ps-0">Program Studi</td>
                                <td class="fw-semibold">: Teknik Informatika</td>
                            </tr>
                            <tr>
                                <td class="teks-redup ps-0">Angkatan</td>
                                <td class="fw-semibold">: 2024</td>
                            </tr>
                            <tr>
                                <td class="teks-redup ps-0">Fokus</td>
                                <td class="fw-semibold">: Web Development &amp; UI</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Keahlian -->
    <section id="keahlian" class="py-5">
        <div class="container">
            <h2 class="fw-bold mb-4 text-center">Keahlian Teknis</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="kartu-gelap">
                        <i class="bi bi-filetype-php fs-1 mb-3 d-block" style="color: #38bdf8;"></i>
                        <h5>PHP &amp; Laravel</h5>
                        <p class="teks-redup small mb-0">Pengembangan aplikasi web berbasis MVC, autentikasi, dan
                            manajemen database relasional.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="kartu-gelap">
                        <i class="bi bi-braces fs-1 mb-3 d-block" style="color: #38bdf8;"></i>
                        <h5>JavaScript</h5>
                        <p class="teks-redup small mb-0">Membuat antarmuka lebih interaktif dengan manipulasi DOM dan
                            integrasi modern.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="kartu-gelap">
                        <i class="bi bi-database fs-1 mb-3 d-block" style="color: #38bdf8;"></i>
                        <h5>MySQL &amp; SQLite</h5>
                        <p class="teks-redup small mb-0">Perancangan ERD, normalisasi tabel, migrasi data, dan
                            pengelolaan query.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Artikel Terbaru (Dari Database) -->
    @if(isset($articles) && $articles->count() > 0)
        <section id="artikel" class="py-5">
            <div class="container">
                <h2 class="fw-bold mb-4 text-center">Artikel Terbaru</h2>
                <div class="row g-4">
                    @foreach($articles as $article)
                        <div class="col-md-4">
                            <div class="kartu-gelap d-flex flex-column">
                                @if($article->image)
                                    <img src="{{ asset('storage/' . $article->image) }}" class="rounded-3 mb-3"
                                        style="height: 180px; width: 100%; object-fit: cover;" alt="{{ $article->title }}">
                                @endif
                                <small class="mb-2" style="color: #38bdf8;">{{ $article->created_at->format('d M Y') }}</small>
                                <h5>{{ $article->title }}</h5>
                                <p class="teks-redup small flex-grow-1">{{ Str::limit(strip_tags($article->content), 100) }}</p>
                                <a href="{{ route('articles.show', $article->slug ?? $article->id) }}"
                                    class="text-decoration-none fw-semibold mt-2" style="color: #38bdf8;">Baca Selengkapnya
                                    &rarr;</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Footer -->
    <footer class="py-4 mt-5 text-center" style="border-top: 1px solid rgba(255,255,255,0.08);">
        <div class="container">
            <p class="teks-redup small mb-0">&copy; {{ date('Y') }} Riva Fahriandi. Dibangun dengan Laravel.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>