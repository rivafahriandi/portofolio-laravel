<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->title }} - Riva Fahriandi</title>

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
                        <li class="breadcrumb-item"><a href="{{ route('articles.index') }}">Artikel</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($article->title, 40) }}</li>
                    </ol>
                </nav>

                <h1 class="fw-bold mb-4">{{ $article->title }}</h1>

                <div class="row gy-4">
                    <div class="col-lg-8">
                        <article class="bento-card">
                            @if ($article->image)
                                <div class="mb-4">
                                    <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}"
                                         class="img-fluid rounded-4 shadow-sm" style="width:100%; max-height:400px; object-fit:cover;">
                                </div>
                            @endif
                            <div class="mb-3 text-muted small">
                                <i class="bi bi-person me-1"></i> {{ $article->user->name }}
                                <span class="mx-2">|</span>
                                <i class="bi bi-calendar me-1"></i> {{ $article->published_at->format('d F Y') }}
                            </div>
                            <div class="article-content">
                                {!! nl2br(e($article->content)) !!}
                            </div>
                        </article>
                    </div>
                    <div class="col-lg-4">
                        <div class="bento-card p-0 overflow-hidden">
                            <div class="p-3 border-bottom">
                                <h5 class="mb-0 fw-bold">Artikel Terbaru</h5>
                            </div>
                            <div class="list-group list-group-flush">
                                @forelse ($recentArticles as $recent)
                                    <a href="{{ route('article.show', $recent->slug) }}"
                                       class="list-group-item list-group-item-action">
                                        <div class="fw-semibold">{{ $recent->title }}</div>
                                        <small class="text-muted">{{ $recent->published_at->format('d M Y') }}</small>
                                    </a>
                                @empty
                                    <div class="list-group-item text-muted">Belum ada artikel lain.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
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
