@extends('layouts.app', [
    'title' => 'Kontak - ',
])

@section('content')
    <!-- Header -->
    @include('components.page-header', [
        'title' => 'Kontak Kami',
    ])

    <!-- Konten Halaman Kontak -->
    <div class="kontak-page">
        <div class="container">
            <!-- Header Intro -->
            <div class="kontak-header" data-aos="fade-up" data-aos-duration="500">
                <span class="kontak-tag">
                    <i class="fa-solid fa-headset"></i> Layanan Informasi & Pengaduan
                </span>
                <h2 class="kontak-title">Hubungi SMA Arif Rahman Hakim</h2>
                <p class="kontak-subtitle">
                    Punya pertanyaan seputar akademik, pendaftaran siswa baru, atau ingin menyampaikan kritik dan saran? Tim kami siap melayani dan membantu Anda dengan senang hati.
                </p>
            </div>

            <!-- Akses Cepat Langsung (Quick Action Cards) -->
            <div class="kontak-quick-grid" data-aos="fade-up" data-aos-duration="600">
                <a href="https://wa.me/62895613299897?text=Halo%20Admin%20SMA%20Arif%20Rahman%20Hakim,%20saya%20ingin%20bertanya%20mengenai..."
                   target="_blank"
                   rel="noopener noreferrer"
                   class="kontak-quick-card">
                    <div>
                        <div class="kontak-quick-icon-wrap kontak-icon-wa">
                            <i class="fa-brands fa-whatsapp"></i>
                        </div>
                        <div class="kontak-quick-body">
                            <div class="kontak-quick-label">Chat WhatsApp Resmi</div>
                            <div class="kontak-quick-val">+62 895-6132-99897</div>
                        </div>
                    </div>
                    <span class="kontak-quick-action">
                        Kirim Pesan Chat <i class="fa-solid fa-arrow-right"></i>
                    </span>
                </a>

                <a href="tel:02187907233" class="kontak-quick-card">
                    <div>
                        <div class="kontak-quick-icon-wrap kontak-icon-phone">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div class="kontak-quick-body">
                            <div class="kontak-quick-label">Telepon Sekolah</div>
                            <div class="kontak-quick-val">(021) 8790-7233</div>
                        </div>
                    </div>
                    <span class="kontak-quick-action">
                        Panggil Sekarang <i class="fa-solid fa-arrow-right"></i>
                    </span>
                </a>

                <a href="mailto:sekolaharh@gmail.com" class="kontak-quick-card">
                    <div>
                        <div class="kontak-quick-icon-wrap kontak-icon-email">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div class="kontak-quick-body">
                            <div class="kontak-quick-label">Email Surat Resmi</div>
                            <div class="kontak-quick-val">sekolaharh@gmail.com</div>
                        </div>
                    </div>
                    <span class="kontak-quick-action">
                        Kirim Email <i class="fa-solid fa-arrow-right"></i>
                    </span>
                </a>

                <a href="https://www.google.com/maps/search/?api=1&query=High+School+Arif+Rahman+Hakim"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="kontak-quick-card">
                    <div>
                        <div class="kontak-quick-icon-wrap kontak-icon-map">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div class="kontak-quick-body">
                            <div class="kontak-quick-label">Lokasi Kampus</div>
                            <div class="kontak-quick-val">Pondok Aren, Tangsel</div>
                        </div>
                    </div>
                    <span class="kontak-quick-action">
                        Petunjuk Arah Maps <i class="fa-solid fa-arrow-right"></i>
                    </span>
                </a>
            </div>

            <!-- Bagian Utama: Formulir & Peta Lokasi -->
            <div class="kontak-main-grid">
                <!-- FORMULIR HUBUNGI KAMI / KRITIK & SARAN -->
                <div class="kontak-card" data-aos="fade-up" data-aos-duration="650">
                    <div class="kontak-card-header">
                        <span class="kontak-card-badge">
                            <i class="fa-solid fa-paper-plane"></i> Form Layanan Aspirasi
                        </span>
                        <h3 class="kontak-card-title">Kirim Pesan & Saran</h3>
                        <p class="kontak-card-desc">
                            Silakan isi formulir di bawah ini. Kami akan membalas pertanyaan atau menindaklanjuti masukan Anda melalui email.
                        </p>
                    </div>

                    @if (session('success'))
                        <div class="kontak-alert-success mb-3">
                            <i class="fa-solid fa-circle-check fs-5 text-success"></i>
                            <div>
                                <strong>Terkirim!</strong> {{ session('success') }}
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('kritik-saran.store') }}" method="POST" class="kontak-form">
                        @csrf
                        <div class="kontak-form-group">
                            <label for="nama" class="kontak-label">
                                Nama Lengkap <span class="kontak-required">*</span>
                            </label>
                            <div class="kontak-input-wrapper">
                                <i class="fa-regular fa-user kontak-input-icon"></i>
                                <input type="text"
                                       id="nama"
                                       name="nama"
                                       class="kontak-input @error('nama') kontak-input-error @enderror"
                                       value="{{ old('nama') }}"
                                       placeholder="Contoh: Budi Santoso"
                                       required>
                            </div>
                            @error('nama')
                                <span class="kontak-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="kontak-form-group">
                            <label for="email" class="kontak-label">
                                Alamat Email <span class="kontak-required">*</span>
                            </label>
                            <div class="kontak-input-wrapper">
                                <i class="fa-regular fa-envelope kontak-input-icon"></i>
                                <input type="email"
                                       id="email"
                                       name="email"
                                       class="kontak-input @error('email') kontak-input-error @enderror"
                                       value="{{ old('email') }}"
                                       placeholder="nama@email.com"
                                       required>
                            </div>
                            @error('email')
                                <span class="kontak-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="kontak-form-group">
                            <label for="subjek" class="kontak-label">
                                Subjek Pesan <span class="kontak-required">*</span>
                            </label>
                            <div class="kontak-input-wrapper">
                                <i class="fa-solid fa-tag kontak-input-icon"></i>
                                <select id="subjek"
                                        name="subjek"
                                        class="kontak-select @error('subjek') kontak-input-error @enderror"
                                        required>
                                    <option value="" disabled {{ old('subjek') ? '' : 'selected' }}>Pilih kategori pesan Anda</option>
                                    <option value="pertanyaan" {{ old('subjek') == 'pertanyaan' ? 'selected' : '' }}>Pertanyaan Pendaftaran (SPMB / PPDB)</option>
                                    <option value="akademik" {{ old('subjek') == 'akademik' ? 'selected' : '' }}>Informasi Akademik & Pembelajaran</option>
                                    <option value="saran" {{ old('subjek') == 'saran' ? 'selected' : '' }}>Saran & Masukan Membangun</option>
                                    <option value="kritik" {{ old('subjek') == 'kritik' ? 'selected' : '' }}>Kritik Layanan Sekolah</option>
                                    <option value="lainnya" {{ old('subjek') == 'lainnya' ? 'selected' : '' }}>Pertanyaan Umum / Lainnya</option>
                                </select>
                                <i class="fa-solid fa-chevron-down kontak-select-arrow"></i>
                            </div>
                            @error('subjek')
                                <span class="kontak-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="kontak-form-group">
                            <label for="pesan" class="kontak-label">
                                Isi Pesan <span class="kontak-required">*</span>
                            </label>
                            <textarea id="pesan"
                                      name="pesan"
                                      class="kontak-textarea @error('pesan') kontak-input-error @enderror"
                                      rows="5"
                                      placeholder="Tuliskan pertanyaan, aspirasi, atau masukan Anda secara jelas di sini..."
                                      required>{{ old('pesan') }}</textarea>
                            @error('pesan')
                                <span class="kontak-error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="kontak-btn-submit">
                            <i class="fa-solid fa-paper-plane"></i> Kirim Pesan Sekarang
                        </button>
                    </form>
                </div>

                <!-- PETA LOKASI & DETAIL KONTAK -->
                <div class="kontak-card" data-aos="fade-up" data-aos-duration="700">
                    <div class="kontak-card-header">
                        <span class="kontak-card-badge">
                            <i class="fa-solid fa-map-location-dot"></i> Lokasi & Operasional
                        </span>
                        <h3 class="kontak-card-title">Kunjungi Kampus Sekolah</h3>
                        <p class="kontak-card-desc">
                            Kami menyambut hangat kunjungan silaturahmi orang tua, calon siswa, serta tamu kehormatan di lingkungan sekolah.
                        </p>
                    </div>

                    <div class="kontak-map-frame">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.896544855794!2d106.69405587442618!3d-6.277330661446714!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69faec7eaef2ad%3A0x840521afb64d5ebf!2sHigh%20School%20Arif%20Rahman%20Hakim!5e0!3m2!1sen!2sid!4v1777024190871!5m2!1sen!2sid"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Peta Lokasi SMA Arif Rahman Hakim">
                        </iframe>
                        <a href="https://www.google.com/maps/search/?api=1&query=High+School+Arif+Rahman+Hakim"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="kontak-map-action">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka Google Maps
                        </a>
                    </div>

                    <div class="kontak-info-list">
                        <div class="kontak-info-row">
                            <div class="kontak-info-icon-box">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div class="kontak-info-content">
                                <p class="kontak-info-label">Alamat Lengkap</p>
                                <p class="kontak-info-text">
                                    Jl. Taman Makam Bahagia No.42, RT.02/RW.04, Parigi, Kec. Pd. Aren, Kota Tangerang Selatan, Banten 15228
                                </p>
                            </div>
                        </div>

                        <div class="kontak-info-row">
                            <div class="kontak-info-icon-box">
                                <i class="fa-regular fa-clock"></i>
                            </div>
                            <div class="kontak-info-content">
                                <p class="kontak-info-label">Waktu Layanan & Tata Usaha</p>
                                <p class="kontak-info-text">Senin – Jumat: 07.00 – 15.30 WIB</p>
                                <p class="kontak-info-sub">Sabtu: 07.30 – 13.00 WIB • Minggu & Libur Nasional: Tutup</p>
                                <span class="kontak-hours-badge">
                                    <i class="fa-solid fa-circle text-success" style="font-size: 7px;"></i> Pelayanan Aktif
                                </span>
                            </div>
                        </div>

                        <div class="kontak-info-row">
                            <div class="kontak-info-icon-box">
                                <i class="fa-brands fa-instagram"></i>
                            </div>
                            <div class="kontak-info-content">
                                <p class="kontak-info-label">Media Sosial</p>
                                <p class="kontak-info-text">
                                    <a href="https://www.instagram.com/smaarifrahmanhakim/" target="_blank" rel="noopener noreferrer" class="text-decoration-none text-dark">
                                        @smaarifrahmanhakim
                                    </a>
                                </p>
                                <p class="kontak-info-sub">Ikuti aktivitas, prestasi, dan dokumentasi kegiatan sekolah kami.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FAQ SECTION (Pertanyaan Populer) -->
            <div class="kontak-faq-section" data-aos="fade-up" data-aos-duration="750">
                <div class="kontak-faq-header">
                    <span class="kontak-faq-tag">
                        <i class="fa-solid fa-circle-question"></i> Tanya Jawab Populer
                    </span>
                    <h3 class="kontak-faq-title">Pertanyaan yang Sering Diajukan</h3>
                    <p class="kontak-faq-desc">
                        Temukan jawaban cepat atas pertanyaan yang sering diajukan calon siswa dan orang tua seputar SMA Arif Rahman Hakim.
                    </p>
                </div>

                <div class="kontak-faq-list" id="faqAccordion">
                    <div class="kontak-faq-item active">
                        <button type="button" class="kontak-faq-question" aria-expanded="true">
                            <span>Apa keunggulan dan akreditasi SMA Arif Rahman Hakim?</span>
                            <div class="kontak-faq-chevron-wrap">
                                <i class="fa-solid fa-chevron-down"></i>
                            </div>
                        </button>
                        <div class="kontak-faq-answer">
                            <p>
                                SMA Arif Rahman Hakim adalah sekolah menengah atas berakreditasi <strong>A (Unggul)</strong> yang berlokasi strategis di Pondok Aren, Tangerang Selatan. Kami mengedepankan pendidikan berkarakter, penguasaan ilmu pengetahuan, didukung guru profesional bersertifikasi, serta sarana prasarana modern yang menunjang kesuksesan siswa menembus PTN dan karier impian.
                            </p>
                        </div>
                    </div>

                    <div class="kontak-faq-item">
                        <button type="button" class="kontak-faq-question" aria-expanded="false">
                            <span>Program peminatan dan kurikulum apa yang diterapkan?</span>
                            <div class="kontak-faq-chevron-wrap">
                                <i class="fa-solid fa-chevron-down"></i>
                            </div>
                        </button>
                        <div class="kontak-faq-answer">
                            <p>
                                Sekolah menerapkan Kurikulum Nasional yang disesuaikan dengan kebutuhan masa kini, menyediakan program peminatan IPA, IPS, dan Bahasa. Pembelajaran difokuskan pada penguatan literasi, numerasi, riset, teknologi, serta pembinaan akhlak mulia.
                            </p>
                        </div>
                    </div>

                    <div class="kontak-faq-item">
                        <button type="button" class="kontak-faq-question" aria-expanded="false">
                            <span>Bagaimana alur pendaftaran siswa baru (SPMB / PPDB)?</span>
                            <div class="kontak-faq-chevron-wrap">
                                <i class="fa-solid fa-chevron-down"></i>
                            </div>
                        </button>
                        <div class="kontak-faq-answer">
                            <p>
                                Pendaftaran dapat dilakukan secara daring melalui menu <a href="{{ route('pendaftaran') }}">Pendaftaran Online (SPMB)</a> di situs resmi ini atau hadir langsung ke ruang panitia SPMB di sekolah pada jam operasional kerja.
                            </p>
                        </div>
                    </div>

                    <div class="kontak-faq-item">
                        <button type="button" class="kontak-faq-question" aria-expanded="false">
                            <span>Apa saja berkas persyaratan yang harus dipersiapkan?</span>
                            <div class="kontak-faq-chevron-wrap">
                                <i class="fa-solid fa-chevron-down"></i>
                            </div>
                        </button>
                        <div class="kontak-faq-answer">
                            <p>
                                Berkas umum meliputi fotokopi Ijazah / Surat Keterangan Lulus (SKL) SMP/MTs, fotokopi Akta Kelahiran, Kartu Keluarga (KK), pas foto terbaru calon siswa, serta fotokopi rapor semester terakhir.
                            </p>
                        </div>
                    </div>

                    <div class="kontak-faq-item">
                        <button type="button" class="kontak-faq-question" aria-expanded="false">
                            <span>Apakah orang tua dapat berkonsultasi atau survei langsung ke kampus?</span>
                            <div class="kontak-faq-chevron-wrap">
                                <i class="fa-solid fa-chevron-down"></i>
                            </div>
                        </button>
                        <div class="kontak-faq-answer">
                            <p>
                                Tentu saja. Orang tua dan calon siswa dipersilakan berkunjung pada hari kerja (Senin–Jumat pukul 07.00–15.30 WIB dan Sabtu pukul 07.30–13.00 WIB) untuk melihat fasilitas sekolah, berkonsultasi program pendidikan, maupun menyelesaikan proses pendaftaran.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const faqItems = document.querySelectorAll('.kontak-faq-item');

            faqItems.forEach(item => {
                const btn = item.querySelector('.kontak-faq-question');
                if (!btn) return;

                btn.addEventListener('click', function() {
                    const isActive = item.classList.contains('active');

                    // Tutup item yang sedang aktif
                    faqItems.forEach(otherItem => {
                        otherItem.classList.remove('active');
                        const otherBtn = otherItem.querySelector('.kontak-faq-question');
                        if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
                    });

                    // Buka item yang diklik jika sebelumnya belum aktif
                    if (!isActive) {
                        item.classList.add('active');
                        btn.setAttribute('aria-expanded', 'true');
                    }
                });
            });
        });
    </script>
@endpush
