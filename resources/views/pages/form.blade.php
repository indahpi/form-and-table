@extends('layout.main')

@section('content')
  <div class="container mt-4">
  <h1 class="mb-4 text-center">FORM DATA MAHASISWA</h1>

  <form method="POST" action="/save">
    @csrf

    <div class="row g-1">
    <label class="form-label">Masukkan Nama</label>
        <div class="col">
            <input type="text" name="first_name" class="form-control" placeholder="First name" aria-label="First name">
        </div>
        <div class="col">
            <input type="text" name="last_name" class="form-control" placeholder="Last name" aria-label="Last name">
        </div>
    </div>


    <div class="mt-3">
        <select class="form-select" name="jurusan" aria-label="Jurusan">
            <option selected disabled>Jurusan</option>
            <option value="Informatika">Informatika</option>
            <option value="Teknik Kimia">Teknik Kimia</option>
            <option value="Teknik Mesin">Teknik Mesin</option>
            <option value="Teknik Industri">Teknik Industri</option>
            <option value="Teknik Metalurgi">Teknik Metalurgi</option>
        </select>
    </div>

    <div class="mt-3">
        <label for="angkatan" class="form-label">Angkatan</label>
        <input type="text" id="angkatan" name="angkatan" class="form-control" placeholder="ex. 2024">
    </div>

    <div class="mt-3">
        <button type="submit" class="btn btn-primary">Save</button>
    </div>

    

</form>
    
@endsection