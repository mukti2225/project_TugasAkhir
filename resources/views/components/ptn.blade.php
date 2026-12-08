@if ($ptn->count() > 0)
    <section class="ptn">
        <div class="container">

            {{-- Header --}}
            <div class="row mb-2">
                <div class="col-12 text-center">
                    <span class="section-label">Prestasi</span>
                    <div class="section-divider mx-auto mt-2 mb-3"></div>
                    <h2 class="section-title">Lulusan yang Diterima di PTN</h2>
                    <p class="section-desc mx-auto">
                        Capaian lulusan SMA Arif Rahman Hakim yang diterima di perguruan tinggi negeri melalui SNBP, SNBT, atau jalur mandiri.
                    </p>
                </div>
            </div>

            <!-- CARD -->
            <div class="col-lg-12 mb-4 mb-lg-0 justify-content-center d-flex">
                <div class="scroll">
                    @foreach ($ptn as $itemPtn)
                        <div class="item">
                            <div class="card-ptn">
                                <img src="{{ asset('storage/' . $itemPtn->foto) }}" alt="{{ $itemPtn->nama }}"
                                    loading="lazy">
                                <div class="overlay">
                                    <div class="ptn-logo-badge">
                                        <img src="{{ asset('storage/' . $itemPtn->logo) }}" alt="{{ $itemPtn->universitas }}"
                                            loading="lazy">
                                    </div>
                                    <div class="text">
                                        <h2>{{ $itemPtn->nama }}</h2>
                                        <h5>{{ $itemPtn->universitas }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

@endif
