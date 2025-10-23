@extends('layout.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="text-left fw-bold mb-5">Selamat datang, {{ $username ?? '' }}</h1>
<div class="d-flex flex-wrap justify-content-center gap-4 mt-4">
    <div class="bg-warning text-dark px-5 py-4 rounded-4 text-center fs-4 fw-semibold shadow">
        Total Proyek: {{ $stats['total_proyek'] }}
    </div>
    <div class="bg-warning text-dark px-5 py-4 rounded-4 text-center fs-4 fw-semibold shadow">
        Total SKS Mata Kuliah: {{ $stats['total_matkul'] }}
    </div>
        <div class="bg-warning text-dark px-5 py-4 rounded-4 text-center fs-4 fw-semibold shadow">
        Total SKS Mata Kuliah Belum di Tempuh: {{ $stats['total_belum'] }}
    </div>
</div>
@endsection


