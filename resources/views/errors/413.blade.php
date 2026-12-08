@extends('layouts.app', ['title' => 'Unggahan terlalu besar - '])

@section('content')
    <section class="container py-5">
        <h1 class="h3">Ukuran unggahan terlalu besar</h1>
        <p>Perkecil ukuran dokumen, lalu coba lagi. Untuk formulir SPMB, ukuran maksimal setiap dokumen adalah 2 MB.</p>
        <a href="{{ route('pendaftaran') }}" class="btn btn-primary">Buka formulir SPMB</a>
    </section>
@endsection
