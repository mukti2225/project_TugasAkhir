@extends('layouts.app', [
    'title' => 'Galeri Sekolah - ',
])

@section('content')
    <div>
        <!-- Header -->
        @include('components.page-header', [
            'title' => 'Galeri Sekolah',
        ])

        <section class="galeri-section">
            <div class="container">
                <!-- Section Intro -->
                <div class="galeri-header text-center" data-aos="fade-up" data-aos-duration="500">
                    <span class="galeri-tag">Dokumentasi & Kegiatan</span>
                    <h2 class="galeri-title">Galeri SMA Arif Rahman Hakim</h2>
                    <p class="galeri-subtitle">
                        Kumpulan momen berharga, aktivitas pembelajaran, prestasi, dan kegiatan ekstrakurikuler peserta didik di lingkungan sekolah.
                    </p>
                </div>

                @if ($galeri->count())
                    <div class="fasilitas-grid" data-aos="fade-up" data-aos-duration="600">
                        @foreach ($galeri as $item)
                            <div class="card-fasilitas card-gallery"
                                 data-img="{{ asset('storage/' . $item->image) }}"
                                 data-title="{{ $item->title }}"
                                 tabindex="0"
                                 role="button"
                                 aria-label="Lihat foto {{ $item->title }}">
                                <div class="card-fasilitas-media">
                                    <img src="{{ asset('storage/' . $item->image) }}"
                                         alt="{{ $item->title }}"
                                         loading="lazy">
                                    <div class="card-fasilitas-gradient"></div>
                                </div>
                                <div class="card-fasilitas-content">
                                    <div class="card-fasilitas-info">
                                        <h4 class="card-fasilitas-name">{{ $item->title }}</h4>
                                        <span class="card-fasilitas-badge">Dokumentasi Kegiatan</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="galeri-empty text-center py-5">
                        <i class="bi bi-images display-4 text-muted mb-3 d-block"></i>
                        <h4 class="fw-semibold">Galeri Sekolah belum tersedia</h4>
                        <p class="text-muted">Dokumentasi kegiatan sekolah sedang dalam tahap pembaruan.</p>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary mt-2">Kembali ke Beranda</a>
                    </div>
                @endif
            </div>
        </section>

        @include('components.gallery-lightbox')
    </div>
@endsection
