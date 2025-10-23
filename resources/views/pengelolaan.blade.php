@extends('layout.app')

@section('title', 'Pengelolaan Proyek')

@section('content')
<h2 class="mb-3">Daftar Proyek Mahasiswa</h2>
<p class="text-muted mb-4">
    Berikut data proyek yang dikerjakan oleh mahasiswa TI, {{ $username ?? 'King' }}.
</p>
<div class="table-responsive">
<table class="table align-middle table-hover text-center">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Judul Proyek</th>
            <th>Mata Kuliah</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $index => $item)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $item['judul'] }}</td>
            <td>{{ $item['matakuliah'] }}</td>
            <td>
                <span class="badge
                    @if($item['status'] == 'Selesai') bg-success
                    @elseif($item['status'] == 'Proses') bg-warning text-dark
                    @else bg-secondary @endif">
                    {{ $item['status'] }}
                </span>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
