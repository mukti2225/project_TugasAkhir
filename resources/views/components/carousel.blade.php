@if ($sliders->count() > 0)
    <div class="hero-area">
        <div class="hero-wrapper">
            <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
                <div class="carousel-indicators">
                    @foreach ($sliders as $key => $slider)
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $key }}"
                            class="{{ $key == 0 ? 'active' : '' }}" aria-current="{{ $key == 0 ? 'true' : 'false' }}"
                            aria-label="Slide {{ $key + 1 }}">
                        </button>
                    @endforeach
                </div>
                <div class="carousel-inner">
                    @foreach ($sliders as $key => $slider)
                        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                            <div class="bg-img bg-overlay-2by5 d-flex align-items-center"
                                style="background-image:url('{{ asset('storage/' . $slider->image) }}')">
                                <div class="container">
                                    <div class="text-hero" data-aos="fade-up" data-aos-duration="2000">
                                        @if ($slider->kategori)
                                            <div class="hero-kategori mb-2">
                                                {{ $slider->kategori }}
                                            </div>
                                        @endif

                                        <h2 class="hero-title mb-3">
                                            {{ $slider->title }}
                                        </h2>

                                        @if ($slider->subtitle)
                                            <p class="hero-subtitle mb-4">
                                                {{ $slider->subtitle }}
                                            </p>
                                        @endif

                                        @if ($slider->button_text)
                                            <a href="{{ $slider->button_link }}" class="btn-hero-cta">
                                                {{ $slider->button_text }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </div>
@else
    <section class="hero-area" aria-label="Selamat datang">
        <div class="hero-wrapper">
            <div class="bg-img bg-overlay-2by5 d-flex align-items-center"
                style="background-image:url('{{ asset('img/fasilitas/lapangan.jpg') }}')">
                <div class="container">
                    <div class="text-hero">
                        <span class="hero-kategori mb-2">Selamat Datang</span>
                        <h1 class="hero-title mb-3">SMA Arif Rahman Hakim</h1>
                        <p class="hero-subtitle mb-4">Kenali profil sekolah, kegiatan siswa, dan informasi pendaftaran.</p>
                        <a href="{{ route('pendaftaran') }}" class="btn-hero-cta">Informasi Pendaftaran</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
