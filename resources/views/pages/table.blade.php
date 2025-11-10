@extends('layouts.main')

@section('content')
<div class="container mt-5">
  <div class="card shadow-sm">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
      <h4 class="mb-0">Daftar Data Mahasiswa</h4>
      <a href="/form" class="btn btn-light btn-sm">+ Tambah Data</a>
    </div>

    <div class="card-body">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-secondary">
          <tr class="text-center">
            <th scope="col">No</th>
            <th scope="col">NIM</th>
            <th scope="col">Nama</th>
            <th scope="col">Kelas</th>
          </tr>
        </thead>
        <tbody>
          <tr class="text-center">
            <td>1</td>
            <td>3337240041</td>
            <td>Risalah Keishatora</td>
            <td>A</td>
          </tr>
          <tr class="text-center">
            <td>2</td>
            <td>987654321</td>
            <td>Lala Lamar</td>
            <td>B</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
