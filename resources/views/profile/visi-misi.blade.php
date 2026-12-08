@extends('layouts.app', [
    'title' => 'Visi & Misi - ',
])

@section('content')
    <div>
        @include('components.page-header', [
            'title' => 'Visi & Misi Sekolah',
        ])

        <section class="visi-misi-section">
            <div class="container">
                @if ($visiMisi)
                    <!-- VISI SEKOLAH -->
                    <div class="visi-card text-center" data-aos="fade-up" data-aos-duration="500">
                        <span class="visi-tag">Visi Sekolah</span>
                        <div class="visi-quote-icon">
                            <i class="bi bi-quote"></i>
                        </div>
                        <div class="visi-content">
                            {!! $visiMisi->visi !!}
                        </div>
                        <div class="visi-accent-line"></div>
                    </div>

                    <!-- MISI SEKOLAH -->
                    <div class="misi-section-wrap">
                        <div class="misi-header text-center" data-aos="fade-up" data-aos-duration="500">
                            <span class="misi-tag">Misi Sekolah</span>
                            <h2 class="misi-title">Komitmen & Langkah Strategis</h2>
                            <p class="misi-subtitle">Upaya terpadu SMA Arif Rahman Hakim dalam mewujudkan keunggulan akademik, pembentukan karakter, dan kepedulian lingkungan.</p>
                        </div>

                        <div class="misi-grid" data-aos="fade-up" data-aos-duration="600">
                            {!! $visiMisi->misi !!}
                        </div>
                    </div>
                @else
                    <div class="visi-misi-empty text-center py-5">
                        <i class="bi bi-compass display-4 text-muted mb-3 d-block"></i>
                        <h4 class="fw-semibold">Visi & Misi belum tersedia</h4>
                        <p class="text-muted">Informasi visi dan misi sekolah sedang dalam tahap pembaruan.</p>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary mt-2">Kembali ke Beranda</a>
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection
