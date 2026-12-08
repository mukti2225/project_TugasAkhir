@extends('layouts.app', [
    'title' => $pengumuman->judul . ' - ',
])

@section('content')
    <div>
        <!-- Header -->
        @include('components.page-header', [
            'title' => 'Pengumuman Sekolah',
        ])

        <section class="pengumuman-show-section">
            <div class="container">
                <div class="pengumuman-detail-container">
                    {{-- Breadcrumb --}}
                    <nav class="pengumuman-breadcrumb" aria-label="Breadcrumb">
                        <a href="{{ route('home') }}">Beranda</a>
                        <span>&rsaquo;</span>
                        <a href="{{ route('berita.pengumuman') }}">Pengumuman</a>
                        <span>&rsaquo;</span>
                        <span class="breadcrumb-active">{{ Str::limit($pengumuman->judul, 30) }}</span>
                    </nav>

                    {{-- Main Detail Card --}}
                    <article class="pengumuman-detail-card" data-aos="fade-up" data-aos-duration="500">
                        {{-- Cover Image ONLY if thumbnail exists --}}
                        @if ($pengumuman->thumbnail)
                            <div class="pengumuman-detail-cover">
                                <img src="{{ asset('storage/' . $pengumuman->thumbnail) }}" alt="{{ $pengumuman->judul }}" loading="lazy">
                            </div>
                        @endif

                        <div class="pengumuman-detail-inner">
                            {{-- Meta Header --}}
                            <div class="pengumuman-detail-meta">
                                <span class="badge-pengumuman-pill">Pengumuman Resmi</span>
                                <span class="pengumuman-meta-date">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $pengumuman->created_at ? $pengumuman->created_at->translatedFormat('d F Y') : '' }}
                                </span>
                            </div>

                            {{-- Title --}}
                            <h1 class="pengumuman-detail-title">{{ $pengumuman->judul }}</h1>

                            <div class="pengumuman-detail-divider"></div>

                            {{-- Body --}}
                            @if ($pengumuman->deskripsi)
                                <div class="pengumuman-detail-body">
                                    {!! $pengumuman->deskripsi !!}
                                </div>
                            @endif

                            {{-- Attachment PDF --}}
                            @if ($pengumuman->file_pdf)
                                <div class="pengumuman-detail-attachment">
                                    <h6 class="attachment-heading">Dokumen Lampiran Resmi</h6>
                                    <a href="{{ asset('storage/' . $pengumuman->file_pdf) }}" class="attachment-download-card" download>
                                        <div class="attachment-icon">
                                            <i class="bi bi-file-earmark-pdf-fill"></i>
                                        </div>
                                        <div class="attachment-text">
                                            <span class="attachment-title">Unduh Dokumen Lampiran (PDF)</span>
                                            <span class="attachment-sub">Klik untuk mengunduh berkas resmi</span>
                                        </div>
                                        <div class="attachment-arrow">
                                            <i class="bi bi-download"></i>
                                        </div>
                                    </a>
                                </div>
                            @endif

                            {{-- Official Footer note --}}
                            <div class="pengumuman-detail-footer">
                                <div class="pengumuman-issuer">
                                    <span class="issuer-label">Diterbitkan oleh:</span>
                                    <span class="issuer-name">Bagian Administrasi & Tata Usaha SMA Arif Rahman Hakim</span>
                                </div>

                                <a href="{{ route('berita.pengumuman') }}" class="btn-back-pengumuman">
                                    &larr; Kembali ke Daftar Pengumuman
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    </div>
@endsection
