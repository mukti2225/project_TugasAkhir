@extends('layouts.app', [
    'title' => 'Ekstrakurikuler - ',
])

@section('content')
    <!-- Header -->
    @include('components.page-header', [
        'title' => 'Ekstrakurikuler',
    ])

    <!-- Konten Halaman Ekstrakurikuler -->
    <div class="ek-page-wrapper">
        <div class="ek-section">
            <!-- Header Intro -->
            <div class="ek-header" data-aos="fade-up" data-aos-duration="500">
                <span class="ek-header-tag">
                    <i class="fa-solid fa-trophy"></i>
                    Minat, Bakat & Karakter
                </span>
                <h2 class="ek-header-title">Kegiatan Ekstrakurikuler</h2>
                <p class="ek-header-subtitle">
                    Wadah bagi siswa-siswi SMA Arif Rahman Hakim untuk mengeksplorasi minat, mengasah bakat, serta meraih prestasi di luar jam kegiatan belajar mengajar akademik.
                </p>
            </div>

            <!-- Stats Highlight Bar -->
            <div class="ek-stats-wrap" data-aos="fade-up" data-aos-duration="550">
                <div class="ek-stat-card">
                    <div class="ek-stat-icon">
                        <i class="fa-solid fa-shapes"></i>
                    </div>
                    <div class="ek-stat-info">
                        <span class="ek-stat-number">{{ $ekstrakulikuler->count() }}</span>
                        <span class="ek-stat-label">Pilihan Ekstrakurikuler</span>
                    </div>
                </div>

                <div class="ek-stat-card">
                    <div class="ek-stat-icon">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>
                    <div class="ek-stat-info">
                        <span class="ek-stat-number">100%</span>
                        <span class="ek-stat-label">Terbimbing Pelatih & Pembina</span>
                    </div>
                </div>

                <div class="ek-stat-card">
                    <div class="ek-stat-icon">
                        <i class="fa-solid fa-award"></i>
                    </div>
                    <div class="ek-stat-info">
                        <span class="ek-stat-number">Aktif</span>
                        <span class="ek-stat-label">Wadah Prestasi & Karakter</span>
                    </div>
                </div>
            </div>

            @if ($ekstrakulikuler->count())
                <!-- Navigation & Search Controls -->
                <div class="ek-controls-bar" data-aos="fade-up" data-aos-duration="600">
                    <div class="ek-tabs-group" role="tablist">
                        <button type="button" class="ek-tab-btn active" data-category="all">
                            <i class="fa-solid fa-layer-group"></i> Semua ({{ $ekstrakulikuler->count() }})
                        </button>
                        @foreach ($categories as $cat)
                            <button type="button" class="ek-tab-btn" data-category="{{ strtolower($cat) }}">
                                {{ $cat }}
                            </button>
                        @endforeach
                    </div>

                    <div class="ek-search-box">
                        <i class="fa-solid fa-magnifying-glass ek-search-icon"></i>
                        <input type="text"
                               id="ekSearchInput"
                               class="ek-search-input"
                               placeholder="Cari ekstrakurikuler..."
                               aria-label="Cari ekstrakurikuler">
                    </div>
                </div>

                <!-- Grid Kartu Ekstrakurikuler -->
                <div class="ek-grid" id="ekGrid" data-aos="fade-up" data-aos-duration="650">
                    @foreach ($ekstrakulikuler as $item)
                        <div class="ek-card"
                             data-whatsapp="{{ $item->whatsapp_number }}"
                             data-title="{{ $item->nama }}"
                             data-image="{{ asset('storage/' . $item->foto) }}"
                             data-desc="{{ $item->deskripsi }}"
                             data-cat="{{ $item->kategori ?? 'Ekskul' }}"
                             data-jadwal="{{ $item->jadwal ?? '' }}"
                             tabindex="0"
                             role="button"
                             aria-label="Lihat detail {{ $item->nama }}">
                            <div class="ek-card-img-wrap">
                                <img src="{{ asset('storage/' . $item->foto) }}"
                                     alt="Foto {{ $item->nama }}"
                                     class="ek-card-img"
                                     loading="lazy">
                                <span class="ek-card-badge">{{ $item->kategori ?? 'Ekskul' }}</span>
                                <span class="ek-card-quick-btn" title="Lihat Detail">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </span>
                            </div>

                            <div class="ek-card-body">
                                <div class="ek-card-main">
                                    <h3 class="ek-card-title">{{ $item->nama }}</h3>
                                    @if ($item->deskripsi)
                                        <p class="ek-card-desc">{{ Str::limit(strip_tags($item->deskripsi), 90) }}</p>
                                    @else
                                        <p class="ek-card-desc">Kegiatan ekstrakurikuler pembinaan minat, bakat, kebersamaan, dan prestasi siswa.</p>
                                    @endif

                                    @if ($item->jadwal)
                                        <div class="ek-card-schedule">
                                            <i class="fa-regular fa-clock"></i>
                                            <span>{{ $item->jadwal }}</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="ek-card-footer">
                                    <span class="ek-card-link">
                                        Detail Kegiatan <i class="fa-solid fa-arrow-right"></i>
                                    </span>
                                    <span class="ek-card-hint">Klik untuk info</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- State Kosong jika Pencarian Tidak Ditemukan -->
                <div id="noEkMatch" class="ek-empty-state d-none">
                    <div class="ek-empty-icon">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <h4 class="ek-empty-title">Ekstrakurikuler Tidak Ditemukan</h4>
                    <p class="ek-empty-desc">Tidak ada kegiatan yang cocok dengan kata kunci pencarian Anda.</p>
                </div>
            @else
                <div class="ek-empty-state">
                    <div class="ek-empty-icon">
                        <i class="fa-solid fa-shapes"></i>
                    </div>
                    <h4 class="ek-empty-title">Data Ekstrakurikuler Belum Tersedia</h4>
                    <p class="ek-empty-desc">Informasi kegiatan ekstrakurikuler sekolah sedang dalam tahap pembaruan.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Lightbox Modal Detail Ekstrakurikuler -->
    <div id="ekModal" class="ek-modal" role="dialog" aria-modal="true" aria-hidden="true">
        <div class="ek-modal-backdrop" id="ekModalBackdrop"></div>
        <div class="ek-modal-dialog">
            <button class="ek-modal-close" id="ekModalClose" aria-label="Tutup jendela detail">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <div class="ek-modal-inner">
                <div class="ek-modal-img-wrap">
                    <img src="" id="modalImg" class="ek-modal-img" alt="">
                    <span class="ek-modal-badge" id="modalBadge"></span>
                </div>
                <div class="ek-modal-body">
                    <div>
                        <p class="ek-modal-cat" id="modalCat"></p>
                        <h3 id="modalTitle" class="ek-modal-title"></h3>
                        <div class="ek-modal-divider my-2"></div>
                        <div id="modalDesc" class="ek-modal-desc"></div>
                    </div>

                    <div id="modalJadwalWrap" style="display: none;">
                        <div class="ek-modal-meta">
                            <i class="fa-regular fa-clock"></i>
                            <span id="modalJadwalText"></span>
                        </div>
                    </div>

                    <a href="{{ route('kontak') }}" class="ek-modal-cta-btn" id="ekContactLink">
                        <i class="fa-solid fa-circle-question"></i> Tanya Info / Gabung
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Modal Elements
            const modal = document.getElementById('ekModal');
            const backdrop = document.getElementById('ekModalBackdrop');
            const closeBtn = document.getElementById('ekModalClose');
            const titleEl = document.getElementById('modalTitle');
            const imgEl = document.getElementById('modalImg');
            const descEl = document.getElementById('modalDesc');
            const jadwalWrap = document.getElementById('modalJadwalWrap');
            const jadwalText = document.getElementById('modalJadwalText');
            const badgeEl = document.getElementById('modalBadge');
            const catEl = document.getElementById('modalCat');
            const contactLink = document.getElementById('ekContactLink');
            const defaultContactUrl = contactLink.href;

            // Filter & Search Elements
            const searchInput = document.getElementById('ekSearchInput');
            const tabButtons = document.querySelectorAll('.ek-tab-btn');
            const cards = document.querySelectorAll('.ek-card');
            const noMatch = document.getElementById('noEkMatch');

            let currentCategory = 'all';

            function openModal(card) {
                const title = card.getAttribute('data-title') || '';
                const image = card.getAttribute('data-image') || '';
                const cat = card.getAttribute('data-cat') || 'Ekstrakurikuler';
                const desc = card.getAttribute('data-desc') || '';
                const jadwal = card.getAttribute('data-jadwal') || '';

                const whatsappNumber = card.dataset.whatsapp;
                const message = 'Halo, saya ingin bertanya tentang informasi dan cara bergabung dengan ekstrakurikuler ' + title + '.';
                contactLink.href = /^[1-9][0-9]{7,14}$/.test(whatsappNumber)
                    ? 'https://wa.me/' + whatsappNumber + '?text=' + encodeURIComponent(message)
                    : defaultContactUrl;

                titleEl.textContent = title;
                imgEl.src = image;
                imgEl.alt = 'Foto ' + title;
                badgeEl.textContent = cat;
                catEl.textContent = 'Kategori ' + cat;

                if (desc && desc.trim() !== '') {
                    descEl.innerHTML = desc.replace(/\n/g, '<br>');
                } else {
                    descEl.textContent = 'Kegiatan ekstrakurikuler ' + title + ' di SMA Arif Rahman Hakim bertujuan mengasah minat, bakat, kebersamaan, dan sportivitas siswa secara terarah dan terstruktur di bawah bimbingan pembina sekolah.';
                }

                if (jadwal && jadwal.trim() !== '') {
                    jadwalText.textContent = 'Jadwal Latihan: ' + jadwal;
                    jadwalWrap.style.display = 'block';
                } else {
                    jadwalWrap.style.display = 'none';
                }

                modal.classList.add('active');
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            }

            function closeModal() {
                modal.classList.remove('active');
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
                setTimeout(function() {
                    imgEl.src = '';
                }, 300);
            }

            // Bind card clicks
            cards.forEach(card => {
                card.addEventListener('click', () => openModal(card));
                card.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        openModal(card);
                    }
                });
            });

            if (closeBtn) closeBtn.addEventListener('click', closeModal);
            if (backdrop) backdrop.addEventListener('click', closeModal);
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && modal.classList.contains('active')) {
                    closeModal();
                }
            });

            // Category Filter Handler
            tabButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    tabButtons.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    currentCategory = this.getAttribute('data-category');
                    applyFilter();
                });
            });

            // Search Filter Handler
            if (searchInput) {
                searchInput.addEventListener('input', applyFilter);
            }

            function applyFilter() {
                const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
                let visibleCount = 0;

                cards.forEach(card => {
                    const title = (card.getAttribute('data-title') || '').toLowerCase();
                    const cat = (card.getAttribute('data-cat') || '').toLowerCase();
                    const desc = (card.getAttribute('data-desc') || '').toLowerCase();

                    const matchesCategory = (currentCategory === 'all' || cat === currentCategory);
                    const matchesSearch = (!query || title.includes(query) || cat.includes(query) || desc.includes(query));

                    if (matchesCategory && matchesSearch) {
                        card.classList.remove('d-none');
                        visibleCount++;
                    } else {
                        card.classList.add('d-none');
                    }
                });

                if (noMatch) {
                    if (visibleCount === 0) {
                        noMatch.classList.remove('d-none');
                    } else {
                        noMatch.classList.add('d-none');
                    }
                }
            }
        });
    </script>
@endpush
