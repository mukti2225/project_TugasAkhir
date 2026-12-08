@extends('layouts.app', [
    'title' => 'Berita & Artikel - ',
])

@section('content')
    <div>
        <!-- Header -->
        @include('components.page-header', [
            'title' => 'Berita & Artikel',
        ])

        <section class="artikel-section">
            <div class="container">
                <!-- Section Intro -->
                <div class="artikel-header text-center" data-aos="fade-up" data-aos-duration="500">
                    <span class="artikel-tag">Warta & Kabar Terkini</span>
                    <h2 class="artikel-main-title">Berita, Artikel & Informasi Sekolah</h2>
                    <p class="artikel-subtitle">
                        Ikuti perkembangan terbaru, kegiatan edukatif, wawasan akademik, serta dokumentasi prestasi keluarga besar SMA Arif Rahman Hakim.
                    </p>
                </div>

                <!-- Toolbar (Kategori & Search) -->
                <div class="artikel-toolbar" data-aos="fade-up" data-aos-duration="550">
                    <div class="kategori-filter">
                        <a href="{{ route('berita.artikel') }}"
                           class="kategori-btn {{ !request('kategori') ? 'active' : '' }}">
                            Semua
                        </a>
                        @foreach ($kategori as $kat)
                            <a href="{{ route('berita.artikel', ['kategori' => $kat->id]) }}"
                               class="kategori-btn {{ request('kategori') == $kat->id ? 'active' : '' }}">
                                {{ $kat->nama_kategori }}
                            </a>
                        @endforeach
                    </div>

                    <form class="search-form" action="{{ route('berita.artikel.search') }}" method="GET">
                        <i class="bi bi-search search-icon"></i>
                        <input type="search" name="keyword" value="{{ request('keyword') }}" placeholder="Cari berita atau artikel..." aria-label="Cari artikel">
                        <button type="submit" aria-label="Tombol cari">
                            Cari
                        </button>
                    </form>
                </div>

                <!-- Grid Artikel -->
                @if ($artikel->count())
                    <div class="artikel-grid" data-aos="fade-up" data-aos-duration="600">
                        @foreach ($artikel as $art)
                            <article class="artikel-card">
                                <a href="{{ route('berita.artikel.show', $art->slug) }}" class="artikel-img-link" tabindex="-1" aria-hidden="true">
                                    <div class="artikel-img-wrapper">
                                        <img src="{{ asset('storage/' . $art->thumbnail) }}"
                                             alt="{{ $art->judul }}"
                                             loading="lazy">
                                    </div>
                                </a>
                                <div class="artikel-body">
                                    <div class="artikel-meta">
                                        <span class="badge-kategori">
                                            {{ $art->kategoriArtikel->nama_kategori ?? 'Umum' }}
                                        </span>
                                        <span class="artikel-date">
                                            {{ $art->created_at->format('d M Y') }}
                                        </span>
                                    </div>
                                    <h3 class="artikel-title">
                                        <a href="{{ route('berita.artikel.show', $art->slug) }}">
                                            {{ Str::limit($art->judul, 65) }}
                                        </a>
                                    </h3>
                                    <p class="artikel-desc">
                                        {!! Str::limit(strip_tags($art->deskripsi), 110) !!}
                                    </p>
                                    <a href="{{ route('berita.artikel.show', $art->slug) }}" class="artikel-readmore">
                                        Baca selengkapnya &rarr;
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    @if ($artikel->hasPages())
                        <div class="artikel-pagination d-flex justify-content-center mt-5">
                            {{ $artikel->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                @else
                    <div class="artikel-empty text-center py-5">
                        <i class="bi bi-newspaper display-4 text-muted mb-3 d-block"></i>
                        <h4 class="fw-semibold">Belum ada artikel tersedia</h4>
                        <p class="text-muted">Artikel atau berita untuk kategori yang Anda pilih belum tersedia.</p>
                        <a href="{{ route('berita.artikel') }}" class="btn btn-outline-secondary mt-2">Lihat Semua Artikel</a>
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection
