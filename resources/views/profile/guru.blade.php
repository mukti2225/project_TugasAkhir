@extends('layouts.app', [
    'title' => 'Guru & Tenaga Kependidikan - ',
])

@section('content')
    <div>
        <!-- Header -->
        @include('components.page-header', [
            'title' => 'Guru & Tenaga Kependidikan',
        ])

        <section class="guru-section">
            <div class="container">
                <!-- Section Intro -->
                <div class="guru-header text-center" data-aos="fade-up" data-aos-duration="500">
                    <span class="guru-tag">Tenaga Pendidik & Kependidikan</span>
                    <h2 class="guru-title">Dewan Guru & Tenaga Kependidikan</h2>
                    <p class="guru-subtitle">
                        Pendidik dan tenaga kependidikan berdedikasi tinggi yang berkomitmen membimbing serta mendampingi siswa SMA Arif Rahman Hakim menuju masa depan gemilang.
                    </p>

                    @if ($guru->count())
                        <div class="guru-search-wrap">
                            <div class="guru-search-box">
                                <i class="bi bi-search guru-search-icon"></i>
                                <input type="text" id="guruSearchInput"
                                       class="guru-search-input"
                                       placeholder="Cari berdasarkan nama atau bidang studi..."
                                       aria-label="Cari guru">
                            </div>
                        </div>
                    @endif
                </div>

                @if ($guru->count())
                    <div class="guru-grid" id="guruGrid" data-aos="fade-up" data-aos-duration="600">
                        @foreach ($guru as $item)
                            <div class="guru-card" data-nama="{{ strtolower($item->nama) }}" data-jabatan="{{ strtolower($item->jabatan . ' ' . $item->mata_pelajaran) }}">
                                <div class="guru-card-photo-wrap">
                                    <img src="{{ asset('storage/' . $item->foto) }}"
                                         alt="Foto {{ $item->nama }}"
                                         loading="lazy"
                                         class="guru-card-photo">

                                    @if ($item->status)
                                        <span class="guru-status-pill">{{ $item->status }}</span>
                                    @endif
                                </div>

                                <div class="guru-card-body">
                                    <h4 class="guru-card-name">{{ $item->nama }}</h4>

                                    @if ($item->jabatan || $item->mata_pelajaran)
                                        <p class="guru-card-role">{{ $item->jabatan ?? $item->mata_pelajaran }}</p>
                                    @else
                                        <p class="guru-card-role">Tenaga Pendidik</p>
                                    @endif

                                    @if ($item->nip)
                                        <div class="guru-nip-badge">NIP. {{ $item->nip }}</div>
                                    @endif

                                    <div class="guru-divider"></div>

                                    <div class="guru-details-list">
                                        @if ($item->pendidikan)
                                            <div class="guru-detail-item">
                                                <span class="detail-label">Pendidikan</span>
                                                <span class="detail-value">{{ $item->pendidikan }}</span>
                                            </div>
                                        @endif

                                        @if ($item->telepon)
                                            <div class="guru-detail-item">
                                                <span class="detail-label">Kontak</span>
                                                <span class="detail-value">{{ $item->telepon }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div id="guruNotFound" class="guru-empty text-center py-5 d-none">
                        <i class="bi bi-person-x display-4 text-muted mb-3 d-block"></i>
                        <h5 class="fw-semibold">Tidak ditemukan guru yang cocok</h5>
                        <p class="text-muted">Coba gunakan kata kunci pencarian yang lain.</p>
                    </div>
                @else
                    <div class="guru-empty text-center py-5">
                        <i class="bi bi-people display-4 text-muted mb-3 d-block"></i>
                        <h4 class="fw-semibold">Data Guru belum tersedia</h4>
                        <p class="text-muted">Informasi data guru dan tenaga kependidikan sedang dalam tahap pembaruan.</p>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary mt-2">Kembali ke Beranda</a>
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('guruSearchInput');
            const grid = document.getElementById('guruGrid');
            const notFound = document.getElementById('guruNotFound');

            if (searchInput && grid) {
                const cards = grid.querySelectorAll('.guru-card');

                searchInput.addEventListener('input', function() {
                    const query = this.value.trim().toLowerCase();
                    let visibleCount = 0;

                    cards.forEach(card => {
                        const nama = card.dataset.nama || '';
                        const jabatan = card.dataset.jabatan || '';

                        if (!query || nama.includes(query) || jabatan.includes(query)) {
                            card.style.display = '';
                            visibleCount++;
                        } else {
                            card.style.display = 'none';
                        }
                    });

                    if (notFound) {
                        notFound.classList.toggle('d-none', visibleCount > 0);
                    }
                });
            }
        });
    </script>
@endpush
