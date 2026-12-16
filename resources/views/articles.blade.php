<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel - Riva Fahriandi</title>

    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/portfolio-theme.css') }}" rel="stylesheet">
</head>
<body>

    <header class="site-header">
        <div class="container">
            <div class="nav-shell position-relative d-flex align-items-center justify-content-end justify-content-lg-center">
                <nav aria-label="Navigasi utama">
                    <ul class="nav-links">
                        <li><a href="{{ route('beranda') }}">Beranda</a></li>
                        <li><a href="{{ route('articles.index') }}" class="active">Artikel</a></li>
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
        <section class="section-block pt-4">
            <div class="container">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb small">
                        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Artikel</li>
                    </ol>
                </nav>

                <div class="section-heading text-start mx-0 mb-4">
                    <span class="section-tag">Blog</span>
                    <h2>Artikel</h2>
                    <p>Kumpulan tulisan dan catatan seputar pemrograman web</p>
                </div>

                <div class="row gy-4">
                    @forelse ($articles as $article)
                        <div class="col-lg-4 col-md-6">
                            <div class="blog-card h-100 d-flex flex-column">
                                @if ($article->image)
                                    <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}"
                                         class="w-100" style="height:200px; object-fit:cover;">
                                @endif
                                <div class="p-4 d-flex flex-column flex-grow-1">
                                    <h5 class="fw-bold mb-2">
                                        <a href="{{ route('article.show', $article->slug) }}" class="text-decoration-none">
                                            {{ $article->title }}
                                        </a>
                                    </h5>
                                    <p class="text-muted small flex-grow-1">
                                        {{ Str::limit(strip_tags($article->content), 120) }}
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <small class="text-muted">
                                            <i class="bi bi-calendar me-1"></i>
                                            {{ $article->published_at->format('d M Y') }}
                                        </small>
                                        <a href="{{ route('article.show', $article->slug) }}" class="btn btn-sm btn-outline-primary">
                                            Baca <i class="bi bi-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <i class="bi bi-newspaper fs-1 text-muted"></i>
                            <p class="text-muted mt-2">Belum ada artikel yang dipublikasikan.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-4 d-flex justify-content-center">
                    {{ $articles->links() }}
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container text-center">
            <p class="small mb-0 opacity-75">&copy; {{ date('Y') }} Riva Fahriandi. All Rights Reserved.</p>
        </div>
    </footer>

    <a href="#" id="scroll-top" class="scroll-top" aria-label="Kembali ke atas">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/portfolio.js') }}"></script>
</body>
</html>
