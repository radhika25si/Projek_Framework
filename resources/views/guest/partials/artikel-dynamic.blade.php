<!-- Kategori Filter Pills (Kyoto Matcha Harmony) -->
<div class="row justify-content-center mb-5">
    <div class="col-lg-8">
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a href="{{ route('beranda') }}#artikel"
               data-kategori=""
               class="artikel-filter-link btn btn-sm {{ !request('kategori') ? 'btn-matcha' : 'btn-outline-matcha' }} rounded-pill px-3 py-2">
                Semua Kategori
            </a>
            @foreach($kategoriArtikel as $kat)
                <a href="{{ route('beranda', ['kategori' => $kat->slug, 'q_artikel' => request('q_artikel')]) }}#artikel"
                   data-kategori="{{ $kat->slug }}"
                   class="artikel-filter-link btn btn-sm {{ request('kategori') == $kat->slug ? 'btn-matcha' : 'btn-outline-matcha' }} rounded-pill px-3 py-2 d-inline-flex align-items-center gap-2">
                    <span>{{ $kat->nama_kategori }}</span>
                    <span class="badge {{ request('kategori') == $kat->slug ? 'bg-white text-matcha' : 'bg-matcha-tint text-matcha' }} rounded-pill" style="font-size: 11px;">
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
        <div class="col-lg-4 col-md-6">
            <div class="card artikel-card h-100 rounded-3 overflow-hidden bg-white d-flex flex-column shadow-sm">
                <!-- Thumbnail Cover -->
                <div class="position-relative overflow-hidden" style="height: 220px; background-color: #F6F4F0;">
                    @if($artikel->gambar)
                        <img src="{{ asset($artikel->gambar) }}" class="w-100 h-100" width="400" height="220" loading="lazy" style="object-fit: cover;" alt="{{ $artikel->judul }}">
                    @else
                        <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-matcha">
                            <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="mb-2">
                                <path d="M20 21v-8a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8"/>
                                <path d="M4 16s.5-1 2-1 2.5 2 4 2 2.5-2 4-2 2.5 2 4 2 2-1 2-1"/>
                                <path d="M2 21h20"/>
                                <path d="M7 8v2"/><path d="M12 8v2"/><path d="M17 8v2"/>
                            </svg>
                            <span class="small fw-semibold">Berkah Kue Blog</span>
                        </div>
                    @endif
                    @if($artikel->kategori)
                        <span class="position-absolute top-0 start-0 m-3 badge bg-primary px-3 py-2 rounded-pill shadow-sm fw-bold" style="color: #2B180E !important;">
                            {{ $artikel->kategori->nama_kategori }}
                        </span>
                    @endif
                </div>

                <!-- Content Card -->
                <div class="card-body p-4 d-flex flex-column flex-grow-1">
                    <div class="d-flex align-items-center justify-content-between text-muted small mb-2">
                        <span><i class="far fa-user text-primary me-1" aria-hidden="true"></i> {{ $artikel->penulis }}</span>
                        <span><i class="far fa-calendar-alt text-primary me-1" aria-hidden="true"></i> {{ $artikel->created_at->format('d M Y') }}</span>
                    </div>

                    <h5 class="card-title fw-bold mb-2" style="line-height: 1.4;">
                        {{ $artikel->judul }}
                    </h5>

                    <p class="card-text text-secondary small flex-grow-1 mb-4" style="line-height: 1.6;">
                        {{ $artikel->ringkasan ?: Str::limit(strip_tags($artikel->konten), 110) }}
                    </p>

                    <button type="button" class="btn btn-outline-primary btn-sm rounded-pill w-100 fw-semibold py-2" data-bs-toggle="modal" data-bs-target="#modalArtikel{{ $artikel->id }}">
                        Baca Selengkapnya <i class="fas fa-arrow-right ms-1" aria-hidden="true"></i>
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
                            <span class="badge bg-primary px-3 py-2 rounded-pill fw-bold" style="color: #2B180E !important;">
                                {{ $artikel->kategori->nama_kategori }}
                            </span>
                        @endif
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup modal artikel"></button>
                    </div>
                    <div class="modal-body p-4 pt-2">
                        <h3 id="modalLabel{{ $artikel->id }}" class="fw-bold mt-2 mb-3">{{ $artikel->judul }}</h3>
                        <div class="d-flex align-items-center text-muted small mb-3 pb-3 border-bottom gap-3">
                            <span><i class="far fa-user text-primary me-1" aria-hidden="true"></i> Penulis: <strong>{{ $artikel->penulis }}</strong></span>
                            <span><i class="far fa-calendar-alt text-primary me-1" aria-hidden="true"></i> {{ $artikel->created_at->isoFormat('D MMMM Y') }}</span>
                        </div>
                        @if($artikel->gambar)
                            <img src="{{ asset($artikel->gambar) }}" class="img-fluid rounded-3 mb-4 w-100" width="760" height="380" style="max-height: 380px; object-fit: cover;" alt="{{ $artikel->judul }}">
                        @endif
                        <div class="artikel-konten" style="line-height: 1.8; color: #482A1B; font-size: 15px; white-space: pre-line;">
                            {{ $artikel->konten }}
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-dark rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <div class="p-5 bg-white rounded-4 shadow-sm d-inline-block" style="max-width: 500px; border: 1px solid #E6E0D9;">
                <i class="far fa-newspaper fa-3x text-muted mb-3" aria-hidden="true"></i>
                <h5 class="fw-bold">Belum Ada Artikel Ditemukan</h5>
                <p class="text-secondary small mb-3">
                    @if(request('q_artikel') || request('kategori'))
                        Pencarian untuk kata kunci atau kategori terpilih tidak membuahkan hasil.
                    @else
                        Belum ada artikel edukasi kue yang dipublikasikan.
                    @endif
                </p>
                @if(request('q_artikel') || request('kategori'))
                    <a href="{{ route('beranda') }}#artikel" class="artikel-reset-link btn btn-primary rounded-pill btn-sm px-4">
                        Tampilkan Semua Artikel
                    </a>
                @endif
            </div>
        </div>
    @endforelse
</div>
