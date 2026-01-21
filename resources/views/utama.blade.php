<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>LUXE. | Ethereal Essence</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Inter:wght@100..900&display=swap" rel="stylesheet">
    
    <!-- Vendor CSS Files -->
    <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="/assets/vendor/aos/aos.css" rel="stylesheet">
    
    <!-- Main CSS -->
    <link href="{{ asset('css/perfume.css') }}" rel="stylesheet">
    
    <!-- Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>
    <div class="perfume-container">
        <!-- Header -->
        <nav id="header">
            <div class="logo">LUXE.</div>
            <ul class="nav-links">
                <li><a href="/">Home</a></li>
                <li><a href="#produk">Collection</a></li>
                @if (!Auth::check())
                    <li><a href="/admin">Login</a></li>
                    <li><a href="/register">Register</a></li>
                @else
                    <li><a href="/admin">Dashboard</a></li>
                    <li>
                        <form method="post" action="{{ route('logout') }}" style="display:inline;">
                            @csrf
                            <button type="submit" style="background:none; border:none; color:white; cursor:pointer; text-transform:uppercase; font-size:0.85rem; letter-spacing:2px;">Logout</button>
                        </form>
                    </li>
                @endif
            </ul>
        </nav>

        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content" data-aos="fade-right">
                <span class="hero-tagline">Exquisite Fragrances</span>
                <h1 class="hero-title">ETHEREAL<br>ESSENCE</h1>
                <p class="hero-description">
                    Discover a world of sensory elegance. Our fragrances are crafted with the rarest ingredients to create an unforgettable olfactory journey.
                </p>
                <div class="hero-actions">
                    <a href="#produk" class="cta-button" style="text-decoration:none;">Explore Collection</a>
                </div>
            </div>

            <div class="hero-image-container" data-aos="zoom-out" data-aos-delay="200">
                <div class="glass-sphere"></div>
                <img src="{{ asset('images/perfume-hero-premium.webp') }}" alt="Premium Perfume Bottle" class="perfume-img">
            </div>
        </section>

        <!-- Features Section -->
        <section class="features">
            <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-icon"><i data-lucide="sparkles"></i></div>
                <h3 class="feature-title">Pure Essence</h3>
                <p class="feature-desc">100% pure botanical extracts harvested from sustainable sources around the globe.</p>
            </div>
            <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-icon"><i data-lucide="shield-check"></i></div>
                <h3 class="feature-title">Long Lasting</h3>
                <p class="feature-desc">Our high-concentration formula ensures your signature scent lingers for over 12 hours.</p>
            </div>
            <div class="feature-card" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-icon"><i data-lucide="award"></i></div>
                <h3 class="feature-title">Artisan Crafted</h3>
                <p class="feature-desc">Each batch is masterfully blended by our world-renowned perfumers in limited quantities.</p>
            </div>
        </section>

        <!-- Product Section -->
        <section id="produk" style="padding: 8rem 0;">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 style="font-family: var(--font-heading); font-size: 3.5rem; margin-bottom: 1rem;">The Collection</h2>
                <div style="width: 50px; height: 2px; background: var(--primary-color); margin: 0 auto;"></div>
            </div>

            <div class="row g-4">
                @foreach ($produk as $p)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up">
                        <div class="feature-card h-100 text-center" style="display: flex; flex-direction: column;">
                            <div style="background: rgba(255,255,255,0.03); padding: 2rem; margin-bottom: 2rem; border-radius: 4px;">
                                <img src="/storage/{{ $p->image }}" class="img-fluid" alt="{{ $p->nama }}" style="max-height: 250px;">
                            </div>
                            <h4 style="font-family: var(--font-heading); font-size: 1.8rem; margin-bottom: 0.5rem;">{{ $p->nama }}</h4>
                            <p style="color: var(--primary-color); font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 1rem;">{{ $p->tipe }}</p>
                            <p style="font-size: 1.3rem; margin-bottom: 2rem;">Rp. {{ number_format($p->harga, 0, ',', '.') }}</p>
                            
                            <div style="margin-top: auto;">
                                @if (Auth::check() && Auth::user()->role == 'Guest')
                                    <button type="button" class="cta-button w-100" data-bs-toggle="modal" data-bs-target="#ModalTambahpembelian{{ $p->kode }}">
                                        Purchase
                                    </button>
                                @else
                                    <a href="/admin" class="cta-button w-100" style="text-decoration:none;">{{ Auth::check() ? 'Dashboard' : 'Login to Buy' }}</a>
                                @endif
                            </div>
                        </div>

                        <!-- Modal -->
                        <div class="modal fade" id="ModalTambahpembelian{{ $p->kode }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content" style="background: #1a1a1a; border: 1px solid var(--primary-color); color: white;">
                                    <div class="modal-header" style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                                        <h5 class="modal-title" style="font-family: var(--font-heading);">Secure Purchase</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row align-items-center">
                                            <div class="col-md-5">
                                                <img src="/storage/{{ $p->image }}" class="img-fluid rounded" alt="{{ $p->nama }}">
                                            </div>
                                            <div class="col-md-7">
                                                <h3 style="font-family: var(--font-heading);">{{ $p->nama }}</h3>
                                                <p class="text-muted small mb-2">{{ $p->jenis }} | {{ $p->tipe }}</p>
                                                <h4 style="color: var(--primary-color);">Rp. {{ number_format($p->harga, 0, ',', '.') }}</h4>
                                                
                                                <form action="/pembelian/storeinput" method="post" class="mt-4">
                                                    @csrf
                                                    <input type="hidden" name="kodeproduk" value="{{ $p->id }}">
                                                    <input type="hidden" name="harga" value="{{ $p->harga }}">
                                                    <div class="mb-3">
                                                        <label class="form-label small text-muted">Quantity</label>
                                                        <input type="number" name="banyak" value="1" min="1" max="{{ $p->stok }}" required class="form-control" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.2); color: white;">
                                                    </div>
                                                    <button type="submit" class="cta-button w-100">Confirm Order</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Footer -->
        <footer style="padding: 4rem 0; border-top: 1px solid var(--glass-border); margin-top: 4rem;">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-4 mb-md-0">
                    <p style="font-size: 0.9rem; color: var(--text-muted);">&copy; {{ date('Y') }} LUXE. Essence. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <div style="display: flex; gap: 2rem; justify-content: center; justify-content: flex-end;">
                        <a href="#"><i data-lucide="instagram" style="color: white; width: 20px;"></i></a>
                        <a href="#"><i data-lucide="twitter" style="color: white; width: 20px;"></i></a>
                        <a href="#"><i data-lucide="facebook" style="color: white; width: 20px;"></i></a>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- Vendor JS Files -->
    <script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/vendor/aos/aos.js"></script>
    
    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true,
            easing: 'ease-out-cubic'
        });
    </script>
</body>
</html>
