<!-- ========================================================================= -->
<!-- PARTIAL VIEW: ARTIKEL & KATEGORI EDUKASI KUE                                -->
<!-- Section Artikel & Blog -->
<!-- ========================================================================= -->
<div id="artikel" class="container-fluid py-6 bg-light">
    <div class="container">
        <!-- Section Title -->
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 650px;">
            <p class="text-primary text-uppercase mb-2">// Edukasi & Tips Baking</p>
            <h1 class="display-6 mb-3">Artikel & Resep dari Dapur Berkah Kue</h1>
            <p class="text-muted">
                Temukan tips memanggang kue, kreasi dessert kekinian, hingga rahasia dapur para baker kami.
            </p>

        </div>

        <!-- Filter Pencarian & Kategori -->
        <div class="row justify-content-center mb-5 wow fadeInUp" data-wow-delay="0.2s">
            <div class="col-lg-8">
                <!-- Search Box -->
                <form action="{{ route('beranda') }}#artikel" method="GET" class="mb-4">
                    @if(request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif
                    <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden bg-white p-1 border">
                        <span class="input-group-text bg-transparent border-0 ps-3">
                            <i class="fa fa-search text-primary"></i>
                        </span>
                        <input type="text" name="q_artikel" class="form-control border-0 shadow-none px-2" 
                            placeholder="Cari artikel tips, resep kue, atau panduan baking..." 
                            value="{{ request('q_artikel') }}">
                        <button class="btn btn-primary rounded-pill px-4" type="submit">
                            Cari
                        </button>
                        @if(request('q_artikel') || request('kategori'))
                            <a href="{{ route('beranda') }}#artikel" class="btn btn-outline-secondary rounded-pill ms-1 px-3">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>

                <!-- Kategori Filter Pills -->
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="{{ route('beranda') }}#artikel" 
                       class="btn btn-sm {{ !request('kategori') ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-3 py-2">
                        Semua Kategori
                    </a>
                    @foreach($kategoriArtikel as $kat)
                        <a href="{{ route('beranda', ['kategori' => $kat->slug, 'q_artikel' => request('q_artikel')]) }}#artikel" 
                           class="btn btn-sm {{ request('kategori') == $kat->slug ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill px-3 py-2 d-inline-flex align-items-center gap-1">
                            <span>{{ $kat->nama_kategori }}</span>
                            <span class="badge {{ request('kategori') == $kat->slug ? 'bg-light text-primary' : 'bg-primary text-white' }} rounded-pill" style="font-size: 11px;">
                                {{ $kat->total_artikel }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Grid Artikel -->
        <div class="row g-4">
            @forelse($artikels as $artikel)
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden bg-white d-flex flex-column" style="transition: transform 0.3s ease, box-shadow 0.3s ease;">
                        <!-- Thumbnail Cover -->
                        <div class="position-relative overflow-hidden" style="height: 220px; background-color: #FAF4EE;">
                            @if($artikel->gambar)
                                <img src="{{ asset($artikel->gambar) }}" class="w-100 h-100" style="object-fit: cover;" alt="{{ $artikel->judul }}">
                            @else
                                <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-primary">
                                    <i class="fas fa-birthday-cake fa-3x mb-2 text-warning"></i>
                                    <span class="small fw-semibold text-secondary">Berkah Kue Blog</span>
                                </div>
                            @endif
                            <!-- Kategori Badge -->
                            @if($artikel->kategori)
                                <span class="position-absolute top-0 start-0 m-3 badge bg-primary px-3 py-2 rounded-pill shadow-sm">
                                    {{ $artikel->kategori->nama_kategori }}
                                </span>
                            @endif
                        </div>

                        <!-- Content Card -->
                        <div class="card-body p-4 d-flex flex-column flex-grow-1">
                            <!-- Meta Penulis & Tanggal -->
                            <div class="d-flex align-items-center justify-content-between text-muted small mb-2">
                                <span><i class="far fa-user text-primary me-1"></i> {{ $artikel->penulis }}</span>
                                <span><i class="far fa-calendar-alt text-primary me-1"></i> {{ $artikel->created_at->format('d M Y') }}</span>
                            </div>

                            <h5 class="card-title fw-bold text-dark mb-2" style="line-height: 1.4;">
                                {{ $artikel->judul }}
                            </h5>

                            <p class="card-text text-secondary small flex-grow-1 mb-4" style="line-height: 1.6;">
                                {{ $artikel->ringkasan ?: Str::limit(strip_tags($artikel->konten), 110) }}
                            </p>

                            <!-- Button Trigger Modal Baca Lengkap -->
                            <button type="button" class="btn btn-outline-primary btn-sm rounded-pill w-100 fw-semibold py-2" data-bs-toggle="modal" data-bs-target="#modalArtikel{{ $artikel->id }}">
                                Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Modal Detail Baca Artikel -->
                <div class="modal fade" id="modalArtikel{{ $artikel->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $artikel->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content rounded-4 border-0 shadow">
                            <div class="modal-header border-bottom-0 pb-0">
                                @if($artikel->kategori)
                                    <span class="badge bg-primary px-3 py-2 rounded-pill">
                                        {{ $artikel->kategori->nama_kategori }}
                                    </span>
                                @endif
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4 pt-2">
                                <h3 class="fw-bold text-dark mt-2 mb-3">{{ $artikel->judul }}</h3>
                                <div class="d-flex align-items-center text-muted small mb-3 pb-3 border-bottom gap-3">
                                    <span><i class="far fa-user text-primary me-1"></i> Penulis: <strong>{{ $artikel->penulis }}</strong></span>
                                    <span><i class="far fa-calendar-alt text-primary me-1"></i> {{ $artikel->created_at->isoFormat('D MMMM Y') }}</span>
                                </div>
                                @if($artikel->gambar)
                                    <img src="{{ asset($artikel->gambar) }}" class="img-fluid rounded-3 mb-4 w-100" style="max-height: 380px; object-fit: cover;" alt="{{ $artikel->judul }}">
                                @endif
                                <div class="artikel-konten" style="line-height: 1.8; color: #333; font-size: 15px; white-space: pre-line;">
                                    {{ $artikel->konten }}
                                </div>
                            </div>
                            <div class="modal-footer border-top-0 pt-0">
                                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="p-5 bg-white rounded-4 shadow-sm d-inline-block" style="max-width: 500px;">
                        <i class="far fa-newspaper fa-3x text-muted mb-3"></i>
                        <h5 class="fw-bold text-dark">Belum Ada Artikel Ditemukan</h5>
                        <p class="text-secondary small mb-3">
                            @if(request('q_artikel') || request('kategori'))
                                Pencarian untuk kata kunci atau kategori terpilih tidak membuahkan hasil.
                            @else
                                Admin belum mempublikasikan artikel edukasi kue. Silakan kunjungi panel admin untuk membuat artikel baru!
                            @endif
                        </p>
                        @if(request('q_artikel') || request('kategori'))
                            <a href="{{ route('beranda') }}#artikel" class="btn btn-primary rounded-pill btn-sm px-4">
                                Tampilkan Semua Artikel
                            </a>
                        @endif
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
