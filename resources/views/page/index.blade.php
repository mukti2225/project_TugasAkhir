@extends('layouts.app', [
    'title' => '',
])

@section('content')
    <div id="hero">
        @include('components.carousel')
    </div>

    @if ($statistik)
        @include('components.statistik')
    @else
        @include('components.home-preview', [
            'sectionTitle' => 'Sambutan dan Statistik',
            'examples' => [
                ['title' => 'Sambutan Kepala Sekolah', 'description' => 'Bagian ini akan memuat pesan kepala sekolah.', 'icon' => 'bi-chat-quote'],
                ['title' => 'Data Sekolah', 'description' => 'Jumlah siswa, guru, dan rombongan belajar akan ditampilkan di sini.', 'icon' => 'bi-bar-chart'],
            ],
        ])
    @endif

    <div id="about">
        @include('components.about')
    </div>

    @if ($ptn->isNotEmpty())
        @include('components.ptn')
    @else
        @include('components.home-preview', [
            'sectionTitle' => 'Lulusan yang Diterima di PTN',
            'examples' => [
                ['title' => 'Informasi Penerimaan PTN', 'description' => 'Data penerimaan lulusan akan tampil setelah dipublikasikan sekolah.', 'icon' => 'bi-mortarboard'],
            ],
        ])
    @endif

    @include('components.agenda')

    @if ($artikel->isNotEmpty())
        @include('components.artikel')
    @else
        @include('components.home-preview', [
            'sectionTitle' => 'Berita dan Artikel Sekolah',
            'examples' => [
                ['title' => 'Kegiatan Belajar di Laboratorium', 'description' => 'Contoh topik artikel tentang kegiatan pembelajaran.', 'image' => 'img/fasilitas/laboratorium.jpg'],
                ['title' => 'Program Literasi Sekolah', 'description' => 'Contoh topik artikel tentang kegiatan membaca.', 'image' => 'img/fasilitas/Perpustakaan.jpg'],
            ],
        ])
    @endif

    @if ($gallery->isNotEmpty())
        @include('components.gallery')
    @else
        @include('components.home-preview', [
            'sectionTitle' => 'Galeri Sekolah',
            'examples' => [
                ['title' => 'Ruang Kelas', 'image' => 'img/fasilitas/ruangKelas.jpg'],
                ['title' => 'Lapangan Sekolah', 'image' => 'img/fasilitas/lapangan.jpg'],
            ],
        ])
    @endif
@endsection
