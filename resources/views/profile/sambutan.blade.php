@extends('layouts.app', [
    'title' => 'Sambutan Kepala Sekolah - ',
])

@section('content')
    <div>
        <!-- Header -->
        @include('components.page-header', [
            'title' => 'Sambutan Kepala Sekolah',
        ])

        <section class="sambutan-section">
            <div class="container">
                @if ($statistik)
                    <div class="row g-4 g-xl-5 align-items-start">
                        <!-- KOLOM KIRI: KARTU PROFIL KEPALA SEKOLAH -->
                        <div class="col-lg-4 col-md-5">
                            <aside class="sambutan-profile-card" data-aos="fade-up" data-aos-duration="500">
                                <div class="profile-photo-wrapper">
                                    <img src="{{ asset('storage/' . $statistik->photo) }}"
                                         alt="Foto {{ $statistik->name }}"
                                         class="profile-photo">
                                </div>
                                <div class="profile-info text-center">
                                    <h3 class="profile-name">{{ $statistik->name }}</h3>
                                    <p class="profile-role">{{ $statistik->position }}</p>
                                    <div class="profile-divider"></div>
                                    <span class="profile-institution">SMA Arif Rahman Hakim</span>
                                </div>
                            </aside>
                        </div>

                        <!-- KOLOM KANAN: ARTIKEL EDITORIAL SAMBUTAN -->
                        <div class="col-lg-8 col-md-7">
                            <article class="sambutan-article" data-aos="fade-up" data-aos-duration="600">
                                <div class="article-header">
                                    <span class="article-tag">Sambutan Resmi</span>
                                    <h2 class="article-title">{{ $statistik->title ?? 'Selamat Datang di SMA Arif Rahman Hakim' }}</h2>
                                </div>

                                <div class="article-body">
                                    {!! $statistik->sambutan !!}
                                </div>

                                <div class="article-signature">
                                    <p class="signature-closing">Wassalamu’alaikum Warahmatullahi Wabarakatuh</p>
                                    <p class="signature-greeting">Hormat kami,</p>
                                    <h5 class="signature-name">{{ $statistik->name }}</h5>
                                    <p class="signature-role">{{ $statistik->position }} SMA Arif Rahman Hakim</p>
                                </div>
                            </article>
                        </div>
                    </div>
                @else
                    <div class="sambutan-empty text-center py-5">
                        <i class="bi bi-chat-square-quote display-4 text-muted mb-3 d-block"></i>
                        <h4 class="fw-semibold">Sambutan belum tersedia</h4>
                        <p class="text-muted">Informasi sambutan kepala sekolah sedang dalam tahap pembaruan.</p>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary mt-2">Kembali ke Beranda</a>
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection
