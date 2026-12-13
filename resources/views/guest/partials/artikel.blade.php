<!-- ========================================================================= -->
<!-- PARTIAL VIEW: ARTIKEL & KATEGORI EDUKASI KUE (Berkah Kue v2)              -->
<!-- ========================================================================= -->
<div id="artikel" class="container-fluid py-6 bg-light">
    <div class="container">
        <!-- Section Title -->
        <div class="text-center mx-auto mb-5" style="max-width: 650px;">
            <p class="text-matcha text-uppercase fw-semibold mb-2">// Edukasi &amp; Tips Baking</p>
            <h1 class="display-6 mb-3">Artikel &amp; Resep dari Dapur Berkah Kue</h1>
            <p class="text-muted">
                Temukan tips memanggang kue, kreasi dessert kekinian, hingga rahasia dapur para baker kami.
            </p>
        </div>

        <!-- Filter Pencarian & Kategori -->
        <div class="row justify-content-center mb-4">
            <div class="col-lg-8">
                <form id="artikelSearchForm" action="{{ route('beranda') }}" method="GET" data-base-url="{{ route('beranda') }}">
                    <input type="hidden" name="kategori" id="artikelKategoriInput" value="{{ request('kategori') }}">
                    <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden bg-white p-1" style="border: 1px solid #E6E0D9;">
                        <span class="input-group-text bg-transparent border-0 ps-3">
                            <i class="fa fa-search text-primary" aria-hidden="true"></i>
                        </span>
                        <label for="searchArtikelInput" class="visually-hidden">Cari artikel edukasi kue</label>
                        <input id="searchArtikelInput" type="text" name="q_artikel" class="form-control border-0 shadow-none px-2"
                            placeholder="Cari artikel tips, resep kue, atau panduan baking..."
                            value="{{ request('q_artikel') }}">
                        <button class="btn btn-primary rounded-pill px-4" type="submit">
                            Cari
                        </button>
                        <a id="artikelResetBtn" href="{{ route('beranda') }}#artikel"
                           class="artikel-reset-link btn btn-outline-matcha rounded-pill ms-1 px-3 d-flex align-items-center {{ (request('q_artikel') || request('kategori')) ? '' : 'd-none' }}">
                            Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div id="artikelDynamicArea">
            @include('guest.partials.artikel-dynamic')
        </div>
    </div>
</div>
