@extends('layout.app')

@section('title', 'Profil Pengguna')

@section('content')
<h2 class="mb-3">Profil Pengguna</h2>
<p class="text-muted mb-4">Informasi akun yang sedang login:</p>

<table class="table align-middle table-striped table-hover">
    <tr>
        <th>Nama</th>
        <td>{{ $user['nama'] }}</td>
    </tr>
    <tr>
        <th>Email</th>
        <td>{{ $user['email'] }}</td>
    </tr>
    <tr>
        <th>NIM</th>
        <td>{{ $user['nim'] }}</td>
    </tr>
    <tr>
        <th>Program Studi</th>
        <td>{{ $user['prodi'] }}</td>
    </tr>
    <tr>
        <th>Universitas</th>
        <td>{{ $user['universitas'] }}</td>
    </tr>
</table>
@endsection
