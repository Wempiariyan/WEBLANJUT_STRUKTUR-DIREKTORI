@extends('master')

@section('title', 'Biodata')

@section('content')
  <h2>Biodata Mahasiswa</h2>
  <table border="1" cellpadding="5">
    <tr>
      <th>Nama</th>
      <td>{{ $nama }}</td>
    </tr>
    <tr>
      <th>NIM</th>
      <td>{{ $nim }}</td>
    </tr>
    <tr>
      <th>Jurusan</th>
      <td>{{ $jurusan }}</td>
    </tr>
  </table>
@endsection
