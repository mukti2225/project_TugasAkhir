@extends('layouts.app', [
    'title' => 'Pengumuman - ',
])

@section('content')
    <div>
        <!-- Header -->
        @include('components.page-header', [
            'title' => 'Pengumuman Sekolah',
        ])

        <section class="pengumuman-section">
            <div class="container">
                <!-- Section Intro -->
                <div class="pengumuman-header text-center" data-aos="fade-up" data-aos-duration="500">
                    <span class="pengumuman-tag">Informasi & Edaran Resmi</span>
                    <h2 class="pengumuman-main-title">Pemberitahuan & Pengumuman Sekolah</h2>
                    <p class="pengumuman-subtitle">
                        Akses surat edaran resmi, jadwal kegiatan akademik, informasi administrasi, dan pemberitahuan penting SMA Arif Rahman Hakim.
                    </p>
                </div>

                <!-- Toolbar (Search & Count) -->
                <div class="pengumuman-toolbar" data-aos="fade-up" data-aos-duration="550">
                    <div class="pengumuman-count">
                        <span>Menampilkan {{ $pengumuman->count() }} Pengumuman</span>
                    </div>

                    <form class="pengumuman-search-form" action="{{ route('berita.pengumuman.search') }}" method="GET">
                        <i class="bi bi-search search-icon"></i>
                        <input type="search" name="keyword" value="{{ request('keyword') }}" placeholder="Cari judul atau isi pengumuman..." aria-label="Cari pengumuman">
                        <button type="submit" aria-label="Tombol cari">
                            Cari
                        </button>
                    </form>
                </div>

                <!-- Grid Pengumuman -->
                @if ($pengumuman->count())
                    <div class="pengumuman-grid" data-aos="fade-up" data-aos-duration="600">
                        @foreach ($pengumuman as $p)
                            <article class="pengumuman-card">
                                @if ($p->thumbnail)
                                    <div class="pengumuman-card-media">
                                        <img src="{{ asset('storage/' . $p->thumbnail) }}" alt="{{ $p->judul }}" loading="lazy">
                                    </div>
                                @endif

                                <div class="pengumuman-card-body">
                                    <div class="pengumuman-card-meta">
                                        <span class="pengumuman-badge-pill">Resmi</span>
                                        <span class="pengumuman-card-date">
                                            {{ $p->created_at ? $p->created_at->translatedFormat('d M Y') : '' }}
                                        </span>
                                    </div>

                                    <h3 class="pengumuman-card-title">
                                        <a href="{{ route('berita.pengumuman.show', $p->slug) }}">
                                            {{ $p->judul }}
                                        </a>
                                    </h3>

                                    @if ($p->deskripsi)
                                        <p class="pengumuman-card-desc">
                                            {!! Str::limit(strip_tags($p->deskripsi), 130) !!}
                                        </p>
                                    @endif

                                    <div class="pengumuman-card-footer">
                                        @if ($p->file_pdf)
                                            <span class="pengumuman-pdf-badge" title="Terdapat lampiran PDF">
                                                <i class="bi bi-paperclip"></i> PDF
                                            </span>
                                        @else
                                            <span></span>
                                        @endif

                                        <a href="{{ route('berita.pengumuman.show', $p->slug) }}" class="pengumuman-readmore">
                                            Lihat detail &rarr;
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    @if ($pengumuman->hasPages())
                        <div class="pengumuman-pagination d-flex justify-content-center mt-5">
                            {{ $pengumuman->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                @else
                    <div class="pengumuman-empty text-center py-5">
                        <i class="bi bi-megaphone display-4 text-muted mb-3 d-block"></i>
                        <h4 class="fw-semibold">Belum ada pengumuman tersedia</h4>
                        <p class="text-muted">Pemberitahuan atau surat edaran resmi belum dipublikasikan saat ini.</p>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary mt-2">Kembali ke Beranda</a>
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection
