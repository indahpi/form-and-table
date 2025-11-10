@extends('layout.main')

@section('content')
<div class="container mt-4">
  <h1 class="mb-4 text-center">DATA MAHASISWA</h1>

  <table class="table table-bordered text-center">
    <thead class="table-primary">
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Jurusan</th>
        <th>Angkatan</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($mahasiswa as $index => $m)
        <tr>
          <td>{{ $index + 1 }}</td>
          <td>{{ $m['nama_depan'] }} {{ $m['nama_belakang'] }}</td>
          <td>{{ $m['jurusan'] }}</td>
          <td>{{ $m['angkatan'] }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="4">Belum ada data</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
