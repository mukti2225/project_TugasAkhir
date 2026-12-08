@extends('layouts.app', [
    'title' => 'Fasilitas Sekolah - ',
])

@section('content')
    <div>
        <!-- Header -->
        @include('components.page-header', [
            'title' => 'Fasilitas Sekolah',
        ])

        <section class="fasilitas-section">
            <div class="container">
                <!-- Section Intro -->
                <div class="fasilitas-header text-center" data-aos="fade-up" data-aos-duration="500">
                    <span class="fasilitas-tag">Sarana & Prasarana</span>
                    <h2 class="fasilitas-title">Fasilitas Pendukung Pembelajaran</h2>
                    <p class="fasilitas-subtitle">
                        SMA Arif Rahman Hakim menyediakan berbagai sarana dan prasarana modern untuk mendukung kenyamanan, kreativitas, dan efektivitas kegiatan belajar mengajar siswa.
                    </p>
                </div>

                @if ($fasilitas->count())
                    <div class="fasilitas-grid" data-aos="fade-up" data-aos-duration="600">
                        @foreach ($fasilitas as $item)
                            <div class="card-fasilitas card-gallery"
                                 data-title="{{ $item->nama }}"
                                 data-img="{{ asset('storage/' . $item->foto) }}"
                                 role="button"
                                 tabindex="0"
                                 aria-label="Lihat foto {{ $item->nama }}">
                                <div class="card-fasilitas-media">
                                    <img src="{{ asset('storage/' . $item->foto) }}"
                                         alt="{{ $item->nama }}"
                                         loading="lazy">
                                    <div class="card-fasilitas-gradient"></div>
                                </div>
                                <div class="card-fasilitas-content">
                                    <div class="card-fasilitas-info">
                                        <h4 class="card-fasilitas-name">{{ $item->nama }}</h4>
                                        <span class="card-fasilitas-badge">Sarana Sekolah</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="fasilitas-empty text-center py-5">
                        <i class="bi bi-building display-4 text-muted mb-3 d-block"></i>
                        <h4 class="fw-semibold">Data Fasilitas belum tersedia</h4>
                        <p class="text-muted">Informasi fasilitas sekolah sedang dalam tahap pembaruan.</p>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary mt-2">Kembali ke Beranda</a>
                    </div>
                @endif
            </div>
        </section>

        @include('components.gallery-lightbox')
    </div>
@endsection
