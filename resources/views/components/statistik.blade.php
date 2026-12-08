@if ($statistik)
    <div class="container statistik" data-aos="fade-up" data-aos-duration="400">
        <div class="row horizontal-card align-items-center">

            <!-- KIRI: SAMBUTAN KEPALA SEKOLAH -->
            <div class="col-lg-7 mb-4 mb-lg-0 pe-lg-4">
                <div class="stats-card">
                    <h2 class="title">{{ $statistik->title }}</h2>
                    <p class="desc">
                        {!! Str::limit(strip_tags($statistik->sambutan), 250) ?? 'Sambutan belum tersedia.' !!}
                    </p>
                    <a href="{{ route('profil.sambutan') }}" class="link-sambutan">
                        Sambutan Kepala Sekolah &rarr;
                    </a>

                    <div class="d-flex align-items-center mt-3 pt-3 border-top border-light-subtle">
                        <img src="{{ asset('storage/' . $statistik->photo) }}" class="foto-kepsek"
                            alt="Foto Kepala Sekolah">
                        <div class="kepsek-info ms-3">
                            <h6 class="mb-0">{{ $statistik->name }}</h6>
                            <span class="text-muted small">{{ $statistik->position }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KANAN: DATA SEKOLAH -->
            <div class="col-lg-5 ps-lg-4 border-start-lg">
                <div class="data-card text-center">
                    <h4 class="data-title mb-3">Data Sekolah</h4>
                    <div class="row text-center mb-4 g-2">
                        <div class="col-4">
                            <div class="stat-item">
                                <div class="stat-number" data-target="{{ $statistik->total_teachers }}">0</div>
                                <div class="stat-label">Guru dan Staf</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stat-item">
                                <div class="stat-number" data-target="{{ $statistik->total_students }}">0</div>
                                <div class="stat-label">Siswa</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stat-item">
                                <div class="stat-number" data-target="{{ $statistik->total_classes }}">0</div>
                                <div class="stat-label">Rombongan Belajar</div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="#about" class="btn-stat-outline">Tentang Kami</a>
                        <a href="{{ route('profil.visi-misi') }}" class="btn-stat">Visi dan Misi</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

@push('js')
    <script>
        const counters = document.querySelectorAll('.stat-number');

        const runCounter = (counter) => {
            const target = +counter.getAttribute('data-target');
            let current = 0;
            const increment = Math.max(1, Math.ceil(target / 40));

            const updateCounter = () => {
                if (current < target) {
                    current += increment;
                    if (current > target) current = target;
                    counter.innerText = current;
                    setTimeout(updateCounter, 25);
                } else {
                    counter.innerText = target;
                }
            };

            updateCounter();
        };

        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    runCounter(entry.target);
                    obs.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.3
        });

        counters.forEach(counter => {
            observer.observe(counter);
        });
    </script>
@endpush
