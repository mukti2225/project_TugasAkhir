<section class="section-artikel py-4">
    <div class="container">
        <div class="text-center mb-4">
            <span class="section-label">Tampilan Sementara</span>
            <div class="section-divider mx-auto mt-2 mb-3"></div>
            <h2 class="section-title">{{ $sectionTitle }}</h2>
        </div>
        <div class="row g-4 justify-content-center">
            @foreach ($examples as $example)
                <div class="col-12 col-sm-6 col-lg-4">
                    <article class="artikel-card h-100">
                        @if (isset($example['image']))
                            <div class="artikel-img-wrapper">
                                <img src="{{ asset($example['image']) }}" alt="{{ $example['title'] }}" class="artikel-img" loading="lazy">
                            </div>
                        @endif
                        <div class="artikel-body">
                            @if (isset($example['icon']))
                                <i class="bi {{ $example['icon'] }} fs-3 mb-2" aria-hidden="true"></i>
                            @endif
                            <h3 class="artikel-title">{{ $example['title'] }}</h3>
                            @if (isset($example['description']))
                                <p class="artikel-desc mb-0">{{ $example['description'] }}</p>
                            @endif
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
