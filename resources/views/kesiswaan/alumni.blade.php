@extends('layouts.app', [
    'title' => 'Alumni - ',
])

@section('content')
    <!-- Header -->
    @include('components.page-header', [
        'title' => 'Alumni',
    ])

    <!-- Konten Halaman Alumni -->
    <div class="alumni-page">
        <div class="container">
            <!-- Header Intro -->
            <div class="alumni-header text-center" data-aos="fade-up" data-aos-duration="500">
                <span class="alumni-tag">
                    <i class="fa-solid fa-graduation-cap"></i>
                    Jejak Langkah & Prestasi
                </span>
                <h2 class="alumni-title">Jaringan Alumni & Kelulusan</h2>
                <p class="alumni-subtitle">
                    Menghubungkan alumni SMA Arif Rahman Hakim yang telah berhasil melanjutkan studi ke berbagai perguruan tinggi terkemuka dan berkiprah di masyarakat.
                </p>
            </div>

            <!-- Stats Highlight Bar -->
            <div class="alumni-stats-wrap" data-aos="fade-up" data-aos-duration="600">
                <div class="alumni-stat-card">
                    <div class="alumni-stat-icon">
                        <i class="fa-solid fa-building-columns"></i>
                    </div>
                    <div class="alumni-stat-info">
                        <span class="alumni-stat-number">{{ $alumni->count() }}</span>
                        <span class="alumni-stat-label">Perguruan Tinggi Alumni</span>
                    </div>
                </div>

                <div class="alumni-stat-card">
                    <div class="alumni-stat-icon">
                        <i class="fa-solid fa-award"></i>
                    </div>
                    <div class="alumni-stat-info">
                        <span class="alumni-stat-number">{{ $ptn->count() }}</span>
                        <span class="alumni-stat-label">Lolos PTN ({{ $selectedYear }})</span>
                    </div>
                </div>

                <div class="alumni-stat-card">
                    <div class="alumni-stat-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div class="alumni-stat-info">
                        <span class="alumni-stat-number">100%</span>
                        <span class="alumni-stat-label">Komunitas Saling Terhubung</span>
                    </div>
                </div>
            </div>

            <!-- Navigation & Search Controls -->
            <div class="alumni-controls-bar" data-aos="fade-up" data-aos-duration="650">
                <div class="alumni-tabs-group" role="tablist">
                    <button type="button" class="alumni-tab-btn active" data-target="all">
                        <i class="fa-solid fa-layer-group"></i> Semua Data
                    </button>
                    @if ($alumni->count())
                        <button type="button" class="alumni-tab-btn" data-target="kampus">
                            <i class="fa-solid fa-building-columns"></i> Perguruan Tinggi ({{ $alumni->count() }})
                        </button>
                    @endif
                    <button type="button" class="alumni-tab-btn" data-target="ptn">
                        <i class="fa-solid fa-user-graduate"></i> Lulusan PTN {{ $selectedYear }} ({{ $ptn->count() }})
                    </button>
                </div>

                <div class="alumni-search-box">
                    <i class="fa-solid fa-magnifying-glass alumni-search-icon"></i>
                    <input type="text"
                           id="alumniSearchInput"
                           class="alumni-search-input"
                           placeholder="Cari universitas atau nama..."
                           aria-label="Cari alumni atau kampus">
                </div>
            </div>

            <!-- SECTION 1: DAFTAR PERGURUAN TINGGI ALUMNI -->
            <section class="alumni-section-block" id="blockKampus" data-aos="fade-up" data-aos-duration="700">
                <div class="alumni-section-heading">
                    <div class="alumni-section-title-wrap">
                        <div class="alumni-section-icon">
                            <i class="fa-solid fa-building-columns"></i>
                        </div>
                        <div>
                            <h3 class="alumni-section-title">Perguruan Tinggi Tujuan Alumni</h3>
                            <p class="alumni-section-desc">Daftar universitas tempat lulusan SMA Arif Rahman Hakim menempuh pendidikan tinggi</p>
                        </div>
                    </div>
                    <span class="alumni-count-badge" id="campusCountBadge">{{ $alumni->count() }} Kampus</span>
                </div>

                @if ($alumni->count())
                    <div class="alumni-campus-grid" id="campusGrid">
                        @foreach ($alumni as $item)
                            <div class="alumni-campus-card" data-name="{{ strtolower($item->caption) }}">
                                <div class="alumni-campus-logo-wrap">
                                    <img src="{{ asset('storage/' . $item->logo) }}"
                                         alt="Logo {{ $item->caption }}"
                                         class="alumni-campus-logo"
                                         loading="lazy">
                                </div>
                                <div class="alumni-campus-info">
                                    <h4 class="alumni-campus-name" title="{{ $item->caption }}">{{ $item->caption }}</h4>
                                    <span class="alumni-campus-pill">
                                        <i class="fa-solid fa-graduation-cap"></i> Kampus Alumni
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div id="noCampusMatch" class="alumni-empty-state d-none">
                        <div class="alumni-empty-icon">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                        <h4 class="alumni-empty-title">Perguruan tinggi tidak ditemukan</h4>
                        <p class="alumni-empty-desc">Tidak ada universitas yang cocok dengan kata kunci pencarian Anda.</p>
                    </div>
                @else
                    <div class="alumni-empty-state">
                        <div class="alumni-empty-icon">
                            <i class="fa-solid fa-building-columns"></i>
                        </div>
                        <h4 class="alumni-empty-title">Data Perguruan Tinggi Belum Tersedia</h4>
                        <p class="alumni-empty-desc">Daftar universitas tujuan alumni sedang dalam proses pembaruan oleh pihak sekolah.</p>
                    </div>
                @endif
            </section>

            <!-- SECTION 2: KELULUSAN SISWA DI PTN (HANYA TAHUN SEKARANG SECARA DEFAULT) -->
            <section class="alumni-section-block" id="blockPtn" data-aos="fade-up" data-aos-duration="750">
                <div class="alumni-section-heading">
                    <div class="alumni-section-title-wrap">
                        <div class="alumni-section-icon">
                            <i class="fa-solid fa-award"></i>
                        </div>
                        <div>
                            <h3 class="alumni-section-title">
                                Siswa Diterima di PTN (Tahun {{ $selectedYear }})
                            </h3>
                            <p class="alumni-section-desc">
                                Apresiasi bagi para siswa-siswi yang berhasil lolos seleksi masuk PTN impian pada tahun {{ $selectedYear }}
                            </p>
                        </div>
                    </div>
                    <span class="alumni-count-badge" id="ptnCountBadge">{{ $ptn->count() }} Siswa</span>
                </div>

                {{-- Filter Angkatan / Tahun jika ada lebih dari 1 tahun data --}}
                @if ($availableYears->count() > 1)
                    <div class="alumni-year-filter">
                        <span class="alumni-year-label">
                            <i class="fa-solid fa-calendar-days"></i> Tahun Seleksi / Kelulusan:
                        </span>
                        <div class="alumni-year-pills">
                            @foreach ($availableYears as $year)
                                <a href="{{ route('kesiswaan.alumni', ['tahun' => $year]) }}"
                                   class="alumni-year-pill {{ $selectedYear == $year ? 'active' : '' }}">
                                    @if ($year == $currentYear)
                                        <i class="fa-solid fa-circle-dot text-success me-1"></i> Tahun Sekarang ({{ $year }})
                                    @else
                                        Tahun {{ $year }}
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($ptn->count())
                    <div class="alumni-ptn-grid" id="ptnGrid">
                        @foreach ($ptn as $itemPtn)
                            <div class="alumni-ptn-card" data-name="{{ strtolower($itemPtn->nama . ' ' . $itemPtn->universitas) }}">
                                <div class="alumni-ptn-photo-wrap">
                                    <img src="{{ asset('storage/' . $itemPtn->foto) }}"
                                         alt="Foto {{ $itemPtn->nama }}"
                                         class="alumni-ptn-photo"
                                         loading="lazy">
                                    @if ($itemPtn->logo)
                                        <div class="alumni-ptn-logo-badge" title="{{ $itemPtn->universitas }}">
                                            <img src="{{ asset('storage/' . $itemPtn->logo) }}"
                                                 alt="Logo {{ $itemPtn->universitas }}">
                                        </div>
                                    @endif
                                    <span class="alumni-ptn-badge-status">
                                        <i class="fa-solid fa-circle-check text-success"></i> PTN {{ $itemPtn->tahun_lulus ?? $selectedYear }}
                                    </span>
                                </div>
                                <div class="alumni-ptn-body">
                                    <div>
                                        <h4 class="alumni-ptn-name">{{ $itemPtn->nama }}</h4>
                                        <div class="alumni-ptn-campus">
                                            <i class="fa-solid fa-graduation-cap"></i>
                                            <span>{{ $itemPtn->universitas }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div id="noPtnMatch" class="alumni-empty-state d-none">
                        <div class="alumni-empty-icon">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                        <h4 class="alumni-empty-title">Data siswa tidak ditemukan</h4>
                        <p class="alumni-empty-desc">Tidak ada data kelulusan yang sesuai dengan kata kunci pencarian Anda.</p>
                    </div>
                @else
                    <div class="alumni-empty-state">
                        <div class="alumni-empty-icon">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>
                        <h4 class="alumni-empty-title">Data Kelulusan PTN Tahun {{ $selectedYear }} Belum Tersedia</h4>
                        <p class="alumni-empty-desc">
                            @if ($selectedYear == $currentYear)
                                Pengumuman seleksi PTN untuk tahun ajaran {{ $selectedYear }} sedang berjalan atau data sedang dalam tahap pengumpulan pihak sekolah.
                            @else
                                Belum ada arsip data kelulusan PTN untuk tahun {{ $selectedYear }}.
                            @endif
                        </p>
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('alumniSearchInput');
            const tabButtons = document.querySelectorAll('.alumni-tab-btn');
            const blockKampus = document.getElementById('blockKampus');
            const blockPtn = document.getElementById('blockPtn');

            const campusCards = document.querySelectorAll('.alumni-campus-card');
            const ptnCards = document.querySelectorAll('.alumni-ptn-card');

            const noCampusMatch = document.getElementById('noCampusMatch');
            const noPtnMatch = document.getElementById('noPtnMatch');
            const campusCountBadge = document.getElementById('campusCountBadge');
            const ptnCountBadge = document.getElementById('ptnCountBadge');

            let currentTab = 'all';

            // Filter Tabs Handler
            tabButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    tabButtons.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    currentTab = this.getAttribute('data-target');

                    if (currentTab === 'all') {
                        if (blockKampus) blockKampus.classList.remove('d-none');
                        if (blockPtn) blockPtn.classList.remove('d-none');
                    } else if (currentTab === 'kampus') {
                        if (blockKampus) blockKampus.classList.remove('d-none');
                        if (blockPtn) blockPtn.classList.add('d-none');
                    } else if (currentTab === 'ptn') {
                        if (blockKampus) blockKampus.classList.add('d-none');
                        if (blockPtn) blockPtn.classList.remove('d-none');
                    }

                    applyFilter();
                });
            });

            // Search Filter Handler
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    applyFilter();
                });
            }

            function applyFilter() {
                const query = searchInput ? searchInput.value.trim().toLowerCase() : '';

                // Filter Kampus
                if (campusCards.length > 0) {
                    let visibleCampus = 0;
                    campusCards.forEach(card => {
                        const name = card.getAttribute('data-name') || '';
                        if (!query || name.includes(query)) {
                            card.classList.remove('d-none');
                            visibleCampus++;
                        } else {
                            card.classList.add('d-none');
                        }
                    });

                    if (noCampusMatch) {
                        if (visibleCampus === 0 && query !== '') {
                            noCampusMatch.classList.remove('d-none');
                        } else {
                            noCampusMatch.classList.add('d-none');
                        }
                    }

                    if (campusCountBadge) {
                        campusCountBadge.textContent = visibleCampus + ' Kampus';
                    }
                }

                // Filter PTN
                if (ptnCards.length > 0) {
                    let visiblePtn = 0;
                    ptnCards.forEach(card => {
                        const name = card.getAttribute('data-name') || '';
                        if (!query || name.includes(query)) {
                            card.classList.remove('d-none');
                            visiblePtn++;
                        } else {
                            card.classList.add('d-none');
                        }
                    });

                    if (noPtnMatch) {
                        if (visiblePtn === 0 && query !== '') {
                            noPtnMatch.classList.remove('d-none');
                        } else {
                            noPtnMatch.classList.add('d-none');
                        }
                    }

                    if (ptnCountBadge) {
                        ptnCountBadge.textContent = visiblePtn + ' Siswa';
                    }
                }
            }
        });
    </script>
@endpush
